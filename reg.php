<?php
    session_start();
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] == "enrollee") {
        header('location: enrollee_profile.php');
    } else if (isset($_SESSION['user']) && $_SESSION['user']['role'] == "inspector") {
        header('location: app_list_inspector.php');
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
        <form action="registr.php" method="post">
            <div class="main3">
                <h2 class="form">Регистрация</h2>
                <div class="text_block">
                    <input name="name" type="text" placeholder="Имя" required>
                </div>
                <div class="text_block">
                    <input name="second_name" type="text" placeholder="Фамилия" required>
                </div>
                <div class="text_block">
                    <input name="surname" type="text" placeholder="Отчество" required>
                </div>
                <div class="text_block">
                    <input name="login" type="email" placeholder="Логин-почта" required>
                </div>
                <div class="text_block">
                    <input name="password" type="password" placeholder="Пароль" required>
                </div>
                <div class="text_block">
                    <input name="passport" type="number" placeholder="Паспортные данные" required>
                </div>
                <div class="text_block" required>
                    <select name="role">
                        <option value="" disabled selected hidden>Выберите роль</option>
                        <option value="enrollee">Абитуриент</option>
                        <option value="inspector">Проверяющий</option>
                        <option value="boss">Директор</option>
                    </select>
                </div>
                <button class="but_reg">Зарегистрироваться</button>
                <p> 
                    <?php 
                        if(isset($_SESSION["registr_message"])) {
                            echo $_SESSION["registr_message"];
                        }
                        unset($_SESSION["registr_message"])
                    ?> 
                </p>
            </div>
        </form>
    </section>
</body>
</html>