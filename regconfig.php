<?php

//Connect to Database
$DBConnect = mysqli_connect("localhost", "root", "", "my1stdatabase");

if ($DBConnect->connect_error) {
die("You are not connected to Database!!!" . $DBConnect->error);    }

//Get the contact Details
if ((isset($_POST["submit"]))) {
//Receive all input values from the form
$fname = $DBConnect->real_escape_string($_POST['fname']);
$mname = $DBConnect->real_escape_string($_POST['mname']);
$lname = $DBConnect->real_escape_string($_POST['lname']);
$bdate = $DBConnect->real_escape_string($_POST['bdate']);
$sex = $DBConnect->real_escape_string($_POST['sex']);
$email = $DBConnect->real_escape_string($_POST['email']);
$phone = $DBConnect->real_escape_string($_POST['phone']);
$position = $DBConnect->real_escape_string($_POST['position']);
$dept = $DBConnect->real_escape_string($_POST['dept']);

//Save to Database
$sql = "INSERT INTO register (fname, mname, bdate, sex, lname, email, phone, position, dept) VALUES('" . $fname . "', '" . $mname . "', '" . $lname . "', '" . $bdate . "', '" . $sex . "', '" . $email . "', '" . $phone . "', '" . $position . "', '" . $dept . "')";

if (!$result = $DBConnect->query($sql)) {

    die('Error Saving to Database [' . $Conn->error . ']');
} 
else
header("location: index.php?page=Create Account"); //Go to any web page you like.

}
