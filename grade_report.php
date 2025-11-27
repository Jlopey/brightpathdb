<?php
session_start();
require "db.php";
include "header.php";

// --- SESSION CHECK ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
    echo "<div class='container'><div class='alert alert-danger'>You are not logged in as a student. Please login.</div></div>";
    include "footer.php";
    exit;
}

$student_id = $_SESSION['user_id'];
$first = $_SESSION['first_name'];
$last = $_SESSION['last_name'];

// --- FETCH ENROLLED COURSES AND GRADES ---
$query = "
    SELECT c.course_id, c.name AS course_name, c.credits, e.grade
    FROM enrollments e
    JOIN courses c ON e.course_id = c.course_id
    WHERE e.student_id = $1
    ORDER BY c.name ASC
";
$result = pg_query_params($dbconn, $query, [$student_id]);

if (!$result) {
    echo "<div class='container'><div class='alert alert-danger'>Error fetching grades: " . pg_last_error($dbconn) . "</div></div>";
    include "footer.php";
    exit;
}

?>

<div class="container" style="padding-top: 80px;">
    <h3><?php echo htmlspecialchars($first . ' ' . $last); ?>'s Grade Report</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Course ID</th>
                <th>Course Name</th>
                <th>Credits</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_credits = 0;

            while ($row = pg_fetch_assoc($result)):
                $total_credits += $row['credits'];
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['course_id']); ?></td>
                <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                <td><?php echo htmlspecialchars($row['credits']); ?></td>
                <td><?php echo htmlspecialchars($row['grade'] ?? 'N/A'); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="2"><strong>Total Credits</strong></td>
                <td colspan="2"><strong><?php echo $total_credits; ?></strong></td>
            </tr>
        </tbody>
    </table>

    <a href="student_dashboard.php" class="btn btn-success">Back to Dashboard</a>
    
</div>

<?php include "footer.php"; ?>
