<?php
require_once('db.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = $_POST['employee_id'];
    $password = $_POST['password'];

    // Check for default admin credentials
    $default_employee_id = "admin";
    $default_password = "1234";

    if ($employee_id === $default_employee_id && $password === $default_password) {
        $_SESSION['employee_id'] = $default_employee_id;
        $_SESSION['user_type'] = 'admin';
        header("Location: admin-dashboard.php");
        exit();
    }

    // First check admins table
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE Employee_id = ? AND password = ?");
    $stmt->execute([$employee_id, $password]);
    $admin = $stmt->fetch();

    if ($admin) {
        $_SESSION['employee_id'] = $admin['Employee_id'];
        $_SESSION['user_type'] = 'admin';
        header("Location: admin-dashboard.php");
        exit();
    }

    // If not found in admins, check employee table
    $stmt = $pdo->prepare("SELECT * FROM employee WHERE Employee_id = ? AND password = ?");
    $stmt->execute([$employee_id, $password]);
    $employee = $stmt->fetch();

    if ($employee) {
        $_SESSION['employee_id'] = $employee['Employee_id'];
        $_SESSION['user_type'] = 'employee';
        header("Location: emp-dashboard.php");
        exit();
    } else {
        $error = "Invalid Employee ID or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Employee Management System</h1>
    </header>
    <div class="login-container">
        <h2>Employee Login</h2>
        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label class="form-title">Employee ID:</label>
                <input type="text" name="employee_id" required>
            </div>
            <div class="form-group">
                <label class="form-title">Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
    </body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>