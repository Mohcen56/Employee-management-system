<?php
// الاتصال بقاعدة البيانات
require_once('db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);
// حذف الموظف
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM employee WHERE employee_id = :employee_id");
    $stmt->bindParam(':employee_id', $delete_id);
    $stmt->execute();
    header("Location: admin-employees-list.php");
    exit();
}

// تحديث الموظف
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_id'])) {
    $employee_id = $_POST['edit_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = $pdo->prepare("UPDATE employee SET name = :name, email = :email, department = :department WHERE Employee_id = :Employee_id");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':department', $department);
    $stmt->bindParam(':employee_id', $employee_id);
    $stmt->execute();

    header("Location: admin-employees-list.php");
    exit();
}

// استرجاع بيانات الموظفين من قاعدة البيانات
$stmt = $pdo->query("SELECT * FROM employee");
$employees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees List - MyCompany</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <a href="admin-dashboard.php" class="logo">EMS</a>
    <nav class="navigation">
      <a href="admin-dashboard.php">Dashboard</a>
      <a href="admin-holiday.php">Holidays</a>
      <a href="admin-add-employee.php">Add New Employee</a>
      <a href="admin-employees-list.php" class="active">Employees List</a>
      <a href="admin-payroll.php">Salary</a>
      <a href="admin-attendance.php">attendance</a>
      <a href="admin-leave-request.php">Absence Requests</a>
      <a href="admin-profile.php">Profile</a>
      <a href="index.php">Log out</a>
    </nav>
  </header>

  <section class="hero">
    <h1>Employees List</h1>
    <p>View, edit, or delete employee records.</p>
  </section>

  <main>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Employee Name</th>
          <th>Email</th>
          <th>Department</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($employees as $employee): ?>
          <tr>
            <td><?php echo htmlspecialchars($employee['Employee_id'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($employee['Name'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($employee['Email'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($employee['Department'] ?? ''); ?></td>
            <td class="action-buttons">
             
              <a href="?delete_id=<?php echo $employee['Employee_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this employee?');">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

</body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>
