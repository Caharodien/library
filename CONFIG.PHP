<?php
/* --------------------------------------
   DATABASE CONFIGURATION
   Change these values to match your database setup
---------------------------------------*/
$conn = mysqli_connect("localhost", "root", "", "library_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* --------------------------------------
   HELPER FUNCTION
   Sanitizes user input to prevent XSS attacks
---------------------------------------*/
function x($v){
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>