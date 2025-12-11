<?php
include 'db.php';
$result = $conn->query("SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Меню</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <h1 class="logo">Меню</h1>
    <nav>
        <a href="index.php">Басты бет</a>
        <a href="menu.php">Меню</a>
        <a href="reserve.php">Брондау</a>
        <a href="login.php">Admin</a>
    </nav>
</header>

<section class="menu-container">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="menu-card">
            <img src="uploads/food_images/<?= $row['image'] ?>" alt="<?= $row['title'] ?>">
            <div class="menu-info">
                <h3><?= $row['title'] ?></h3>
                <p><?= $row['description'] ?></p>
                <span class="price"><?= $row['price'] ?> тг</span>
            </div>
        </div>
    <?php endwhile; ?>
</section>

</body>
</html>