<?php
session_start();
include "Database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$result = $conn->query("SELECT * FROM Question ORDER BY RAND()");


if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Quiz Page</title>

    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4CAF50, #2196F3);
            min-height: 100vh;
        }

        .quiz-container {
            background: white;
            padding: 30px;
            margin: 40px auto;
            border-radius: 15px;
            width: 90%;
            max-width: 800px;
        }

        .timer {
            font-size: 20px;
            font-weight: bold;
            color: red;
            text-align: right;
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

                    <a href="login.php" class="btn btn-danger">Logout</a>
                </ul>
            </div>
        </div>
    </nav>

    <div class="quiz-container shadow">

        <h3 class="text-center mb-3">Take a Quiz</h3>

        <!-- TIMER -->
        <div class="timer" id="timer">Time: 20:00</div>

        <form method="post" action="result.php" id="quizForm">

            <?php
            $number = 1;
            while ($row = $result->fetch_assoc()) {
                ?>

                <div class="mb-4">
                    <p><strong><?php echo $number++; ?>. <?php echo htmlspecialchars($row['question_text']); ?></strong></p>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer[<?php echo $row['ID']; ?>]" value="A"
                            required>
                        <label class="form-check-label"><?php echo htmlspecialchars($row['option_a']); ?></label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer[<?php echo $row['ID']; ?>]" value="B">
                        <label class="form-check-label"><?php echo htmlspecialchars($row['option_b']); ?></label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer[<?php echo $row['ID']; ?>]" value="C">
                        <label class="form-check-label"><?php echo htmlspecialchars($row['option_c']); ?></label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer[<?php echo $row['ID']; ?>]" value="D">
                        <label class="form-check-label"><?php echo htmlspecialchars($row['option_d']); ?></label>
                    </div>
                </div>

            <?php } ?>

            <button type="submit" class="btn btn-dark w-100">Submit Quiz</button>

        </form>
    </div>

    <!-- TIMER SCRIPT -->
    <script>
        let time = 20 * 60; // 50 minutes
        let timer = setInterval(function () {
            let minutes = Math.floor(time / 60);
            let seconds = time % 60;
            seconds = seconds < 10 ? "0" + seconds : seconds;
            document.getElementById("timer").innerHTML = "Time: " + minutes + ":" + seconds;
            time--;
            if (time < 0) {
                clearInterval(timer);
                alert("⏰ Time is up! Submitting...");
                document.getElementById("quizForm").submit();
            }
        }, 1000);
    </script>

</body>

</html>