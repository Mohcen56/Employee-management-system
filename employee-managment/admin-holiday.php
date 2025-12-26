<?php
require_once('db.php');

// إضافة سجل العطلة


// Handle delete request first
if (isset($_POST['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Holidays WHERE Holiday_id = ?");
        $stmt->execute([$_POST['delete_id']]);
       
    } catch (PDOException $e) {
        $message = "Error deleting holiday: " . $e->getMessage();
    }
}

// Handle add holiday
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_id'])) {
    if (isset( $_POST['holiday_name'], $_POST['holiday_description'], 
              $_POST['holiday_date'], $_POST['status'])) {
        
        
        $holiday_name = $_POST['holiday_name'];
        $holiday_description = $_POST['holiday_description'];
        $holiday_date = $_POST['holiday_date'];
        $created_date = date('Y-m-d');
        $modified_date = date('Y-m-d');
        $status = $_POST['status'];

        try {
            $sql = "INSERT INTO Holidays (
                         Holiday_name, Holiday_description, Holiday_date, 
                        Created_date, Modified_date, Status
                    ) VALUES (
                         :holiday_name, :holiday_description, :holiday_date, 
                        :created_date, :modified_date, :status
                    )";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':holiday_name', $holiday_name);
            $stmt->bindParam(':holiday_description', $holiday_description);
            $stmt->bindParam(':holiday_date', $holiday_date);
            $stmt->bindParam(':created_date', $created_date);
            $stmt->bindParam(':modified_date', $modified_date);
            $stmt->bindParam(':status', $status);

            if ($stmt->execute()) {
                $message = "Holiday added successfully!";
            } else {
                $message = "Error adding holiday.";
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// Rest of your existing code remains the same...

// جلب بيانات الإجازات من جدول Holidays
$sql = "SELECT * FROM Holidays";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$holidays = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Holidays Management</title>
</head>
<body>
    <header>
        <a href="admin-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="admin-dashboard.php">Dashboard</a>
            <a href="admin-holiday.php" class="active">holidays</a>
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
        <h1>Manage Holidays</h1>
        <p>View detailed information about holidays</p>
    </section>

    <?php if (isset($message)): ?>
        <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <main>
        <form method="POST">
            <div class="form-group">
                <label for="holiday_name">Holiday Name</label>
                <input type="text" name="holiday_name" required>
            </div>
            
            <div class="form-group">
                <label for="holiday_description">Description</label>
                <input type="text" name="holiday_description" required>
            </div>
            
            <div class="form-group">
                <label for="holiday_date">Date</label>
                <input type="date" name="holiday_date" required>
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <input type="submit" value="Add Holiday">
        </form>

        <table>
            <thead>
                <tr>
                    
                    <th>Holiday Name</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($holidays as $holiday): ?>
                <tr>
                  
                    <td><?php echo htmlspecialchars($holiday['Holiday_name']); ?></td>
                    <td><?php echo htmlspecialchars($holiday['Holiday_description']); ?></td>
                    <td><?php echo htmlspecialchars($holiday['Holiday_date']); ?></td>
                    <td><?php echo $holiday['Status'] == 1 ? 'Active' : 'Inactive'; ?></td>
                    <td class="action-buttons">
    <form method="POST" style="display: inline;">
        <input type="hidden" name="delete_id" value="<?php echo $holiday['Holiday_id']; ?>">
        <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this holiday?')">Delete</button>
    </form>
</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <
</body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>