<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Жемчужина</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <h1 class="logo">Admin Panel</h1>
    <nav>
        <a href="index.php">Басты бет</a>
        <a href="menu.php">Меню</a>
        <a href="reserve.php">Брондау</a>
        <a href="logout.php">Шығу</a>
    </nav>
</header>

<section class="admin-container">
    <h2>Барлық броньдар</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Аты</th>
            <th>Телефон</th>
            <th>Қонақ саны</th>
            <th>Күні/уақыты</th>
        </tr>
        <?php
        $sql = "SELECT * FROM bookings ORDER BY date_time DESC";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['phone']."</td>
                        <td>".$row['guests']."</td>
                        <td>".$row['date_time']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Броньдар жоқ</td></tr>";
        }
        ?>
    </table>
</section>

</body>
</html>