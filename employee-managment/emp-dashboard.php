<?php
session_start();
require_once('db.php');

// Check if user is logged in
if (!isset($_SESSION['employee_id'])) {
    header('Location: index.php');
    exit();
}

// Fetch upcoming holidays (next 5 holidays)
$sql_upcoming_holidays = "SELECT holiday_name, holiday_date FROM holidays WHERE holiday_date >= CURDATE() ORDER BY holiday_date ASC LIMIT 2";
$stmt = $pdo->query($sql_upcoming_holidays);
$holidays = $stmt->fetchAll(PDO::FETCH_ASSOC);

try {
    // Fetch latest salary information
    $stmt = $pdo->prepare("
        SELECT monthly_salary, calculated_salary, payment_date 
        FROM payrolls 
        WHERE Employee_id = ? 
        ORDER BY payment_date DESC 
        LIMIT 1
    ");
    $stmt->execute([$_SESSION['employee_id']]);
    $salary_info = $stmt->fetch();

    // Fetch latest leave request
    $stmt = $pdo->prepare("
        SELECT status, submission_date, reason 
        FROM absence_notifications 
        WHERE employee_id = ? 
        ORDER BY submission_date DESC 
        LIMIT 1
    ");
    $stmt->execute([$_SESSION['employee_id']]);
    $leave_status = $stmt->fetch();
} catch (PDOException $e) {    
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - MyCompany</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.html" class="logo">EMS</a>
        <nav class="navigation">
            <a href="emp-dashboard.php" class="active">Dashboard</a>
            <a href="emp-attendance.php">Attendance</a>
            <a href="emp-attendance-list.php">attendance-list</a>
            <a href="emp-salary.php">Pay Slip</a>
            <a href="emp-holiday.php">Holidays</a>
            <a href="emp-absence.php">Notify Absence</a>
            <a href="emp-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Dashboard</h1>
        <p>Welcome to the MyCompany Employee Management System. Navigate through the links above to manage attendance, view pay slips, update your profile, and more.</p>
    </section>

    <main class="dashboard">
        <div class="dashboard-container">
            <div class="card">
                <h3>Monthly Salary</h3>
                <p>your salary for this month</p>
                <p>$<?php echo number_format($salary_info['monthly_salary'] ?? 0, 2); ?></p>
                <a href="emp-salary.php" class="card-link">View Salaries</a>
            </div>
            </div>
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
                    <p>No upcoming holidays.</p>
                </div>
            <?php endif; ?>
        </div>

            
        <div class="dashboard-container">
            <div class="card">
                <h3>Leave Request Status</h3>
                <?php if ($leave_status): ?>
                    <div class="status-container">
                        <span class="status-badge <?php echo strtolower($leave_status['status'] ?? 'pending'); ?>">
                            <?php echo ucfirst($leave_status['status'] ?? 'Pending'); ?>
                        </span>
                        <p>Last Updated: <?php echo date('M d, Y', strtotime($leave_status['submission_date'])); ?></p>
                        <p>Reason: <?php echo htmlspecialchars($leave_status['reason']); ?></p>
                    </div>
                    <a href="emp-absence.php" class="card-link">View All Requests</a>
                <?php else: ?>
                    <p>No leave requests found</p>
                    <a href="emp-absence.php" class="card-link">Submit Request</a>
                <?php endif; ?>     
            </div>       
            </div>
        </div>
    </main>

    <footer>
        <p>© 2025 Employee Management System</p>
    </footer>
</body>
</html>