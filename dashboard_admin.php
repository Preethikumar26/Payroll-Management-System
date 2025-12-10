<?php
// Add this before <body> to get data from DB
require_once "db_connect.php"; // or your actual DB config file

// Count total employees
$emp_query = mysqli_query($conn, "SELECT COUNT(*) AS total_employees FROM employees");
$emp_result = mysqli_fetch_assoc($emp_query);
$total_employees = $emp_result['total_employees'];

// Count total leave requests
// Count pending leave requests only
$leave_query = mysqli_query($conn, "SELECT COUNT(*) AS pending_leaves FROM emp_leave_requests WHERE status = 'Pending'");
$leave_result = mysqli_fetch_assoc($leave_query);
$pending_leaves = $leave_result['pending_leaves'];
?>



<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Payroll System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            background-color: #f5f5f5;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #2c3e50;
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 30px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 15px 25px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #34495e;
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
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            flex: 1 1 220px;
            background: white;
            padding: 20px;
            border-radius: 10px;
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
    <h2>Admin Panel</h2>
    <a href="dashboard_admin.php">Dashboard Home</a>
    <a href="admin/manage_employees.php">Manage Employees</a>
    <a href="admin/attendance.php">Track Attendance</a>
    <a href="admin/leaves.php">Manage Leaves</a>
    <a href="admin/salary.php">Salary Calculation</a>
    <a href="admin/payslip.php">Payslip Generation</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="topbar">
        <h1>Payroll Management - Admin Dashboard</h1>
        <a class="logout-btn" href="logout.php">Logout</a>
    </div>

    <div class="dashboard-welcome">
        Welcome, Admin! Choose an action below:
    </div>

    <div class="card-container">
    <div class="card">
        <h2>Total Employees</h2>
        <p style="font-size: 24px; color: #27ae60;"><?php echo $total_employees; ?></p>
    </div>
    <div class="card">
        <h2>Pending Leave Requests</h2>
<p style="font-size: 24px; color: #e67e22;"><?php echo $pending_leaves; ?></p>

    </div>
</div>

</div>

</body>
</html>
