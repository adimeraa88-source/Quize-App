<?php
session_start();
include "Database.php";


if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// taken quize users + results
$sql = "SELECT users.email, results.score, results.total, results.created_at
        FROM results
        JOIN users ON users.ID = results.user_id
        ORDER BY results.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
  <div class="container d-flex justify-content-between">
    <span class="navbar-brand">Result Page</span>

    <div>
       
        <a href="admin.php" class="btn btn-danger btn-sm">Back</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
<h3 class="text-center mb-4"> User Results</h3>

<table class="table table-bordered text-center">
<tr>
    <th>Email</th>
    <th>Score</th>
    <th>Total</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['score']; ?></td>
    <td><?php echo $row['total']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
