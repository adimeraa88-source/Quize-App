<?php
session_start();
include "Database.php";

// Only admin
if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Get question
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM Question WHERE ID=$id");
$row = $result->fetch_assoc();

// Update
if(isset($_POST['update'])){
    $q = $_POST['question'];
    $a = $_POST['option_a'];
    $b = $_POST['option_b'];
    $c = $_POST['option_c'];
    $d = $_POST['option_d'];
    $correct = $_POST['correct_option'];

    $stmt = $conn->prepare("UPDATE Question SET 
        question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_option=? 
        WHERE ID=?");

    $stmt->bind_param("ssssssi", $q, $a, $b, $c, $d, $correct, $id);

    if($stmt->execute()){
        header("Location: admin.php");
        exit;
    } else {
        echo "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Question</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h3>Update Question</h3>

<form method="post">

<textarea class="form-control mb-2" name="question"><?php echo $row['question_text']; ?></textarea>

<input type="text" class="form-control mb-2" name="option_a" value="<?php echo $row['option_a']; ?>">
<input type="text" class="form-control mb-2" name="option_b" value="<?php echo $row['option_b']; ?>">
<input type="text" class="form-control mb-2" name="option_c" value="<?php echo $row['option_c']; ?>">
<input type="text" class="form-control mb-2" name="option_d" value="<?php echo $row['option_d']; ?>">

<label>Correct Answer</label><br>

<?php
$options = ['A','B','C','D'];
foreach($options as $opt){
    $checked = ($row['correct_option'] == $opt) ? "checked" : "";
    echo "<input type='radio' name='correct_option' value='$opt' $checked> $opt ";
}
?>

<br><br>

<button class="btn btn-success" name="update">Update</button>
<a href="admin.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>
</html>