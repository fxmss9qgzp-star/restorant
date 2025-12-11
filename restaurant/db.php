<?php
$host = "localhost";  // XAMPP-тағы сервер
$user = "root";       // әдепкі қолданушы
$pass = "";           // әдепкі пароль
$dbname = "restaurant";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Қосылуда қате: " . $conn->connect_error);
}
?>