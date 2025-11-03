<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $course = $_POST['course'];
    $section = $_POST['section'];
    $first_grading = $_POST['first_grading'];
    $second_grading = $_POST['second_grading'];
    $third_grading = $_POST['third_grading'];
    $fourth_grading = $_POST['fourth_grading'];

    // compute averages
    $first_sem = ($first_grading + $second_grading) / 2;
    $second_sem = ($third_grading + $fourth_grading) / 2;
    $final_average = ($first_sem + $second_sem) / 2;
    $remarks = ($final_average >= 75) ? 'Passed' : 'Failed';

    $sql = "INSERT INTO students (student_id, last_name, first_name, middle_name, course, section, first_grading, second_grading, third_grading, fourth_grading, final_average, remarks)
            VALUES ('$student_id', '$last_name', '$first_name', '$middle_name', '$course', '$section', '$first_grading', '$second_grading', '$third_grading', '$fourth_grading', '$final_average', '$remarks')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?added=1");
        exit();
    }
}

// delete record
if (isset($_GET['delete'])) {
    $student_id = $_GET['delete'];
    $student_id = $conn->real_escape_string($student_id);
    $sql = "DELETE FROM students WHERE student_id='$student_id'";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?deleted=1");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM students ORDER BY student_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Record System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Student Record System</h1>

    <?php if (isset($_GET['added'])): ?>
        <div class="alert success"> Record Added Successfully!</div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert success"> Record Deleted Successfully!</div>
    <?php endif; ?>

    <!--  Add Student Form -->
    <form method="POST" action="index.php" class="student-form">
        <div class="form-row one-row">
            <label>Student ID:</label>
            <input type="text" name="student_id" placeholder="Student ID" required>
        </div>

        <div class="form-row">
            <label>Last Name:</label>
            <input type="text" name="last_name" placeholder="Last Name" required>
        </div>

        <div class="form-row">
            <label>First Name:</label>
            <input type="text" name="first_name" placeholder="First Name" required>
        </div>

        <div class="form-row">
            <label for="middle_name">Middle Name (Optional)</label>
            <input type="text" name="middle_name" id="middle_name" placeholder="Enter middle name">
        </div>

        <div class="form-row">
            <label>Course:</label>
            <select name="course" class="form-input" required>
                <option value="">Select Course</option>
                <option value="BSIT">BSIT - Bachelor of Science in Information Technology</option>
                <option value="BSBA">BSBA - Bachelor of Science in Business Administration</option>
                <option value="BSED">BSED - Bachelor of Science in Education</option>
            </select>
        </div>

        <div class="form-row">
            <label>Section:</label>
            <input type="text" name="section" placeholder="Section" required>
        </div>

        <!-- Grades -->
        <div class="form-row">
            <label>1st Grading:</label>
            <input type="number" name="first_grading" placeholder="Grade" min="0" max="100" required>
        </div>

        <div class="form-row">
            <label>2nd Grading:</label>
            <input type="number" name="second_grading" placeholder="Grade" min="0" max="100" required>
        </div>

        <div class="form-row">
            <label>3rd Grading:</label>
            <input type="number" name="third_grading" placeholder="Grade" min="0" max="100" required>
        </div>

        <div class="form-row">
            <label>4th Grading:</label>
            <input type="number" name="fourth_grading" placeholder="Grade" min="0" max="100" required>
        </div>

        <button type="submit">Add Record</button>
    </form>

    <!-- Student Records Table -->
    <div class="table-container">
        <table class="record-table">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Last Name</th>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Course</th>
                    <th>Section</th>
                    <th>1st</th>
                    <th>2nd</th>
                    <th>1st Sem</th>
                    <th>3rd</th>
                    <th>4th</th>
                    <th>2nd Sem</th>
                    <th>Final</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) { 
                        $first_sem = ($row['first_grading'] + $row['second_grading']) / 2;
                        $second_sem = ($row['third_grading'] + $row['fourth_grading']) / 2;
                        $final = ($first_sem + $second_sem) / 2;
                        $remarks = ($final >= 75) ? 'PASSED' : 'FAILED';
                ?>
                <tr>

                    <td><?= $row['student_id']; ?></td>
                    <td><?= $row['last_name']; ?></td>
                    <td><?= $row['first_name']; ?></td>
                    <td><?= $row['middle_name']; ?></td>
                    <td><?= $row['course']; ?></td>
                    <td><?= $row['section']; ?></td>
                    <td><?= $row['first_grading']; ?></td>
                    <td><?= $row['second_grading']; ?></td>
                    <td><?= number_format($first_sem, 2); ?></td>
                    <td><?= $row['third_grading']; ?></td>
                    <td><?= $row['fourth_grading']; ?></td>
                    <td><?= number_format($second_sem, 2); ?></td>
                    <td><?= number_format($final, 2); ?></td>
                    <td class="<?= strtolower($remarks); ?>"><?= $remarks; ?></td>
                    <td>
                        <a href="index.php?delete=<?= $row['student_id'] ?>" class="delete-link" onclick="return confirm('Delete this record?')"> Delete </a>
                    </td>
                </tr>
                <?php 
                    }
                } else { 
                ?>
                <tr>
                    <td colspan="16" style="text-align: center; padding: 20px;">No student records found.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Simple form validation
    document.querySelector('.student-form').addEventListener('submit', function(e) {
        const inputs = this.querySelectorAll('input[required], select[required]');
        let valid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                valid = false;
                input.style.borderColor = 'red';
            } else {
                input.style.borderColor = '#ccc';
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });

    // Auto-hide success message after 3 seconds
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 3000);
    }
</script>

</body>
</html>
