<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "anish";

// Creating database connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check database connection
if(!$conn)
{
    die("Connecton Failed: ". mysqli_connect_error());
}

?>