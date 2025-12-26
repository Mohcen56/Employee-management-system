<?php
require_once('db.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['employee_id'])) {
    header("Location: admin-attendance.php");
    exit();
}

// Fetch attendance records
$query = "SELECT * FROM attendance ORDER BY date DESC, check_in DESC";
if ($_SESSION['user_type'] !== 'admin') {
    // If not admin, only show their own attendance
    $query = "SELECT * FROM attendance WHERE employee_id = ? ORDER BY date DESC, check_in DESC";
}

$stmt = $pdo->prepare($query);

if ($_SESSION['user_type'] !== 'admin') {
    $stmt->execute([$_SESSION['employee_id']]);
} else {
    $stmt->execute();
}

$attendance_records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Records</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <header>
        <a href="admin-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="admin-dashboard.php" >Dashboard</a>
            <a href="admin-holiday.php">holidays</a>
            <a href="admin-add-employee.php">add a new employee</a>
            <a href="admin-employees-list.php">employees list</a>
            <a href="admin-payroll.php">Salary</a>
            <a href="admin-attendance.php"class="active">attendance</a>
            <a href="admin-leave-request.php">Absence Requests</a>
            <a href="admin-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>
    <section class="hero">
        <h1>employees attendance</h1>
        <p>View the attendance of the employees </p>
    </section>      
    <main>
            <table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Total Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($record['employee_id']); ?></td>
                            <td><?php echo htmlspecialchars($record['name']); ?></td>
                            <td><?php echo date('F j, Y', strtotime($record['date'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($record['check_in'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($record['check_out'])); ?></td>
                            <td>
                                <?php
                                $check_in = strtotime($record['check_in']);
                                $check_out = strtotime($record['check_out']);
                                $hours = round(($check_out - $check_in) / 3600, 2);
                                echo $hours . ' hrs';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            </div>
        </main>
    
</body>
<footer>
        <p>© 2025 Employee Management System</p>
    </footer>
</html>