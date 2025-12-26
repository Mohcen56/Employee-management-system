<?php
session_start();
require_once('db.php');
ini_set('display_errors', 1);

// Check if employee is logged in
if (!isset($_SESSION['employee_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch employee details
$employee_id = $_SESSION['employee_id'];
$sql = "SELECT employee_id, name, current_address, mobile_number, gender, email, department, bank_account_number 
        FROM employee 
        WHERE employee_id = :employee_id";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':employee_id', $employee_id);
$stmt->execute();
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

// If employee not found
if (!$employee) {
    echo "<p style='color: red;'>Employee information not found.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Profile - MyCompany</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="profile-styles.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <a href="emp-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="emp-dashboard.php">Dashboard</a>
            <a href="emp-attendance.php">Attendance</a>
            <a href="emp-attendance-list.php">Attendance List</a>
            <a href="emp-salary.php">Pay Slip</a>
            <a href="emp-holiday.php">Holidays</a>
            <a href="emp-absence.php">Notify Absence</a>
            <a href="emp-profile.php" class="active">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Employee Profile</h1>
        <p>View your personal information and details</p>
    </section>

    <main class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <h2><?php echo htmlspecialchars($employee['name']); ?></h2>
                <p><?php echo htmlspecialchars($employee['department']); ?> Department</p>
            </div>

            <div class="info-group">
                <div class="info-item">
                    <div class="info-label">Employee ID</div>
                    <div class="info-value"><?php echo htmlspecialchars($employee['employee_id']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($employee['email']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Mobile Number</div>
                    <div class="info-value"><?php echo htmlspecialchars($employee['mobile_number']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Gender</div>
                    <div class="info-value"><?php echo htmlspecialchars($employee['gender']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Current Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($employee['current_address']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Bank Account Number</div>
                    <div class="info-value">
                        <?php 
                            $account = $employee['bank_account_number'];
                            // Show only last 4 digits
                            echo str_repeat('*', strlen($account) - 4) . substr($account, -4);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    </body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>