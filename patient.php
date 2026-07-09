<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/db.php';

// SECURITY FIX: in the original file ANY logged-out visitor could
// type ANY patientId into a text box and see that person's full
// medical history. Now:
//   - a patient can only ever see their OWN history (their ID comes
//     from the session, not from user input)
//   - a doctor/staff member may look up any patient by ID, since
//     that is part of their job
$role = current_role();
$patientId = null;

if ($role === 'patient') {
    $patientId = current_user_id();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) ($_POST['patientId'] ?? 0);
}
?>
<!DOCTYPE html>
<html>
<head><title>Patient History</title></head>
<body>
<h1>Patient Medical History</h1>

<?php if ($role !== 'patient'): ?>
<form method="POST">
    Enter Patient ID: <input type="text" name="patientId" required>
    <input type="submit" value="Show History">
</form>
<?php endif; ?>

<?php if ($patientId): ?>
<?php
$stmt = $pdo->prepare("SELECT v.date, u.fullName, v.doctorId FROM visit v JOIN doctor d ON v.doctorId = d.userId JOIN user u ON d.userId = u.userId WHERE v.patientId = ?");
$stmt->execute([$patientId]);
echo "<ul>";
$found = false;
while ($row = $stmt->fetch()) {
    $found = true;
    echo '<li><a href="visit.php?doctorId=' . urlencode($row['doctorId']) . '&patientId=' . urlencode($patientId) . '&date=' . urlencode($row['date']) . '">' .
         htmlspecialchars($row['date']) . ' - ' . htmlspecialchars($row['fullName']) . '</a></li>';
}
echo "</ul>";
if (!$found) {
    echo '<p>No visits found.</p>';
}
if ($role === 'patient') {
    echo '<a href="getAppointment.php">Get New Appointment</a>';
}
?>
<?php endif; ?>

<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="history.back();">Back</button>
</div>
</body>
</html>
