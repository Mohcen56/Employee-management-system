<?php
require_once('db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_employee') {
    try {
        $employee_id = $_POST['employee_id'] ?? '';
        $employee_name = $_POST['employee_name'] ?? '';
        $current_address = $_POST['current_address'] ?? '';       
        $mobile_number = $_POST['mobile_number'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $email = $_POST['email'] ?? '';
        $dob = date('Y-m-d');
        $joining_date = date('Y-m-d');
        $department = $_POST['department'] ?? '';
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $roles = 'employee';
        $status = $_POST['status'] ?? '1';
        $bank_account_number = $_POST['bank_account_number'] ?? '';
        $created_date = date('Y-m-d');
        $modified_date = date('Y-m-d');

        error_log("POST data: " . print_r($_POST, true));
       
        $sql = "INSERT INTO Employee (
                    Employee_id, Name, Current_address, Mobile_number,
                    Gender, Email, DOB, Joining_date, department,
                    Password, Roles, Status, 
                    Bank_account_number, Created_date, Modified_date
                ) VALUES (
                    :employee_id, :employee_name, :current_address, :mobile_number,
                    :gender, :email, :dob, :joining_date, :department,
                    :password,  :roles, :status, 
                    :bank_account_number, :created_date, :modified_date
                )";
        
        $stmt = $pdo->prepare($sql);
        
        $params = [
            ':employee_id' => $employee_id,
            ':employee_name' => $employee_name,
            ':current_address' => $current_address,
            ':mobile_number' => $mobile_number,
            ':gender' => $gender,
            ':email' => $email,
            ':dob' => $dob,
            ':joining_date' => $joining_date,
            ':department' => $department,
            ':password' => $password,
            ':roles' => $roles,
            ':status' => $status,
            ':bank_account_number' => $bank_account_number,
            ':created_date' => $created_date,
            ':modified_date' => $modified_date
        ];
        
        if ($stmt->execute($params)) {
            error_log("Employee added successfully");
            echo "<script>alert('Employee added successfully!');</script>";
        } else {
            error_log("Error: " . implode(", ", $stmt->errorInfo()));
            echo "<script>alert('Error adding employee: " . implode(", ", $stmt->errorInfo()) . "');</script>";
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        echo "<script>alert('Database error: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="admin-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="admin-dashboard.php">Dashboard</a>
            <a href="admin-holiday.php">Holidays</a>
            <a href="admin-add-employee.php" class="active">Add Employee</a>
            <a href="admin-employees-list.php">Employees List</a>
            <a href="admin-payroll.php">Salary</a>
            <a href="admin-attendance.php">attendance</a>
            <a href="admin-leave-request.php">Absence Requests</a>
            <a href="admin-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Employee Management System</h1>
        <p>Add, update, or delete employee records efficiently.</p>
    </section>

    <main>
        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <input type="hidden" name="action" value="add_employee">
            
            <label for="employee_id">Employee ID:</label>
            <input type="text" id="employee_id" name="employee_id" required>

            <label for="password">password</label>
            <input type="text" id="password" name="password" required>

            <label for="employee_name">Employee Name:</label>
            <input type="text" id="employee_name" name="employee_name" required>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email" required>

            <label for="mobile_number">Mobile Number:</label>
            <input type="text" id="mobile_number" name="mobile_number" required>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>

            <label for="department">department:</label>
            <select id="department" name="department" required>
                <option value="">Select department</option>
                <option value="hr">HR</option>
                <option value="it">IT</option>
                <option value="finance">Finance</option>
            </select>

            <label for="bank_account_number">Bank Account Number:</label>
            <input type="text" id="bank_account_number" name="bank_account_number" required>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>

            <label for="current_address">Current Address:</label>
            <textarea id="current_address" name="current_address" required></textarea>
                    <input type="submit" value="Submit" class="btn-submit">
<!-- <button type="button" class="btn-cancel" a href="add__employee.php" >Cancel</button> -->
                </div>
            </div>
        </form>
    </main>
    
    <footer>
        <p>© 2025 Employee Management System</p>
    </footer>

</body>
</html>