
<?php
session_start();
require_once "../config/db.php";

$message = "";

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT user_id, full_name, email, password_hash
            FROM users
            WHERE email = ? AND role = 'admin'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['user_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];

            header("Location: admin_dashboard.php");
            exit;

        } else {
            $message = "Invalid password. Please try again.";
        }

    } else {
        $message = "Admin account not found.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | LUXORA</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f1eb;
}

.admin-login-card {
    width: 100%;
    max-width: 390px;
    padding: 38px 35px;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 8px 35px rgba(0,0,0,0.10);
    text-align: center;
}

.logo {
    color: #b08d57;
    font-size: 30px;
    letter-spacing: 5px;
    margin-bottom: 8px;
}

.gold-line {
    width: 55px;
    height: 3px;
    background: #b08d57;
    margin: 15px auto 25px;
}

.admin-login-card h2 {
    color: #333;
    font-size: 23px;
    margin-bottom: 8px;
}

.subtitle {
    color: #888;
    font-size: 13px;
    margin-bottom: 28px;
}

.input-group {
    text-align: left;
    margin-bottom: 18px;
}

.input-group label {
    display: block;
    font-size: 13px;
    color: #444;
    margin-bottom: 8px;
}

.input-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
}

.input-group input:focus {
    border-color: #b08d57;
}

.login-btn {
    width: 100%;
    padding: 13px;
    margin-top: 8px;
    background: #b08d57;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    background: #92713f;
}

.error-message {
    background: #fff0f0;
    color: #c0392b;
    padding: 10px;
    border-radius: 6px;
    font-size: 13px;
    margin-bottom: 18px;
}

.back-home {
    display: inline-block;
    margin-top: 23px;
    color: #a17d48;
    text-decoration: none;
    font-size: 13px;
}

.back-home:hover {
    text-decoration: underline;
}

@media(max-width: 450px) {
    .admin-login-card {
        width: calc(100% - 30px);
        padding: 30px 24px;
    }
}

</style>

</head>

<body>

<div class="admin-login-card">

    <h1 class="logo">LUXORA</h1>

    <div class="gold-line"></div>

    <h2>Admin Login</h2>

    <p class="subtitle">
        Welcome Back! Access Your Dashboard
    </p>

    <?php if (!empty($message)) { ?>

        <div class="error-message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <form method="POST">

        <div class="input-group">

            <label>Admin Email</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

        </div>

        <div class="input-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

        </div>

        <button type="submit" name="login" class="login-btn">
            LOGIN TO DASHBOARD
        </button>

    </form>

    <a href="../index.php" class="back-home">
        ← Back to Home
    </a>

</div>

</body>
</html>
