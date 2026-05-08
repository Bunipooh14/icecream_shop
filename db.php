<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'icecream_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(strip_tags($data)));
}
?>