<?php
include 'db.php'; // Дерекқорға қосылу

$today = date('Y-m-d\TH:i'); // Өткен күнді болдырмау үшін

if(isset($_POST['reserve'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $guests = $_POST['guests'];
    $date_time = $_POST['date_time'];

    // Сол күнге брон бар ма тексеру
    $check = $conn->query("SELECT * FROM bookings WHERE date_time = '$date_time'");
    if($check->num_rows > 0){
        $message = "Кешіріңіз, бұл күнге брон бос емес!";
    } else {
        $conn->query("INSERT INTO bookings (name, phone, guests, date_time) 
                     VALUES ('$name','$phone','$guests','$date_time')");
        $message = "Брондау сәтті жасалды!";
    }
}
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Брондау</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <h1>Брондау</h1>
    <nav>
        <a href="index.php">Басты бет</a>
        <a href="menu.php">Меню</a>
        <a href="reserve.php">Брондау</a>
        <a href="login.php">Admin</a>
    </nav>
</header>

<?php 
// Хабарлама шығару
if(isset($message)) echo "<p style='color:gold; text-align:center; margin-top:20px;'>$message</p>"; 
?>

<form method="post" style="display:flex; flex-direction:column; width:300px; margin:40px auto; gap:15px;">
    <input type="text" name="name" placeholder="Атыңыз" required style="padding:10px; border-radius:6px; border:1px solid #d4af37; background:#111; color:#f2f2f2;">
    <input type="text" name="phone" placeholder="Телефон" required style="padding:10px; border-radius:6px; border:1px solid #d4af37; background:#111; color:#f2f2f2;">
    <input type="number" name="guests" placeholder="Қонақтар саны" required style="padding:10px; border-radius:6px; border:1px solid #d4af37; background:#111; color:#f2f2f2;">
    <input type="datetime-local" name="date_time" min="<?= $today ?>" required style="padding:10px; border-radius:6px; border:1px solid #d4af37; background:#111; color:#f2f2f2;">
    <button type="submit" name="reserve" style="padding:10px; border-radius:6px; border:none; background:#d4af37; color:#111; font-weight:bold; cursor:pointer;">Брондау</button>
</form>

</body>
</html>