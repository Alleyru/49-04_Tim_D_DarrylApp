<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_armada';

$conn = new mysql ($host, $user, $password, $database);

if ($conn->connect_error) {
    die('', $conn->connect_error);
}
?>

