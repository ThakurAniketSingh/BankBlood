<?php
include 'conn.php';

$name = mysqli_real_escape_string($conn, $_POST['fullname'] ?? '');
$number = mysqli_real_escape_string($conn, $_POST['mobileno'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['emailid'] ?? '');
$age = mysqli_real_escape_string($conn, $_POST['age'] ?? '');
$gender = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
$blood_group = mysqli_real_escape_string($conn, $_POST['blood'] ?? '');
$address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');

$sql = "INSERT INTO donor_details(donor_name,donor_number,donor_mail,donor_age,donor_gender,donor_blood,donor_address) VALUES('{$name}','{$number}','{$email}','{$age}','{$gender}','{$blood_group}','{$address}')";
$result = mysqli_query($conn, $sql) or die("query unsuccessful.");

header("Location: index.php");

mysqli_close($conn);
?>
