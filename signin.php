<?php
include "database.php";

$error = "";

if (isset($_POST['login'])) {
    $input = trim($_POST['input']); // username or email
    $password = trim($_POST['password']);

    if (empty($input) || empty($password)) {
        $error = "Please fill all fields!";
    } else {
        $query = mysqli_query($conn,
        "SELECT * FROM users WHERE username='$input' OR email='$input'");

        if (mysqli_num_rows($query) == 1) {
            $user = mysqli_fetch_assoc($query);

            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['username'] = $user['username'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Wrong password!";
            }
        } else {
            $error = "Account not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>Sign In</h2>

<p class="error"><?php echo $error; ?></p>

<form method="POST">
    <input type="text" name="input" placeholder="Username or Email"><br>
    <input type="password" name="password" placeholder="Password"><br>

    <button name="login">Login</button>
</form>

<a href="google_login.php">
   <button class="google">Login with Google</button>
</a>

<a href="signup.php">Create account</a>

</body>
</html>
