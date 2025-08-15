<?php
$conn = mysqli_connect("localhost","root", "","nic");

if(!$conn){
    die("Cannot Locate the admin");
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if (mysqli_num_rows($result) > 0){
    echo"Success -.-";
    exit();
} else {
    echo"Log has failed";
}
?>