<?php
session_start();
include('../config/connect.php');

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users 
              WHERE email = '$email'
              AND password = '$password'
              AND role = 'faculty'
              AND status = 'active'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['faculty_id']   = $user['id'];
        $_SESSION['faculty_name'] = $user['name'];
        $_SESSION['faculty_role'] = $user['role'];

        // ✅ CORRECT
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Email / Password or not Faculty!";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Faculty Login</title>
</head>
<body>

<div class="login-box">
    <h2>Faculty Login</h2>

    <?php if ($error) { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
