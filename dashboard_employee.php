<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employee") {
    header("Location: login.php");
    exit();
}

$empId = $_SESSION["user_id"];
$empName = "Preethi K"; // Replace with DB fetch if needed
$profilePhotoPath = "images/profiles/" . $empId . ".jpg";
if (!file_exists($profilePhotoPath)) {
    $profilePhotoPath = "profile.jpg";
}
// Database connection
$conn = new mysqli("localhost", "root", "", "payroll");

// Count total approved leaves for the employee
$leaveQuery = $conn->query("SELECT COUNT(*) AS total_leaves FROM emp_leave_requests WHERE emp_id = $empId AND status = 'Approved'");
$leaveRow = $leaveQuery->fetch_assoc();
$totalLeaves = $leaveRow['total_leaves'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard - Payroll System</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            display: flex;
            background: #f4f6f8;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #34495e;
            color: white;
            height: 100vh;
            padding-top: 20px;
            position: fixed;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .profile-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-section img {
            width: 100px;
            height: 100px;
            border-radius: 70%;
            object-fit: cover;
            margin-bottom: 10px;
            border: 2px solid #ecf0f1;
        }

        .profile-section h3 {
            margin: 5px 0;
            font-size: 16px;
        }

        .profile-section a {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar a {
            display: block;
            width: 100%;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #3d566e;
        }

        /* Main content */
        .main-content {
            margin-left: 240px;
            padding: 20px;
            width: calc(100% - 240px);
        }

        .topbar {
            background: #ffffff;
            padding: 15px 25px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h1 {
            font-size: 22px;
            color: #2c3e50;
        }

        .topbar a.logout-btn {
            text-decoration: none;
            color: #fff;
            background-color: #e74c3c;
            padding: 8px 15px;
            border-radius: 4px;
        }

        .dashboard-welcome {
            font-size: 18px;
            margin-top: 10px;
            color: #444;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 10px;
        }

        .card {
            flex: 1 1 20px;
            background: white;
            padding: 2px;
            border-radius: 1px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .card a {
            text-decoration: none;
            color: #2c3e50;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="profile-section">
        <img src="<?php echo $profilePhotoPath; ?>" alt="Profile Photo">
        <h3><?php echo htmlspecialchars($empName); ?></h3>
        <a href="employee/profile.php">View My Profile</a>
    </div>
    <a href="dashboard_employee.php">Dashboard Home</a>
    <a href="employee/view_attendance.php">View Attendance</a>
    <a href="employee/apply_leave.php">Apply Leave</a>
    <a href="employee/salary_details.php">View Salary</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="topbar">
        <h1>- <?php echo strtoupper($empName); ?> Dashboard</h1>
        <a class="logout-btn" href="logout.php">Logout</a>
    </div>

    <div class="dashboard-welcome">
        Welcome, <?php echo strtoupper($empName); ?>! Here are your available options:
    </div>

    <div class="card-container">
    <div class="card">
        <h2>Total Leaves Taken</h2>
        <p style="font-size: 28px; color: #3498db; font-weight: bold;">
            <?php echo $totalLeaves; ?>
        </p>
    </div>
</div>

        
    </div>
</div>

</body>
</html>
