<?php
include "Database.php";
$message = "";

if(isset($_POST['register'])){  // make sure matches button name
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        $message = "Passwords do not match!";
    } else {
        // check if email exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $message = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $email, $hashed_password);

            if($stmt->execute()){
                $message = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $message = "Error occurred!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="Style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Quiz App</a>
    <div>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Center Card -->
<div class="d-flex justify-content-center align-items-center" style="height: 80vh;">
<div class="card shadow col-md-5 col-sm-10">
<h3 class="text-center mb-4">Register</h3>

<?php if($message != ""){ echo "<p class='text-center text-danger'>$message</p>"; } ?>

<form method="post" onsubmit="return validatePassword()">

<!-- Email -->
<div class="input-group mb-3">
  <span class="input-group-text"><i class="fa fa-user"></i></span>
  <input type="email" class="form-control" name="email" placeholder="Email" required>
</div>

<!-- Password -->
<div class="input-group mb-3">
  <span class="input-group-text"><i class="fa fa-lock"></i></span>
  <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
  <span class="input-group-text" style="cursor:pointer;" onclick="togglePassword()">
    <i class="fa fa-eye" id="togglePassword"></i>
  </span>
</div>

<!-- Confirm Password -->
<div class="input-group mb-3">
  <span class="input-group-text"><i class="fa fa-lock"></i></span>
  <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
  <span class="input-group-text" style="cursor:pointer;" onclick="togglePassword()">
    <i class="fa fa-eye" id="toggleConfirm"></i>
  </span>
</div>

<button class="btn btn-custom" type="submit" name="register">Register</button>
</form>

</div>
</div>

<script>
function togglePassword(){
    let pass = document.getElementById("password");
    let confirm = document.getElementById("confirm_password");
    let eye1 = document.getElementById("togglePassword");
    let eye2 = document.getElementById("toggleConfirm");

    if(pass.type === "password"){
        pass.type = "text";
        confirm.type = "text";
        eye1.classList.replace("fa-eye","fa-eye-slash");
        eye2.classList.replace("fa-eye","fa-eye-slash");
    } else {
        pass.type = "password";
        confirm.type = "password";
        eye1.classList.replace("fa-eye-slash","fa-eye");
        eye2.classList.replace("fa-eye-slash","fa-eye");
    }
}

function validatePassword(){
    let pass = document.getElementById("password").value;
    let confirm = document.getElementById("confirm_password").value;
    if(pass !== confirm){
        alert("Passwords do not match!");
        return false;
    }
    return true;
}
</script>

</body>
</html>