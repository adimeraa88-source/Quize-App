<?php
session_start();
include "Database.php";
$message = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();

        // DEBUG (remove later)
        // print_r($user);

        if(password_verify($password, $user['password'])){
            
     
            $_SESSION['user_id'] = $user['ID']; 
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

        
            if($user['role'] == 'admin'){
                header("Location: admin.php");
            } else {
                header("Location: quiz.php");
            }
            exit;

        } else {
            $message = "❌ Incorrect password!";
        }

    } else {
        $message = "❌ Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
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
        <li class="nav-item"><a class="nav-link" href="Login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="Registor.php">Register</a></li>
         
      </ul>
    </div>
  </div>
</nav>

<!-- Center Card -->
<div class="d-flex justify-content-center align-items-center" style="height: 80vh;">
<div class="card shadow col-md-5 col-sm-10">
<h3 class="text-center mb-4">Login</h3>

<?php if($message != ""){ echo "<p class='text-center text-danger'>$message</p>"; } ?>

<form method="post">

<!-- Email -->
<div class="input-group mb-3">
  <span class="input-group-text"><i class="fa fa-user"></i></span>
  <input type="email" class="form-control" name="email" placeholder="Email" required>
</div>

<!-- Password -->
<div class="input-group mb-3">
  <span class="input-group-text"><i class="fa fa-lock"></i></span>
  <input type="password" class="form-control" name="password" id="login_password" placeholder="Password" required>
  <span class="input-group-text" onclick="toggleLoginPassword()">
    <i class="fa fa-eye" id="toggleLogin"></i>
  </span>
</div>

<button class="btn btn-custom" type="submit" name="login">Login</button>

</form>

</div>
</div>

<script>
function toggleLoginPassword(){
    let pass = document.getElementById("login_password");
    let eye = document.getElementById("toggleLogin");

    if(pass.type === "password"){
        pass.type = "text";
        eye.classList.replace("fa-eye","fa-eye-slash");
    } else {
        pass.type = "password";
        eye.classList.replace("fa-eye-slash","fa-eye");
    }
}
</script>

</body>
</html>