<?php
require_once __DIR__ . '/auth.php';
require_role(['patient']);
require_once __DIR__ . '/config.php';

/**
 * AI Symptom Assistant
 * ---------------------------------------------------------------
 * This is the "generative AI" feature added on top of the original
 * project. It is intentionally NOT a diagnosis tool - it only gives
 * general, educational information and always tells the patient to
 * see a real doctor. That disclaimer is baked into the prompt AND
 * shown on the page, on purpose: a hospital app dealing with real
 * (or realistic-looking) patient data must never let an LLM present
 * itself as a medical authority.
 *
 * Technique used: a single call to the Claude Messages API with a
 * system prompt that constrains the model's role and output format.
 * This is a good, honest example of "prompt engineering" for a CV/
 * interview: the interesting part is not calling the API (that's
 * a few lines), it's constraining what the model is allowed to do.
 */

$result = '';
$error = '';

function ask_claude(string $symptoms): string
{
    if (ANTHROPIC_API_KEY === 'PUT_YOUR_API_KEY_HERE' || ANTHROPIC_API_KEY === '') {
        return "(No API key configured yet. Add your Anthropic API key in config.php or set the ANTHROPIC_API_KEY environment variable to enable this feature.)";
    }

    $systemPrompt = <<<PROMPT
You are a cautious, general health information assistant embedded in a
hospital's patient portal. You are NOT a doctor and must never present
a diagnosis as certain or final.

Given a patient's described symptoms, respond in this exact structure:
1. "Possible general categories" - 2-4 broad, non-alarming possibilities
   phrased as "could be related to..." (never a definitive diagnosis).
2. "Self-care suggestions" - general, safe, non-prescription advice only.
3. "When to see a doctor" - concrete signs that mean they should book an
   appointment soon (use the "Book an Appointment" feature of this app).
Keep the whole answer under 180 words, plain text, no markdown headers,
Turkish language, friendly and calm tone.
Always end with: "Bu bir tıbbi teşhis değildir, kesin tanı için bir doktora görünmelisiniz."
PROMPT;

    $payload = [
        'model' => ANTHROPIC_MODEL,
        'max_tokens' => 400,
        'system' => $systemPrompt,
        'messages' => [
            ['role' => 'user', 'content' => $symptoms],
        ],
    ];

    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-api-key: ' . ANTHROPIC_API_KEY,
            'anthropic-version: 2023-06-01',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        return "AI request failed: " . htmlspecialchars($curlError);
    }
    if ($httpCode !== 200) {
        return "AI request failed (HTTP $httpCode). Response: " . htmlspecialchars($response);
    }

    $data = json_decode($response, true);
    return $data['content'][0]['text'] ?? 'No response text returned.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptoms = trim($_POST['symptoms'] ?? '');
    if ($symptoms === '') {
        $error = 'Please describe your symptoms first.';
    } else {
        $result = ask_claude($symptoms);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>AI Symptom Assistant</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; }
        textarea { width: 100%; box-sizing: border-box; padding: 8px; }
        .result { white-space: pre-wrap; background: #f4f7fb; border: 1px solid #d7e0ea; padding: 16px; border-radius: 6px; margin-top: 16px; }
        .disclaimer { color: #b00020; font-size: 13px; margin-top: 8px; }
        .error { color: #b00020; }
        .nav-buttons { margin-top: 30px; }
        .nav-buttons button { padding: 10px 20px; font-size: 16px; margin-right: 10px; cursor: pointer; }
    </style>
</head>
<body>
<h1>AI Symptom Assistant</h1>
<p>Describe how you are feeling in your own words (e.g. "3 gündür baş ağrım ve hafif ateşim var").</p>

<?php if ($error): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
    <textarea name="symptoms" rows="4" required><?php echo htmlspecialchars($_POST['symptoms'] ?? ''); ?></textarea><br><br>
    <input type="submit" value="Ask the AI Assistant">
</form>

<?php if ($result): ?>
    <div class="result"><?php echo htmlspecialchars($result); ?></div>
<?php endif; ?>

<p class="disclaimer">This tool provides general information only and is not a medical diagnosis. Always consult a real doctor for medical concerns.</p>

<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="window.location.href='getAppointment.php';">Book an Appointment</button>
</div>
</body>
</html>
