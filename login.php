<?php
session_start();
require "db.php"; // connects and sets $dbconn

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "All fields are required.";
    } else {
        $query = "SELECT * FROM user_login($1, $2);";
        $result = pg_query_params($dbconn, $query, [$email, $password]);

        if ($result && pg_num_rows($result) > 0) {
            $user = pg_fetch_assoc($result);

            // Store session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['user_type'] = $user['user_type'];

            // Redirect
            if ($user['user_type'] === 'student') {
                header("Location: student_dashboard.php");
            } else {
                header("Location: instructor_dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="container" style="max-width: 400px; margin: 100px auto;">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

        <label>Password:</label>
        <input type="password" name="password" class="form-control" required>
        <br>
        <button type="submit" class="btn btn-primary" style="background-color: #6a0dad; border-color: #6a0dad;">Login</button>
        <a href="signup.php" class="btn btn-success" style="margin-left:10px;">Sign Up</a>
    </form>
</div>

<?php include 'footer.php'; ?>
