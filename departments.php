<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
    <style>
        .nav-buttons { margin-top: 30px; }
        .nav-buttons button { padding: 10px 20px; margin-right: 10px; font-size: 16px; cursor: pointer; }
    </style>
</head>
<body>

<h1>Department List</h1>
<ul>
<?php
$sql = "
    SELECT d.departmentId, d.name, d.specialty,
           u1.fullName AS medicalManager,
           u2.fullName AS adminManager
    FROM department d
    JOIN user u1 ON d.medManagerId = u1.userId
    JOIN user u2 ON d.adManagerId = u2.userId
";

$stmt = $pdo->query($sql);

if ($stmt) {
    while ($row = $stmt->fetch()) {
        echo '<li><a href="departmentDetails.php?deptId=' . urlencode($row['departmentId']) . '">' .
             htmlspecialchars($row['name']) . '</a> - ' .
             htmlspecialchars($row['specialty']) . ' - ' .
             htmlspecialchars($row['medicalManager']) . ' - ' .
             htmlspecialchars($row['adminManager']) . '</li>';
    }
} else {
    echo '<li>No data found or the query is invalid.</li>';
}
?>
</ul>

<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="history.back();">Back</button>
</div>

</body>
</html>
