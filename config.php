<?php
$conn = new mysqli('localhost','DB_USER','DB_PASS','anentimos');
if($conn->connect_error) die('DB Error');
session_start();
?>
