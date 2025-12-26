<?php
require_once 'db.php';

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate input
        $Employee_id = trim($_POST['Employee_id']);
        $employee_name = trim($_POST['employee_name']);
        $monthly_salary = floatval($_POST['monthly_salary']);
        $attended_days = intval($_POST['attended_days']);
        $absent_days = intval($_POST['absent_days']);
        
        // Basic validation
        if ($attended_days + $absent_days > 22) {
            throw new Exception("Total days cannot exceed 22 working days");
        }
        
        if ($monthly_salary <= 0) {
            throw new Exception("Monthly salary must be greater than 0");
        }

        // Calculate salary
        $daily_rate = $monthly_salary / 22;
        $deduction_amount = $daily_rate * $absent_days;
        $calculated_salary = $monthly_salary - $deduction_amount;
        
        // Insert into database
        $sql = "INSERT INTO payrolls (Employee_id, employee_name, monthly_salary, attended_days, 
                absent_days, deduction_amount, calculated_salary)
                VALUES (:Employee_id, :employee_name, :monthly_salary, :attended_days, 
                :absent_days, :deduction_amount, :calculated_salary)";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':Employee_id' => $Employee_id,
            ':employee_name' => $employee_name,
            ':monthly_salary' => $monthly_salary,
            ':attended_days' => $attended_days,
            ':absent_days' => $absent_days,
            ':deduction_amount' => $deduction_amount,
            ':calculated_salary' => $calculated_salary
        ]);

        $success_message = "Payroll record added successfully!";
    }

    // Fetch records
    $result = $pdo->query("SELECT * FROM payrolls ORDER BY payment_date DESC");

} catch (Exception $e) {
    $error_message = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Calculator with Absence Tracking</title>
    <link rel="stylesheet" href="style.css">
 
</head>
<body>
<header>
  <a href="admin-dashboard.php" class="logo">EMS</a>
  <nav class="navigation">
    <a href="admin-dashboard.php" >Dashboard</a>
    
    <a href="admin-holiday.php"> holidays</a>
    <a href="admin-add-employee.php">add a new employee</a>
    <a href="admin-employees-list.php">employees list</a>
    <a href="admin-payroll.php"class="active">Salary</a>
    <a href="admin-attendance.php">attendance</a>
    <a href="admin-leave-request.php">Absence Requests</a>
    <a href="admin-profile.php">Profile</a>
    <a href="index.php">Log out</a>
  </nav>
</header>
<section class="hero">
<h1>Payroll Calculator with Absence Tracking</h1>
<p>Add, update, or delete salary records for employees.</p>
</section>
    
    <?php if (isset($error_message)): ?>
        <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <?php if (isset($success_message)): ?>
        <div class="success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="Employee_id">Employee ID:</label>
            <input type="text" id="Employee_id" name="Employee_id" required>
        </div>
        <div class="form-group">
            <label for="employee_name">Employee Name:</label>
            <input type="text" id="employee_name" name="employee_name" required>
        </div>
        <div class="form-group">
            <label for="monthly_salary">Monthly Salary:</label>
            <input type="number" id="monthly_salary" name="monthly_salary" step="0.01" min="0" required>
        </div>
        <div class="form-group">
            <label for="attended_days">Days Attended:</label>
            <input type="number" id="attended_days" name="attended_days" min="0" max="22" required>
        </div>
        <div class="form-group">
            <label for="absent_days">Days Absent:</label>
            <input type="number" id="absent_days" name="absent_days" min="0" max="22" required>
        </div>
        
        <button type="submit">Calculate Salary</button>
    </form>

    <h3>Payroll Records</h3>
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Employee Name</th>
                <th>Monthly Salary</th>
                <th>Days Attended</th>
                <th>Days Absent</th>
                <th>Deduction Amount</th>
                <th>Final Salary</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result): foreach($result as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['Employee_id']); ?></td>
                <td><?php echo htmlspecialchars($row['employee_name']); ?></td>
                <td><?php echo number_format($row['monthly_salary'], 2); ?></td>
                <td><?php echo $row['attended_days']; ?></td>
                <td><?php echo $row['absent_days']; ?></td>
                <td><?php echo number_format($row['deduction_amount'], 2); ?></td>
                <td><?php echo number_format($row['calculated_salary'], 2); ?></td>
                <td><?php echo $row['payment_date']; ?></td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>