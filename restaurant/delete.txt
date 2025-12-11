<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Суретті алу
    $sql = "SELECT image FROM menu WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $imagePath = 'uploads/food_images/'.$row['image'];

    // Суретті өшіру
    if(file_exists($imagePath)){
        unlink($imagePath);
    }

    // Менюдан жазбаны өшіру
    $sql = "DELETE FROM menu WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit();
}
?>