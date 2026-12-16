<?php
include 'config/db.php';

$message = "";
$messageType = "";

if (isset($_POST['register'])) {

    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, password_hash)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php?registered=1");
        exit;
    } else {
        $message = "Registration failed. Email may already exist.";
        $messageType = "error";
    }
}

?>

<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="register_style.css">

<section class="register-page">

    <div class="register-left">

        <span class="register-label">WELCOME TO</span>

        <h1>LUXORA</h1>

        <div class="gold-line"></div>

        <h2>Experience<br>Luxury Living.</h2>

        <p>
            Create your account and discover a world
            of comfort, elegance and exceptional hospitality.
        </p>

    </div>

    <div class="register-right">

        <div class="register-content">

            <span class="form-label">JOIN LUXORA</span>

            <h2>Create Your Account</h2>

            <p class="form-description">
                Enter your details to get started.
            </p>

            <?php if ($message != "") { ?>
                <div class="register-message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST" class="register-form">

                <label>Full Name</label>
                <input type="text" name="full_name"
                       placeholder="Enter your full name" required>

                <label>Email Address</label>
                <input type="email" name="email"
                       placeholder="Enter your email" required>

                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Create a password" required>

                <button type="submit" name="register">
                    CREATE ACCOUNT
                </button>

            </form>

            <p class="login-link">
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>