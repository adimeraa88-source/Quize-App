<?php 
session_start();
include "Database.php";


if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

/*  ADD QUESTION*/
if(isset($_POST['add_question'])){

    $question = trim($_POST['question']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = $_POST['correct_option'];

    // Validate empty fields
    if($question == "" || $a == "" || $b == "" || $c == "" || $d == ""){
        $_SESSION['error'] = "❌ Please fill all fields!";
        header("Location: admin.php");
        exit;
    }

    // Insert
    $stmt = $conn->prepare("
        INSERT INTO Question 
        (question_text, option_a, option_b, option_c, option_d, correct_option)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("ssssss", $question, $a, $b, $c, $d, $correct);

    if($stmt->execute()){
        $_SESSION['success'] = "✅ Question added successfully!";
    } else {
        $_SESSION['error'] = "❌ Error: " . $stmt->error;
    }

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg,#00776f,#08977f);
    min-height: 100vh;
    font-size: 14px;
}

/* Card container */
.form-container {
    background: white;
    padding: 25px;
    margin: 30px auto;
    border-radius: 12px;
    max-width: 700px;
}

/* Smaller text */
h3 {
    font-size: 20px;
}

.form-control, .btn, label {
    font-size: 14px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container d-flex justify-content-between">
    <span class="navbar-brand">Quiz Admin</span>

    <div>
        <a href="View_result.php" class="btn btn-info btn-sm">Results</a>
        <a href="login.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- FORM -->
<div class="form-container shadow">

<h3 class="text-center mb-4">Add Question</h3>

<!-- Messages -->
<?php
if(isset($_SESSION['success'])){
    echo "<p class='text-success text-center'>{$_SESSION['success']}</p>";
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])){
    echo "<p class='text-danger text-center'>{$_SESSION['error']}</p>";
    unset($_SESSION['error']);
}
?>

<form method="post">

    <textarea class="form-control mb-2" name="question" placeholder="Enter Question" required></textarea>

    <input type="text" class="form-control mb-2" name="option_a" placeholder="Option A" required>
    <input type="text" class="form-control mb-2" name="option_b" placeholder="Option B" required>
    <input type="text" class="form-control mb-2" name="option_c" placeholder="Option C" required>
    <input type="text" class="form-control mb-2" name="option_d" placeholder="Option D" required>

    <label class="form-label mt-2">Correct Answer</label><br>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="correct_option" value="A" required>
        <label class="form-check-label">A</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="correct_option" value="B">
        <label class="form-check-label">B</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="correct_option" value="C">
        <label class="form-check-label">C</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="correct_option" value="D">
        <label class="form-check-label">D</label>
    </div>

    <button class="btn btn-success w-100 mt-3" name="add_question">
        Add Question
    </button>

</form>

</div>


<hr>
<h4 class="text-center mt-4"> All Questions</h4>

<table class="table table-bordered mt-3">
<tr>
    <th>ID</th>
    <th>Question</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM Question ORDER BY ID ASC");

while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?php echo $row['ID']; ?></td>
    <td><?php echo $row['question_text']; ?></td>
    <td>
        <a href="Update.php?id=<?php echo $row['ID']; ?>" class="btn btn-warning btn-sm">Update</a>
        <a href="Delete.php?id=<?php echo $row['ID']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

</body>