<?php
require 'db.php';

try {
    // Get current year
    $currentYear = date('Y');
    
    // Fetch all holidays for the current year without status filter
    $stmt = $pdo->prepare("
        SELECT 
            Holiday_id,
            Holiday_name,
            Holiday_description,
            Holiday_date,
            Status
        FROM 
            holidays 
        WHERE 
            YEAR(Holiday_date) = :year
        ORDER BY 
            Holiday_date ASC
    ");
    
    $stmt->execute(['year' => $currentYear]);
    $holidays = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Group holidays by month
    $holidaysByMonth = [];
    foreach ($holidays as $holiday) {
        $month = date('F Y', strtotime($holiday['Holiday_date']));
        if (!isset($holidaysByMonth[$month])) {
            $holidaysByMonth[$month] = [];
        }
        $holidaysByMonth[$month][] = $holiday;
    }
    
} catch(PDOException $e) {
    error_log($e->getMessage());
    $error = "Sorry, there was an error retrieving the holidays.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Holidays - MyCompany</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .month-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .month-card h3 {
            color: #2c3e50;
            margin-top: 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        .days-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .days-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .days-list li:last-child {
            border-bottom: none;
        }

        .holiday-description {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            margin-left: 8px;
        }

        .status-active {
            background-color: #e1f7e1;
            color: #2ecc71;
        }

        .status-inactive {
            background-color: #ffe6e6;
            color: #e74c3c;
        }

        .holiday-date {
            font-weight: bold;
            color: #34495e;
        }

        .holiday-name {
            color: #2c3e50;
            margin-right: 5px;
        }

        .no-holidays {
            grid-column: 1 / -1;
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <header>
        <a href="emp-dashboard.php" class="logo">EMS</a>
        <nav class="navigation">
            <a href="emp-dashboard.php">Dashboard</a>
            <a href="emp-attendance.php">Attendance</a>
            <a href="emp-attendance-list.php">Attendance List</a>
            <a href="emp-salary.php">Pay Slip</a>
            <a href="emp-holiday.php" class="active">Holidays</a>
            <a href="emp-absence.php">Notify Absence</a>
            <a href="emp-profile.php">Profile</a>
            <a href="index.php">Log out</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Holidays</h1>
        <p>View all company holidays for <?php echo $currentYear; ?>.</p>
    </section>

    <main>
        <?php if (isset($error)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php else: ?>
            <div class="calendar-grid">
                <?php if (empty($holidaysByMonth)): ?>
                    <p class="no-holidays">No holidays have been added for <?php echo $currentYear; ?>.</p>
                <?php else: ?>
                    <?php foreach ($holidaysByMonth as $month => $monthHolidays): ?>
                        <div class="month-card">
                            <h3><?php echo htmlspecialchars($month); ?></h3>
                            <ul class="days-list">
                                <?php foreach ($monthHolidays as $holiday): ?>
                                    <li>
                                        <span class="holiday-date">
                                            <?php echo date('d', strtotime($holiday['Holiday_date'])); ?>
                                        </span>
                                        <span class="holiday-name">
                                            <?php echo htmlspecialchars($holiday['Holiday_name']); ?>
                                        </span>
                                        <span class="status-badge <?php echo $holiday['Status'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $holiday['Status'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                        <?php if (!empty($holiday['Holiday_description'])): ?>
                                            <div class="holiday-description">
                                                <?php echo htmlspecialchars($holiday['Holiday_description']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    </body>
<footer>
        <p>© 2025 Employee Management System</p>
</footer>
</html>