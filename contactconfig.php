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
$email = $DBConnect->real_escape_string($_POST['email']);
$phone = $DBConnect->real_escape_string($_POST['phone']);
$message = $DBConnect->real_escape_string($_POST['message']);

//Save to Database
$sql = "INSERT INTO contactus (fname, mname, lname, email, phone, message) VALUES('" . $fname . "', '" . $mname . "', '" . $lname . "', '" . $email . "', '" . $phone . "', '" . $message . "')";

if (!$result = $DBConnect->query($sql)) {

    die('Error Saving to Database [' . $Conn->error . ']');
} 
else
header("location: index.php?page=Submit"); //Go to any web page you like.

}
