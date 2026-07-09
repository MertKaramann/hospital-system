<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/db.php';

$deptId = (int) ($_GET['deptId'] ?? 0);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Department Details</title>
    <style>
        .nav-buttons { margin-top: 30px; }
        .nav-buttons button { padding: 10px 20px; font-size: 16px; margin-right: 10px; cursor: pointer; }
    </style>
</head>
<body>

<h1>Department Details</h1>

<h2>Doctors in this Department</h2>
<ul>
<?php
$doctorQuery = "SELECT u.fullName, d.userId
                FROM doctor d
                JOIN user u ON d.userId = u.userId
                WHERE d.workingIn = ?";
$stmt = $pdo->prepare($doctorQuery);
$stmt->execute([$deptId]);

while ($row = $stmt->fetch()) {
    echo '<li><a href="doctorDetails.php?doctorId=' . urlencode($row['userId']) . '">' .
         htmlspecialchars($row['fullName']) . '</a></li>';
}
?>
</ul>

<h2>Labs in this Department</h2>
<ul>
<?php
$labQuery = "SELECT LabId, name FROM laboratory WHERE connectedDept = ?";
$stmt = $pdo->prepare($labQuery);
$stmt->execute([$deptId]);

while ($row = $stmt->fetch()) {
    echo '<li><a href="labDetails.php?labId=' . urlencode($row['LabId']) . '">' .
         htmlspecialchars($row['name']) . '</a></li>';
}
?>
</ul>

<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="history.back();">Back</button>
</div>

</body>
</html>
