<?php
session_start();
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$role'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);

    if ($row) {
        $_SESSION["user_id"] = $row["id"];
        $_SESSION["role"] = $row["role"];

        if ($row["role"] == "admin") {
            header("Location: dashboard_admin.php");
        } else {
            header("Location: dashboard_employee.php");
        }
    } else {
        $error = "Invalid username, password, or role!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Payroll Management System</title>
    <style>
        body {
            background:rgb(255, 255, 255);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .login-container {
            width: 350px;
            margin: 100px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(8, 48, 196, 0.1);
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .login-container input,
        .login-container select {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
            font-size: 15px;
        }

        .login-container button {
            width: 95%;
            padding: 10px;
            background-color:rgb(5, 146, 235);
            color: #ffffff;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        .login-container button:hover {
            background-color:rgb(16, 73, 215);
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Preethi's CustomTech Pvt. Ltd.</h2>
    <h4>"Tailored software. Trusted Solutions"</h4>
    <form method="post" autocomplete="off">
        <input type="text" name="username" placeholder="Enter Username" required><br>
        <input type="password" name="password" placeholder="Enter Password" required><br>

        <select name="role" required>
            <option value="">Select Position</option>
            <option value="admin">Admin</option>
            <option value="employee">Employee</option>
        </select><br>

        <button type="submit">Login</button>
    </form>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <div class="footer">
        © <?php echo date("Y"); ?> Payroll Management System
    </div>
</div>

</body>
</html>
