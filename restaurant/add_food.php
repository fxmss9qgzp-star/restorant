<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$message = '';

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Файл суретін өңдеу
    $image = $_FILES['image']['name'];
    $target = "uploads/food_images/".basename($image);

    if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
        $stmt = $conn->prepare("INSERT INTO menu (title, price, description, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $title, $price, $description, $image);
        if($stmt->execute()){
            $message = "Тағам қосылды!";
        } else {
            $message = "Қате шықты!";
        }
        $stmt->close();
    } else {
        $message = "Сурет жүктелмеді!";
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Тағам қосу - Жемчужина</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="add-food-container">
    <h2>Жаңа тағам қосу</h2>
    <?php if($message != '') { echo '<p class="message">'.$message.'</p>'; } ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Тағам атауы" required><br><br>
        <input type="number" name="price" placeholder="Бағасы" required><br><br>
        <textarea name="description" placeholder="Сипаттамасы" required></textarea><br><br>
        <input type="file" name="image" required><br><br>
        <button type="submit" name="submit">Қосу</button>
    </form>
</section>

</body>
</html>