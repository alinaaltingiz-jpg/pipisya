<?php
$conn = new mysqli("localhost", "root", "", "cleaning");

$message = "";

// Регистрация
if(isset($_POST['register'])){
    $login = $_POST['login'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(login, password) VALUES('$login', '$password')";

    if($conn->query($sql)){
        $message = "Регистрация успешна!";
    } else {
        $message = "Ошибка регистрации";
    }
}

// Авторизация
if(isset($_POST['login_btn'])){
    $login = $_POST['login'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE login='$login'");

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $message = "Добро пожаловать, ".$user['login']."!";
        } else {
            $message = "Неверный пароль";
        }
    } else {
        $message = "Пользователь не найден";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CleanPro</title>
<style>
body{
    font-family: Arial;
    text-align:center;
    background:#f4f4f4;
}
.container{
    width:300px;
    margin:30px auto;
    background:white;
    padding:20px;
}
input{
    width:90%;
    padding:8px;
    margin:5px;
}
button{
    padding:8px 15px;
}
</style>
</head>
<body>

<h1>CleanPro</h1>
<p>Профессиональные услуги клининга квартир и офисов.</p>

<div class="container">

<h3>Регистрация</h3>
<form method="post">
    <input type="text" name="login" placeholder="Логин" required><br>
    <input type="password" name="password" placeholder="Пароль" required><br>
    <button name="register">Зарегистрироваться</button>
</form>

<hr>

<h3>Авторизация</h3>
<form method="post">
    <input type="text" name="login" placeholder="Логин" required><br>
    <input type="password" name="password" placeholder="Пароль" required><br>
    <button name="login_btn">Войти</button>
</form>

<p><?php echo $message; ?></p>

</div>

</body>
</html>
