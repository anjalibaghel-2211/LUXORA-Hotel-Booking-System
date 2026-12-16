<?php
session_start();
require_once "config/db.php";

$message = "";

if (isset($_GET['registered'])) {
    $message = "Registration successful! Please login.";
}

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

$sql = "SELECT user_id, full_name, email, password_hash, account_status
        FROM users
        WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

      if (password_verify($password, $user['password_hash'])) {

    if ($user['account_status'] !== 'Active') {

        $message = "Your account is inactive. Please contact the hotel administrator.";

    } else {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];

        header("Location: index.php");
        exit;
    }

} else {
    $message = "Incorrect password. Please try again.";
} 

    } else {
        $message = "Account not found. Please register first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LUXORA | Guest Login</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f1eb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 350px;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.12);
            text-align: center;
        }

        .login-box h1 {
            color: #b08d57;
            letter-spacing: 3px;
        }

        .login-box h2 {
            color: #333;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #b08d57;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-box button:hover {
            background: #92713f;
        }

        .login-box a {
            color: #b08d57;
            text-decoration: none;
        }

        .error {
            color: red;
            margin: 12px 0;
        }

        .success {
            color: green;
            margin: 12px 0;
        }

    @media (max-width: 480px) {

    body {
        padding: 20px 12px;
        min-height: 100svh;
    }

    .login-box {
        width: 100%;
        max-width: 350px;
        box-sizing: border-box;
        padding: 28px 20px;
        margin: auto;
    }

    .login-box h1 {
        font-size: 27px;
    }

    .login-box h2 {
        font-size: 21px;
    }

    .login-box p {
        font-size: 14px;
        line-height: 1.5;
    }

    .login-box input {
        width: 100%;
        box-sizing: border-box;
    }

    .login-box button {
        width: 100%;
    }
}

    </style>

</head>

<body>

<div class="login-box">

    <h1>LUXORA</h1>

    <h2>Guest Login</h2>

    <p>Welcome Back! Please Login</p>

    <?php if (!empty($message)) { ?>

        <p class="<?php echo isset($_GET['registered']) ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Enter Email"
               required>

        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

    <p>
        <a href="index.php">Back to Home</a>
    </p>

</div>

</body>
</html>