<?php
session_start();
include 'db.php';
$message = '';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? AND password=?");
    $stmt->bind_param("ss",$username,$password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $message = "Қате логин немесе пароль!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Жемчужина</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="login-container">
    <h2>Admin кіру</h2>
    <?php if($message != '') { echo '<p class="message">'.$message.'</p>'; } ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Кіру</button>
    </form>
</section>

</body>
</html>