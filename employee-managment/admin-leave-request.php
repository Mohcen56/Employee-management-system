<?php
session_start();
require_once('db.php');
ini_set('display_errors', 1);

// First, let's add the missing columns if they don't exist
try {
    $alterTable = "ALTER TABLE absence_notifications 
                   ADD COLUMN IF NOT EXISTS status VARCHAR(20) DEFAULT 'pending',
                   ADD COLUMN IF NOT EXISTS submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
    $pdo->exec($alterTable);
} catch(PDOException $e) {
    echo "<p style='color: red;'>Database update error: " . $e->getMessage() . "</p>";
}

// Handle approve/reject actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && isset($_POST['notification_id'])) {
        $action = $_POST['action'];
        $notification_id = $_POST['notification_id'];
        
        // Update the status in database
        $sql = "UPDATE absence_notifications SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $status = ($action == 'approve') ? 'approved' : 'rejected';
        
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $notification_id);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>Leave request has been " . ucfirst($status) . "!</p>";
        } else {
            echo "<p style='color: red;'>Error updating request. Please try again.</p>";
        }
    }
}

// Fetch all absence notifications
$sql = "SELECT * FROM absence_notifications ORDER BY submission_date DESC";
$stmt = $pdo->query($sql);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Absence Management - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="absence.css">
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
            <a href="admin-attendance.php">attendance</a>
            <a href="admin-leave-request.php"class="active">Absence Requests</a>
            <a href="admin-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Absence Management</h1>
        <p>Review and manage employee absence notifications</p>
    </section>

    <main>
        <div class="container">
            <?php if (empty($notifications)): ?>
                <p>No absence notifications found.</p>
            <?php else: ?>
                <?php foreach ($notifications as $notification): ?>
                    <div class="absence-card">
                        <h3>Leave Request - <?php echo htmlspecialchars($notification['employee_name']); ?></h3>
                        <div class="absence-details">
                            <p><strong>Employee ID:</strong> <?php echo htmlspecialchars($notification['employee_id']); ?></p>
                            <p><strong>Reason:</strong> <?php echo htmlspecialchars($notification['reason']); ?></p>
                            <p><strong>Submitted:</strong> <?php echo date('F j, Y, g:i a', strtotime($notification['submission_date'])); ?></p>
                            <p><strong>Status:</strong> 
                                <span class="status-<?php echo $notification['status'] ?? 'pending'; ?>">
                                    <?php echo ucfirst($notification['status'] ?? 'pending'); ?>
                                </span>
                            </p>
                        </div>
                        
                        <?php if (!isset($notification['status']) || $notification['status'] == 'pending'): ?>
                            <div class="action-buttons">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                    <button type="submit" name="action" value="approve" class="approve-btn">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button type="submit" name="action" value="reject" class="reject-btn">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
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