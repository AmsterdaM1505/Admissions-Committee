<?php 
    session_start();
    require("connect.php");
    if (!isset($_SESSION['user']) &&
    isset($_COOKIE['role']) &&
    isset($_COOKIE['second_name']) &&
    isset($_COOKIE['name']) &&
    isset($_COOKIE['surname']) &&
    isset($_COOKIE['id']) &&
    isset($_COOKIE['log']) &&
    isset($_COOKIE['password'])) {
        $_SESSION['user']= [
            'second_name'=>$_COOKIE['second_name'],
            'name'=> $_COOKIE['name'],
            'surname'=> $_COOKIE['surname'],
            'login'=> $_COOKIE['log'],
            'id'=> $_COOKIE['id'],
            'role'=> $_COOKIE['role']
        ];
    }
    if (isset($_SESSION['user'])) {
        if ($_SESSION['user']['role'] == "enrollee") {
            header('location: enrollee_profile.php');
        } else if ($_SESSION['user']['role'] == "inspector") {
            header('location: app_list_inspector.php');
        } else if ($_SESSION['user']['role'] == "boss") {
            header('location: app_list_boss.php');
        }
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
</head>
<body>
    <?php 
        include "parts/menu.php";
    ?>

    <section>
        <div class="form-box">
            <form action="auth.php" method="post">
                <h2>Login</h2>
                <div class="inputbox">
                    <ion-icon name="mail-outline"></ion-icon>
                    <input name="login" type="email" required>
                    <label for="">Логин</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input name="password" type="password" required>
                    <label for="">Пароль</label>
                </div>
                <div class="forget">
                    <input id="checkbox" type="checkbox"><label for="checkbox" color="gray"> Запомнить меня  </label>
                    <a href="#" color="gray">Забыл пароль</a>
                </div>
                <button>Войти</button>
                <div class="register">
                    <p>Нет аккаунта: <a href="reg.php">Регистрация</a></p>
                    <p> 
                        <?php
                            if(isset($_SESSION['failed_auth'])) {
                                echo $_SESSION['failed_auth'];
                            }
                            unset($_SESSION['failed_auth'])
                        ?> 
                    </p>
                </div>
            </form>
        </div>
        
    </section>
        


    
    
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>