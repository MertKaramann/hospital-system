<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/db.php';

$labId = (int) ($_GET['labId'] ?? 0);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab Details</title>
    <style>
        .nav-buttons { margin-top: 30px; }
        .nav-buttons button { padding: 10px 20px; font-size: 16px; margin-right: 10px; cursor: pointer; }
    </style>
</head>
<body>

<h1>Laboratory Details</h1>

<?php
$query = "
    SELECT
        l.name AS labName,
        d.name AS departmentName,
        u1.fullName AS doctorName,
        u2.fullName AS staffName
    FROM laboratory l
    JOIN department d ON l.connectedDept = d.departmentId
    JOIN doctor doc ON l.respDoctorID = doc.userId
    JOIN user u1 ON doc.userId = u1.userId
    JOIN staff s ON l.respSID = s.userId
    JOIN user u2 ON s.userId = u2.userId
    WHERE l.LabId = ?
";

$stmt = $pdo->prepare($query);
$stmt->execute([$labId]);

if ($row = $stmt->fetch()) {
    echo "<p><strong>Lab Name:</strong> " . htmlspecialchars($row['labName']) . "</p>";
    echo "<p><strong>Department:</strong> " . htmlspecialchars($row['departmentName']) . "</p>";
    echo "<p><strong>Responsible Doctor:</strong> " . htmlspecialchars($row['doctorName']) . "</p>";
    echo "<p><strong>Responsible Staff:</strong> " . htmlspecialchars($row['staffName']) . "</p>";
} else {
    echo "<p>Lab not found.</p>";
}
?>

<div class="nav-buttons">
    <button onclick="window.location.href='home.php';">Home</button>
    <button onclick="history.back();">Back</button>
</div>

</body>
</html>
