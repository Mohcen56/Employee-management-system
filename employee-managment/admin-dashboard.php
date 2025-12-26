<?php
// Database connection
require 'db.php';

// Fetch total employees
$sql_total_employees = "SELECT COUNT(*) AS total_employees FROM employee";
$stmt = $pdo->query($sql_total_employees);
$total_employees = $stmt->fetch(PDO::FETCH_ASSOC)['total_employees'];

// Fetch upcoming holidays (next 5 holidays)
$sql_upcoming_holidays = "SELECT holiday_name, holiday_date FROM holidays WHERE holiday_date >= CURDATE() ORDER BY holiday_date ASC LIMIT 2";
$stmt = $pdo->query($sql_upcoming_holidays);
$holidays = $stmt->fetchAll(PDO::FETCH_ASSOC);

try {
    // Get count of pending leave requests - using 'pending' in lowercase
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM absence_notifications WHERE LOWER(status) = 'pending'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $pending_leaves = $result['count'];
} catch(PDOException $e) {
    $pending_leaves = "Error";
    error_log("Database error: " . $e->getMessage());
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="admin-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="admin-dashboard.php" class="active">Dashboard</a>
            <a href="admin-holiday.php">holidays</a>
            <a href="admin-add-employee.php">add a new employee</a>
            <a href="admin-employees-list.php">employees list</a>
            <a href="admin-payroll.php">Salary</a>
            <a href="admin-attendance.php">attendance</a>
            <a href="admin-leave-request.php">Absence Requests</a>
            <a href="admin-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Company Dashboard</h1>
        <p>View overall stats like total employees, leave requests, and more.</p>
    </section>

    <main>
        <div class="dashboard">
            <!-- Total Employees -->
            <div class="card">
                <h3>Total Registered Employees</h3>
                <h2><?php echo $total_employees; ?></h2>
                <p>view all of the employees in the company</p>
                <a href="admin-employees-list.php" class="card-link">View</a>
            </div>

            <!-- Upcoming Holidays -->
            <div class="card">
    <h2>Upcoming Holidays</h2>
    <?php if (!empty($holidays)): ?>
        <div class="holidays-container">
            <?php foreach ($holidays as $holiday): ?>
                <div class="holiday-item">
                    <div class="holiday-date">
                        <span class="month"><?php echo date("M", strtotime($holiday['holiday_date'])); ?></span>
                        <span class="day"><?php echo date("d", strtotime($holiday['holiday_date'])); ?></span>
                        <span class="year"><?php echo date("Y", strtotime($holiday['holiday_date'])); ?></span>
                    </div>
                    <div class="holiday-details">
                        <h3><?php echo htmlspecialchars($holiday['holiday_name']); ?></h3>
                        <p class="days-left">
                            <?php 
                                $days = ceil((strtotime($holiday['holiday_date']) - time()) / (60 * 60 * 24));
                                if ($days > 0) {
                                    echo $days . " days away";
                                } else if ($days == 0) {
                                    echo "Today!";
                                }
                            ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="admin-holiday.php" class="card-link">View All Holidays</a>
    <?php else: ?>
        <div class="no-holidays">
            <i class="fas fa-calendar-times"></i>
            <p>No upcoming holidays.</p>
        </div>
    <?php endif; ?>
</div>
<div class="dashboard">
    <div class="card">
        <h3>New Leave Requests</h3>
        <h2><?php echo $pending_leaves; ?></h2>
        <p>view all the leave requests of the employees in the company</p>
        <a href="admin-leave-request.php" class="card-link">View</a>
    </div>
</div>
        
        </div>
    </main>
</body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>