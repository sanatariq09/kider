<?php
require 'config/dbc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $first_name = mysqli_real_escape_string($connection, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($connection, $_POST['last_name']);
    $dob = mysqli_real_escape_string($connection, $_POST['dob']);
    $parent_email = mysqli_real_escape_string($connection, $_POST['parent_email']);
    $parent_phone = mysqli_real_escape_string($connection, $_POST['parent_phone']);

    $query = "UPDATE students 
              SET first_name='$first_name', last_name='$last_name', dob='$dob', 
                  parent_email='$parent_email', parent_phone='$parent_phone' 
              WHERE id=$id";

    mysqli_query($connection, $query) or die(mysqli_error($connection));

    header("Location: students.php");
    exit;
}
?>
