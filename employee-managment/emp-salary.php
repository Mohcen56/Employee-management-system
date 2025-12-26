<?php
require_once('db.php');
session_start();

// Check if employee is logged in
if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit();
}

try {
    // Fetch employee's information first
    $stmt = $pdo->prepare("SELECT * FROM employee WHERE Employee_id = ?");
    $stmt->execute([$_SESSION['employee_id']]);
    $employee = $stmt->fetch();

    // Fetch employee's salary records
    $stmt = $pdo->prepare("SELECT * FROM payrolls WHERE Employee_id = ? ORDER BY payment_date DESC");
    $stmt->execute([$_SESSION['employee_id']]);
    $salary_records = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Slip - MyCompany</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <a href="index.html" class="logo">EMS</a>
        <nav class="navigation">
            <a href="emp-dashboard.php" >Dashboard</a>
            <a href="emp-attendance.php">Attendance</a>
            <a href="emp-attendance-list.php">attendance-list</a>
            <a href="emp-salary.php"class="active">Pay Slip</a>
            <a href="emp-holiday.php">Holidays</a>
            <a href="emp-absence.php">Notify Absence</a>
            <a href="emp-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Pay Slip</h1>
        <p>View your salary breakdown and access your pay slips below.</p>
    </section>

    <!-- Main Content -->
    <main>
        <div class="container">
            <?php if (!empty($salary_records)): ?>
                <?php $latest = $salary_records[0]; ?>
                <h2><?php echo date('F Y', strtotime($latest['payment_date'])); ?> Pay Slip</h2>
                
                <ul class="salary-breakdown">
                    <li><strong>Employee ID:</strong> <?php echo htmlspecialchars($_SESSION['employee_id']); ?></li>
                    <li><strong>Basic Salary:</strong> $<?php echo number_format($latest['monthly_salary'], 2); ?></li>
                    <li><strong>Days Attended:</strong> <?php echo $latest['attended_days']; ?></li>
                    <li><strong>Days Absent:</strong> <?php echo $latest['absent_days']; ?></li>
                    <li><strong>Deductions:</strong> $<?php echo number_format($latest['deduction_amount'], 2); ?></li>
                    <li><strong>Net Salary:</strong> $<?php echo number_format($latest['calculated_salary'], 2); ?></li>
                </ul>

                <div class="download-print">
                    <button onclick="window.print()">Print</button>
                    
                </div>

                <h3>Salary History</h3>
                <table class="salary-table">
                    <thead>
                        <tr>
                            <th>Payment Date</th>
                            <th>Monthly Salary</th>
                            <th>Days Attended</th>
                            <th>Days Absent</th>
                            <th>Deductions</th>
                            <th>Net Salary</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($salary_records as $record): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($record['payment_date'])); ?></td>
                            <td>$<?php echo number_format($record['monthly_salary'], 2); ?></td>
                            <td><?php echo $record['attended_days']; ?></td>
                            <td><?php echo $record['absent_days']; ?></td>
                            <td>$<?php echo number_format($record['deduction_amount'], 2); ?></td>
                            <td>$<?php echo number_format($record['calculated_salary'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="message">
                    <p>No salary records found.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer Section -->
    <footer>
        <p>© 2025 Employee Management System</p>
    </footer>
</body>
</html>