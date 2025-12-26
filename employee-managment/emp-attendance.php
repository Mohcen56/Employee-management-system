<?php
// Database connection configuration
require_once('db.php');


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $stmt = $pdo->prepare("INSERT INTO attendance (employee_id, name, date, check_in, check_out) 
                              VALUES (:employee_id, :name, :date, :check_in, :check_out)");
        
        $stmt->execute([
            ':employee_id' => $_POST['employee_id'],
            ':name' => $_POST['name'],
            ':date' => $_POST['date'],
            ':check_in' => $_POST['check_in'],
            ':check_out' => $_POST['check_out']
        ]);
        
        $success_message = "Attendance recorded successfully!";
    } catch (PDOException $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a href="emp-dashboard.php" class="logo">EMS</a>
    <nav class="navigation">
      <a href="emp-dashboard.php" >Dashboard</a>
      <a href="emp-attendance.php"class="active">Attendance</a>
      <a href="emp-attendance-list.php">attendance-list</a>
      <a href="emp-salary.php">Pay Slip</a>
      <a href="emp-holiday.php">Holidays</a>
      <a href="emp-absence.php">Notify Absence</a>
      <a href="emp-profile.php">Profile</a>
      <a href="index.php">Log out</a>
      
    </nav>
  </header>
  <section class="hero">
    <h1>Attendance</h1>
    <p>Record your attendance by entering the date and time. Check attendance list to see your attendance status.</p>
  </section>
  <main>
    
       
        
        <?php if (isset($success_message)): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="hidden" name="action" value="add_employee">
                <label for="employee_id">Employee ID:</label>
                <input type="text" id="employee_id" name="employee_id" required>
         
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required>
           

                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>
            

                <label for="check_in">Check-in Time:</label>
                <input type="time" id="check_in" name="check_in" required>
      
                <label for="check_out">Check-out Time:</label>
                <input type="time" id="check_out" name="check_out" required>
            

            <input type="submit" value="Submit Attendance">
        </form>
    </div>
</main>
</body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>