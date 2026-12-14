<?php

//Connect to Database
$DBConnect = mysqli_connect("localhost", "root", "", "my1stdatabase");

if ($DBConnect->connect_error) {
    die("You are not connected to Database!!!" . $DBConnect->error);
}

//Get the contact Details
if ((isset($_POST["submit"]))) {
    //Receive all input values from the form
    $username = $DBConnect->real_escape_string($_POST['username']);
    $password = $DBConnect->real_escape_string($_POST['password']);

    //Save to Database
    $sql = "INSERT INTO signin (username, password) VALUES('" . $username . "', '" . $password . "')";

    if (!$result = $DBConnect->query($sql)) {

        die('Error Saving to Database [' . $Conn->error . ']');
    } else
        header("location: index.php?page=GS Office"); //Go to any web page you like.

}