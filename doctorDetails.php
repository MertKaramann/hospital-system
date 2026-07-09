<?php
require_once __DIR__ . '/auth.php';
require_role(['doctor', 'staff']);
require_once __DIR__ . '/db.php';

$doctorId = (int) ($_GET['doctorId'] ?? 0);

// A doctor may only view their OWN appointment list.
// Staff members may view any doctor's list.
if (current_role() === 'doctor' && $doctorId !== current_user_id()) {
    http_response_code(403);
    die('<p>You can only view your own appointments.</p><p><a href="home.php">Back to Home</a></p>');
}

$date = $_GET['date'] ?? null;
?>
<!DOCTYPE html>
<html>
<head><title>Doctor Appointments</title></head>
<body>
<h1>Appointments</h1>
<form method="GET">
    Date: <input type="date" name="date" value="<?php echo htmlspecialchars($date ?? ''); ?>">
    <input type="hidden" name="doctorId" value="<?php echo (int) $doctorId; ?>">
    <input type="submit" value="Filter">
</form>
<ul>
<?php
$query = "SELECT v.date, u.fullName, v.patientId FROM visit v JOIN patient p ON v.patientId = p.userId JOIN user u ON p.userId = u.userId WHERE v.doctorId = ?";
$params = [$doctorId];
if ($date) {
    $query .= " AND v.date = ?";
    $params[] = $date;
}
$stmt = $pdo->prepare($query);
$stmt->execute($params);
while ($row = $stmt->fetch()) {
    echo '<li><a href="visit.php?doctorId=' . urlencode($doctorId) . '&patientId=' . urlencode($row['patientId']) . '&date=' . urlencode($row['date']) . '">' .
         htmlspecialchars($row['date']) . ' - ' . htmlspecialchars($row['fullName']) . '</a></li>';
}
?>
</ul>

<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="history.back();">Back</button>
</div>
</body>
</html>
