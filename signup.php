<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<div class="container" style="padding-top: 100px;">
    <h2>Sign Up</h2>
    <form method="post">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" required>

        <label>Password:</label>
        <input type="password" name="password" class="form-control" required>

        <label>First Name:</label>
        <input type="text" name="first" class="form-control" required>

        <label>Last Name:</label>
        <input type="text" name="last" class="form-control" required>

        <label>Contact Number:</label>
        <input type="text" name="contact" class="form-control" required>

        <label>User Type:</label>
        <select name="type" class="form-control">
            <option value="student">Student</option>
            <option value="instructor">Instructor</option>
        </select>
        <br>
        <button type="submit" name="signup" class="btn btn-primary">Sign Up</button>
        <a href="login.php" class="btn btn-success" style="margin-left:10px;">Login</a>
    </form>

    <?php
    if(isset($_POST['signup'])){
        
        $first = $_POST['first'];
        $last = $_POST['last'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $contact = $_POST['contact'];
        $type = $_POST['type'];

        if ($type === 'student') {
            
            $student_id = 'ST' . rand(100, 999);

            $query = "SELECT student_signup($1,$2,$3,$4,$5,'PR005',$6)";
            $params = array($student_id, $first, $last, $email, $contact, $password);

            $result = pg_query_params($dbconn, $query, $params);

            if ($result) {
                echo "<div class='alert alert-success'>Student registered! Your ID: $student_id</div>";
            } else {
                echo "<div class='alert alert-danger'>Error: " . pg_last_error($dbconn) . "</div>";
            }

        } else {

            $instructor_id = 'IN' . rand(100, 999);

            $query = "SELECT instructor_signup($1,$2,$3,'DP001',$4,$5)";
            $params = array($instructor_id, $first, $last, $email, $password);

            $result = pg_query_params($dbconn, $query, $params);

            if ($result) {
                echo "<div class='alert alert-success'>Instructor registered! Your ID: $instructor_id</div>";
            } else {
                echo "<div class='alert alert-danger'>Error: " . pg_last_error($dbconn) . "</div>";
            }
        }
    }
    ?>
</div>

<?php include 'footer.php'; ?>
