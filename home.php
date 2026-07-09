<?php
require_once __DIR__ . '/auth.php';
require_login();
?>
<!DOCTYPE html>
<html>
<head><title>Home</title></head>
<body>
<h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullName']); ?> (<?php echo htmlspecialchars(current_role()); ?>)</h1>
<ul>
    <li><a href="departments.php">Departments</a></li>
    <?php if (current_role() === 'patient'): ?>
        <li><a href="patient.php">My Medical History</a></li>
        <li><a href="getAppointment.php">Book an Appointment</a></li>
        <li><a href="ai_advisor.php">AI Symptom Assistant</a></li>
    <?php endif; ?>
    <?php if (in_array(current_role(), ['doctor', 'staff'], true)): ?>
        <li><a href="doctorDetails.php?doctorId=<?php echo current_user_id(); ?>">My Appointments</a></li>
    <?php endif; ?>
</ul>
<p><a href="logout.php">Log out</a></p>
</body>
</html>
