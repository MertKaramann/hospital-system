<?php
require_once __DIR__ . '/auth.php';
require_role(['patient']); // only patients book appointments for themselves
require_once __DIR__ . '/db.php';

$patientId = current_user_id(); // taken from the session, never from user input
?>
<!DOCTYPE html>
<html>
<head><title>Get Appointment</title></head>
<body>
<h1>Book a New Appointment</h1>
<form method="POST">
    <label>Select Department:</label>
    <select name="departmentId" onchange="this.form.submit()">
        <option disabled selected>Select a department</option>
        <?php
        $departments = $pdo->query("SELECT departmentId, name FROM department");
        foreach ($departments as $dept) {
            echo '<option value="' . htmlspecialchars($dept['departmentId']) . '">' . htmlspecialchars($dept['name']) . '</option>';
        }
        ?>
    </select>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['departmentId'])) {
    $deptId = (int) $_POST['departmentId'];
    echo '<form method="POST">
        <input type="hidden" name="departmentId" value="' . htmlspecialchars((string) $deptId) . '">
        <label>Select Doctor:</label>
        <select name="doctorId">';
    $stmt = $pdo->prepare("SELECT d.userId, u.fullName FROM doctor d JOIN user u ON d.userId = u.userId WHERE d.workingIn = ?");
    $stmt->execute([$deptId]);
    while ($row = $stmt->fetch()) {
        echo '<option value="' . htmlspecialchars($row['userId']) . '">' . htmlspecialchars($row['fullName']) . '</option>';
    }
    echo '</select><br>
        <label>Date:</label><input type="date" name="date" required><br>
        <input type="submit" name="confirm" value="Approve">
    </form>';
}

if (isset($_POST['confirm'])) {
    $doctorId = (int) $_POST['doctorId'];
    $date = $_POST['date'];
    $stmt = $pdo->prepare("INSERT INTO visit (doctorId, patientId, date, time, status) VALUES (?, ?, ?, CURTIME(), 'Scheduled')");
    if ($stmt->execute([$doctorId, $patientId, $date])) {
        echo "<p>Appointment successfully booked for " . htmlspecialchars($date) . ".</p>";
    } else {
        echo "<p>Error booking appointment.</p>";
    }
}
?>
</body>
<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="history.back();">Back</button>
</div>
</html>
