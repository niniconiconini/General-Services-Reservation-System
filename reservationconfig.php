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
    $acttitle = $DBConnect->real_escape_string($_POST['acttitle']);
    $actpurpose = $DBConnect->real_escape_string($_POST['actpurpose']);
    $actstart = $DBConnect->real_escape_string($_POST['actstart']);
    $actend = $DBConnect->real_escape_string($_POST['actend']);
    $restype = $DBConnect->real_escape_string($_POST['restype']);
    $res = $DBConnect->real_escape_string($_POST['res']);

    //Save to Database
    $sql = "INSERT INTO reservation (username, acttitle, actpurpose, actstart, actend, restype, res) VALUES('" . $username . "', '" . $acttitle . "', '" . $actpurpose . "', '" . $actstart . "', '" . $actend . "', '" . $restype . "', '" . $res . "')";

    if (!$result = $DBConnect->query($sql)) {

        die('Error Saving to Database [' . $Conn->error . ']');
    } else
        header("location: index.php?page=Create Reservation"); //Go to any web page you like.

}

?>