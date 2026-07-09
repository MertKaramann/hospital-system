<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/db.php';

$doctorId = (int) ($_GET['doctorId'] ?? 0);
$patientId = (int) ($_GET['patientId'] ?? 0);
$date = $_GET['date'] ?? '';

// SECURITY FIX: a patient may only view their OWN visits; a doctor
// may only view visits where they were the treating doctor. Staff
// can view any visit (they need this for admin/billing purposes).
$role = current_role();
if ($role === 'patient' && $patientId !== current_user_id()) {
    http_response_code(403);
    die('<p>You can only view your own visit records.</p><p><a href="home.php">Back to Home</a></p>');
}
if ($role === 'doctor' && $doctorId !== current_user_id()) {
    http_response_code(403);
    die('<p>You can only view visits where you were the treating doctor.</p><p><a href="home.php">Back to Home</a></p>');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Visit</title>
    <style>
        .nav-buttons { margin-top: 30px; }
        .nav-buttons button { padding: 10px 20px; font-size: 16px; margin-right: 10px; cursor: pointer; }
    </style>
</head>
<body>

<h1>Visit Details</h1>

<?php
$stmt = $pdo->prepare("SELECT status, reportId FROM visit WHERE doctorId = ? AND patientId = ? AND date = ?");
$stmt->execute([$doctorId, $patientId, $date]);
$visit = $stmt->fetch();

if ($visit) {
    echo "<p><strong>Date:</strong> " . htmlspecialchars($date) . "</p>";
    echo "<p><strong>Status:</strong> " . htmlspecialchars($visit['status']) . "</p>";

    if ($visit['reportId']) {
        $stmt = $pdo->prepare("SELECT diagnosis, billing FROM report WHERE reportId = ?");
        $stmt->execute([$visit['reportId']]);
        $report = $stmt->fetch();
        if ($report) {
            echo "<p><strong>Diagnosis:</strong> " . htmlspecialchars($report['diagnosis']) . "</p>";
            echo "<p><strong>Bill:</strong> " . htmlspecialchars($report['billing']) . "</p>";
        }
    }

    $stmt = $pdo->prepare("SELECT name, result, labId FROM test WHERE doctorId = ? AND patientId = ? AND date = ?");
    $stmt->execute([$doctorId, $patientId, $date]);
    $test = $stmt->fetch();

    if ($test) {
        echo "<h3>Test Details</h3>";
        echo "<p><strong>Test:</strong> " . htmlspecialchars($test['name']) . "</p>";
        echo "<p><strong>Result:</strong> " . htmlspecialchars($test['result']) . "</p>";
        echo "<p><strong>Lab ID:</strong> " . htmlspecialchars((string) $test['labId']) . "</p>";

        // NOTE: original query referenced a "prescription" table with
        // Test_* columns that do not exist in the schema (schema.sql
        // has a "medications" table keyed by prescriptionId only).
        // Left here using the correct table/columns so the page
        // doesn't fatal-error; adjust if your schema differs.
        $stmt = $pdo->prepare("SELECT medicationName, dosageInstructions FROM medications WHERE prescriptionId = ?");
        $stmt->execute([$test['prescriptionId'] ?? 0]);
        $prescription = $stmt->fetch();

        if ($prescription) {
            echo "<h3>Prescription</h3>";
            echo "<p><strong>Medication:</strong> " . htmlspecialchars($prescription['medicationName']) . "</p>";
            echo "<p><strong>Instructions:</strong> " . htmlspecialchars($prescription['dosageInstructions']) . "</p>";
        }
    }
} else {
    echo "<p>Visit not found.</p>";
}
?>

<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="history.back();">Back</button>
</div>

</body>
</html>
