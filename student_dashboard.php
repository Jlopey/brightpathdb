<?php
session_start();
require 'db.php';

// Check if student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
    die("You are not logged in. Please login.");
}

$student_id = $_SESSION['user_id'];
$student_name = $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];

// Fetch enrolled courses
$query = "SELECT c.course_id, c.course_name 
          FROM courses c
          JOIN enrollments e ON c.course_id = e.course_id
          WHERE e.student_id = $1";
$result = pg_query_params($dbconn, $query, array($student_id));

$enrolled_courses = [];
if ($result) {
    while ($row = pg_fetch_assoc($result)) {
        $enrolled_courses[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        .enroll-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        .enroll-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?> <!-- Include your header here -->

    <h1>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h1>
    <h2>Your Enrolled Courses:</h2>

    <?php if (!empty($enrolled_courses)): ?>
        <ul>
            <?php foreach ($enrolled_courses as $course): ?>
                <li><?php echo htmlspecialchars($course['course_name']); ?></li>
            <?php endforeach; ?>
        </ul>
        <a class="enroll-btn" href="enroll.php">Enroll in another course</a>
    <?php else: ?>
        <p>You are not enrolled in any courses yet.</p>
        <a class="enroll-btn" href="enroll.php">Enroll Now</a>
        <br><br>
        <a class="enroll-btn" href="login.php">Log Out</a>

    <?php endif; ?>
</body>
</html>
