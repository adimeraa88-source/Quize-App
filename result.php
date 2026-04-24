<?php
session_start();
include "Database.php";


if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}


if(!isset($_POST['answer'])){
    $_SESSION['error'] = "❌ You didn't answer any questions!";
    header("Location: quiz.php");
    exit;
}

$user_answers = $_POST['answer'];
$total_questions = count($user_answers);
$correct_count = 0;

// Fetch correct answers from DB
$ids = implode(",", array_keys($user_answers)); // IDs of submitted questions
$sql = "SELECT ID, correct_option, question_text FROM Question WHERE ID IN ($ids)";
$result = $conn->query($sql);

$feedback = [];

while($row = $result->fetch_assoc()){
    $q_id = $row['ID'];
    $correct = $row['correct_option'];
    $user_ans = isset($user_answers[$q_id]) ? $user_answers[$q_id] : '';
    
    if($user_ans === $correct){
        $correct_count++;
    }

    $feedback[] = [
        'question' => $row['question_text'],
        'correct' => $correct,
        'your' => $user_ans
    ];
}

$score = round(($correct_count / $total_questions) * 100);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO results (user_id, score, total) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $user_id, $correct_count, $total_questions);
$stmt->execute();

?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
body {
    font-size: 14px;
}

.result-container {
    max-width: 800px;
    margin: 30px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    font-size: 14px;
}

h2 {
    font-size: 20px;
}

p {
    font-size: 14px;
    margin-bottom: 6px;
}

.fs-4 {
    font-size: 16px !important;
}

.correct {
    color: green;
    font-weight: 500;
    font-size: 14px;
}

.wrong {
    color: red;
    font-weight: 500;
    font-size: 14px;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Quiz App</a>
    <div>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="Login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="Registor.php">Register</a></li>
      
          
      </ul>
    </div>
  </div>
</nav>
<div class="result-container shadow">
    <h2 class="text-center mb-4" Quiz Result</h2>
    <p class="text-center fs-4">Score: <strong><?php echo $score; ?>%</strong> (<?php echo $correct_count; ?>/<?php echo $total_questions; ?>)</p>
    
    <hr>

    <?php foreach($feedback as $f): ?>
        <div class="mb-3">
            <p><strong>Q:</strong> <?php echo $f['question']; ?></p>
            <p>
                Your answer: 
                <span class="<?php echo $f['your']==$f['correct']?'correct':'wrong'; ?>">
                    <?php echo $f['your'] ?: 'No Answer'; ?>
                </span>
            </p>
            <?php if($f['your'] != $f['correct']): ?>
                <p>Correct answer: <span class="correct"><?php echo $f['correct']; ?></span></p>
            <?php endif; ?>
        </div>
        <hr>
    <?php endforeach; ?>

    <div class="text-center mt-4">
        <a href="quiz.php" class="btn btn-primary">Take Quiz Again</a>
        <a href="login.php" class="btn btn-danger">Logout</a>
    </div>
</div>

</body>
</html>