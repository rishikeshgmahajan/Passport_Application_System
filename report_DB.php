<?php

include 'dependancies.php';

$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "reports";

$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
  die("
<div class='alert alert-danger m-5 fs-4 rounded-4'>
    <div class='row'>
        <div class='col'>
            <strong class='text-danger'>Sorry!</strong> Something went wrong.
        </div>
        <div class='col text-end'>
            <a href='report.php' class='btn btn-danger'>Try Again</a>
        </div>
    </div>
</div>
  ".$conn->connect_error);
}

$fname = $_POST['fname'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$location = $_POST['location'];
$issue = $_POST['issue'];


$sql = "INSERT INTO reports (full_name, email, mobile, location, issue) 
VALUES ('$fname', '$email', '$mobile', '$location', '$issue')";

if ($conn->query($sql) === TRUE) {
  echo "
<div class='alert alert-success m-5 fs-4 rounded-4'>
    <div class='row'>
        <div class='col'>
            <strong class='text-success'>Success!</strong> Your issue has been reported.
        </div>
        <div class='col text-end'>
            <a href='report.php' class='btn btn-success'>Go back</a>
        </div>
    </div>
</div>
  ";
} else {
  echo "
<div class='alert alert-danger m-5 fs-4 rounded-4'>
    <div class='row'>
        <div class='col'>
            <strong class='text-danger'>Sorry!</strong> Something went wrong.
        </div>
        <div class='col text-end'>
            <a href='report.php' class='btn btn-danger'>Try Again</a>
        </div>
    </div>
</div>
  "."<br> Error: " .$conn->error;
}

$conn->close();

?>