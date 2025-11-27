<?php
session_start();
require "db.php"; // $dbconn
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

// --- FETCH ALL COURSES ---
$all_courses = pg_query($dbconn, "SELECT course_id, name, credits FROM courses ORDER BY name ASC");

// --- FETCH ENROLLED COURSES ---
$enrolled_result = pg_query_params(
    $dbconn,
    "SELECT c.course_id, c.name, c.credits
     FROM courses c
     JOIN enrollments e ON c.course_id = e.course_id
     WHERE e.student_id = $1
     ORDER BY c.name ASC",
    [$student_id]
);

$enrolled_ids = [];
$enrolled_courses = [];
while ($row = pg_fetch_assoc($enrolled_result)) {
    $enrolled_ids[] = $row['course_id'];
    $enrolled_courses[] = $row; // store full course info for summary
}

// --- HANDLE ENROLL BUTTON ---
if (isset($_POST['enroll'])) {
    $course_to_enroll = $_POST['course_id'];

    // Prevent duplicate enrollment
    if (!in_array($course_to_enroll, $enrolled_ids)) {
        $insert = pg_query_params(
            $dbconn,
            "INSERT INTO enrollments (student_id, course_id) VALUES ($1, $2)",
            [$student_id, $course_to_enroll]
        );

        if ($insert) {
            // Refresh page to update enrolled courses
            echo "<script>alert('Enrolled successfully!'); window.location='enroll.php';</script>";
            exit;
        } else {
            echo "<div class='container'><div class='alert alert-danger'>Error enrolling: " . pg_last_error($dbconn) . "</div></div>";
        }
    } else {
        echo "<div class='container'><div class='alert alert-info'>You are already enrolled in this course.</div></div>";
    }
}
?>

<div class="container" style="padding-top: 80px;">
    <h3>Hello, <?php echo htmlspecialchars($first . ' ' . $last); ?>!</h3>
    <h4>Enroll in Courses:</h4>

    <div class="row">
        <?php while ($course = pg_fetch_assoc($all_courses)): ?>
            <div class="col-md-4">
                <div class="card" style="margin-bottom: 20px;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h5>
                        <p>Credits: <?php echo htmlspecialchars($course['credits']); ?></p>

                        <?php if (in_array($course['course_id'], $enrolled_ids)): ?>
                            <button class="btn btn-secondary" disabled>Enrolled</button>
                        <?php else: ?>
                            <form method="post">
                                <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course['course_id']); ?>">
                                <button type="submit" name="enroll" class="btn btn-primary" style="background-color: #6a0dad; border-color:#6a0dad;">
                                    Enroll
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- --- SHOW ENROLLED COURSES --- -->
    <h4>Your Enrollments:</h4>
    <?php if (count($enrolled_courses) > 0): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Credits</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enrolled_courses as $ec): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($ec['name']); ?></td>
                        <td><?php echo htmlspecialchars($ec['credits']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You have not enrolled in any courses yet.</p>
    <?php endif; ?>

     
</div> 
<a href="login.php" class="btn btn-success">Log Out</a>
<br><br> <!-- adds space between buttons -->
<a href="grade_report.php" class="btn btn-info">View Grade Report</a>


<?php include "footer.php"; ?>
