<?php
session_start();
require_once('db.php');
ini_set('display_errors', 1);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_name = $_POST['employee-name'];
    $employee_id = $_POST['employee-id'];
    $reason = $_POST['reason'];

    if (empty($employee_name) || empty($employee_id) || empty($reason)) {
        echo "<p style='color: red;'>All fields are required!</p>";
    } else {
        $sql = "INSERT INTO absence_notifications (employee_name, employee_id, reason) 
                VALUES (:employee_name, :employee_id, :reason)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':employee_name', $employee_name);
        $stmt->bindParam(':employee_id', $employee_id);
        $stmt->bindParam(':reason', $reason);

        if ($stmt->execute()) {
            echo "<p style='color: green;'>Absence notified successfully!</p>";
        } else {
            echo "<p style='color: red;'>Error: Could not notify absence. Please try again later.</p>";
        }
    }
}

// Fetch employee's absence requests
$employee_id = isset($_SESSION['employee_id']) ? $_SESSION['employee_id'] : '';
$sql = "SELECT * FROM absence_notifications WHERE employee_id = :employee_id ORDER BY submission_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':employee_id', $employee_id);
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notify Absence - MyCompany</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="absence.css">
    

</head>
<body>
    <!-- Header Section -->
    <header>
        <a href="emp-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="emp-dashboard.php">Dashboard</a>
            <a href="emp-attendance.php">Attendance</a>
            <a href="emp-attendance-list.php">attendance-list</a>
            <a href="emp-absence.php">Pay Slip</a>
            <a href="emp-holiday.php">Holidays</a>
            <a href="emp-absence.php" class="active">Notify Absence</a>
            <a href="emp-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Notify Absence</h1>
        <p>Please fill out the form below to notify the admin of your absence. All fields are mandatory.</p>
    </section>

    <main class="container">
        <div class="form-section">
            <h2 class="section-title">Submit New Absence Request</h2>
            <form action="" method="POST">
                <label for="employee-name">Employee Name:</label>
                <input type="text" id="employee-name" name="employee-name" placeholder="Enter your name" required>

                <label for="employee-id">Employee ID:</label>
                <input type="text" id="employee-id" name="employee-id" placeholder="Enter your ID" required>

                <label for="reason">Reason for Absence:</label>
                <textarea id="reason" name="reason" placeholder="Explain why you will be absent" rows="4" required></textarea>

                <input type="submit" value="Notify Admin">
            </form>
        </div>

        <div class="history-section">
            <h2 class="section-title">Your Absence Requests</h2>
            <?php if (empty($notifications)): ?>
                <p>No absence requests found.</p>
            <?php else: ?>
                <?php foreach ($notifications as $notification): ?>
                    <div class="absence-card <?php echo $notification['status'] ?? 'pending'; ?>">
                        <div class="absence-header">
                            <span class="status-badge status-<?php echo $notification['status'] ?? 'pending'; ?>">
                                <?php echo ucfirst($notification['status'] ?? 'Pending'); ?>
                            </span>
                            <span class="absence-date">
                                Submitted: <?php echo date('F j, Y, g:i a', strtotime($notification['submission_date'])); ?>
                            </span>
                        </div>
                        <p><strong>Reason:</strong> <?php echo htmlspecialchars($notification['reason']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    </body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>