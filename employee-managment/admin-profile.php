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
$sql = "SELECT employee_id, name, email
        FROM admins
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
        <a href="admin-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="admin-dashboard.php">Dashboard</a>
            <a href="admin-holiday.php">holidays</a>
            <a href="admin-add-employee.php">add a new employee</a>
            <a href="admin-employees-list.php">employees list</a>
            <a href="admin-payroll.php">Salary</a>
            <a href="admin-attendance.php">attendance</a>
            <a href="admin-leave-request.php">Absence Requests</a>
            <a href="admin-profile.php"class="active">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Admin Profile</h1>
        <p>View your personal information and details</p>
    </section>

    <main>
        <div class="profile-card">
            <div class="profile-header">
                <h2><?php echo htmlspecialchars($employee['name']); ?></h2>
               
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