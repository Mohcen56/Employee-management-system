<?php
session_start();
require_once('db.php');
// Check if user is logged in
if(!isset($_SESSION['employee_id'])) {
    header("Location: index.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Initialize filter variables
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Prepare the query with employee_id filter
$query = "SELECT * FROM attendance WHERE employee_id = :employee_id";
$params = [':employee_id' => $_SESSION['employee_id']];

// Add date filters if provided
if (!empty($start_date)) {
    $query .= " AND date >= :start_date";
    $params[':start_date'] = $start_date;
}
if (!empty($end_date)) {
    $query .= " AND date <= :end_date";
    $params[':end_date'] = $end_date;
}

$query .= " ORDER BY date DESC, check_in DESC";

// Execute query
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a href="index.html" class="logo">EMS</a>
    <nav class="navigation">
      <a href="emp-dashboard.php">Dashboard</a>
      <a href="emp-attendance.php">Attendance</a>
      <a href="emp-attendance-list.php"class="active">attendance-list</a>
      <a href="emp-salary.php">Pay Slip</a>
      <a href="emp-holiday.php">Holidays</a>
      <a href="emp-absence.php">Notify Absence</a>
      <a href="emp-profile.php">Profile</a>
      <a href="index.php">Log out</a>
      
    </nav>
  </header>
  <section class="hero">
    <h1>Attendance List</h1>
    <p> Check  your attendance status.</p>
  </section>
  <main>

        <?php if (isset($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="filters">
            <form method="GET">
                <div class="filter-group">
                    <label for="start_date">Start Date:</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                </div>
                
                <div class="filter-group">
                    <label for="end_date">End Date:</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                </div>

                <button type="submit">Filter</button>
            </form>
        </div>

        <?php if (!empty($records)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($record['date']); ?></td>
                            <td><?php echo htmlspecialchars($record['check_in']); ?></td>
                            <td><?php echo htmlspecialchars($record['check_out']); ?></td>
                            <td>
                                <?php
                                    $check_in = strtotime($record['check_in']);
                                    $check_out = strtotime($record['check_out']);
                                    $duration = round(($check_out - $check_in) / 3600, 2);
                                    echo $duration . ' hours';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-records">No attendance records found.</div>
        <?php endif; ?>
    </div>
    </body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>