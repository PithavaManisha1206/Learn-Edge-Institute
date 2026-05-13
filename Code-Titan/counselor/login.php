<?php
session_start();

include('../config/connect.php');


$error = '';

if (isset($_POST['login'])) {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email == '' || $password == '') {
        $error = "Please enter email and password";
    } else {

        $query = "
            SELECT * FROM users
            WHERE email = '$email'
            AND password = '$password'
            AND role = 'counselor'
            AND status = 1
            LIMIT 1
        ";

        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            $_SESSION['counselor_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid credentials or unauthorized access";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Counselor Login</title>

<style>
body {
    background: linear-gradient(135deg, #12195b, #4a5cff);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-box {
    width: 360px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.login-box h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #12195b;
}

.input-group {
    margin-bottom: 18px;
}

.input-group label {
    font-weight: 600;
    font-size: 14px;
    display: block;
    margin-bottom: 6px;
}

.input-group input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.input-group input:focus {
    outline: none;
    border-color: #4a5cff;
    box-shadow: 0 0 5px rgba(74,92,255,0.4);
}

button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #12195b, #4a5cff);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

.error {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
    font-size: 14px;
}

.footer-text {
    text-align: center;
    font-size: 13px;
    margin-top: 15px;
    color: #666;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Counselor Login</h2>

    <?php if ($error != '') { ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

    <form method="post">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <div class="footer-text">
        Authorized Counselors Only
    </div>
</div>

</body>
</html>
