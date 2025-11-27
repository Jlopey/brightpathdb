<?php
session_start();
require "db.php"; // your database connection

// Check if instructor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'instructor') {
    header("Location: login.php");
    exit;
}

// Get instructor info from session
$instructor_id = $_SESSION['user_id'];
$first_name = $_SESSION['first_name'];

// Fetch students for this instructor with null-safe handling
$query = "
    SELECT 
        s.first_name || ' ' || s.last_name AS student_name,
        s.student_id,
        c.name AS course_name,
        COALESCE(e.grade, 'Not Graded Yet') AS grade
    FROM Enrollments e
    JOIN Students s ON e.student_id = s.student_id
    JOIN Lectures l ON e.course_id = l.course_id
    JOIN Courses c ON e.course_id = c.course_id
    WHERE l.instructor_id = $1
    ORDER BY c.name, s.last_name;
";

$result = pg_query_params($dbconn, $query, array($instructor_id));

?>

<?php include 'header.php'; ?> <!-- include your header -->

<div class="container" style="padding-top: 80px;"> <!-- move content lower from top -->
    <h2 class="mb-3 text-center">Welcome, <?php echo htmlspecialchars($first_name ?? 'Instructor'); ?>!</h2>
    <h4 class="mb-4 text-center">Faculty Grade Report:</h4>

    <?php if ($result && pg_num_rows($result) > 0): ?>
        <div class="d-flex justify-content-center">
            <div class="table-responsive" style="max-width: 900px;">
                <table class="table table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Student Name</th>
                            <th>Student ID</th>
                            <th>Course</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = pg_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['student_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($row['student_id'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($row['course_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($row['grade'] ?? 'Not Graded Yet'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center mt-3">
            <a class="btn btn-danger" href="login.php">Log Out</a>
        </div>
    <?php else: ?>
        <p class="mt-3 text-center">No students have been assigned grades yet.</p>
        <div class="text-center mt-3">
            <a class="btn btn-danger" href="login.php">Log Out</a>
        </div>
    <?php endif; ?>
</div>
