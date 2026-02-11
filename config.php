<?php
$conn = new mysqli("localhost","root","","cloudvault");
if($conn->connect_error){ die("Database error"); }
session_start();
?>