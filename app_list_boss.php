<?php
    session_start();
    if (!isset($_SESSION['user'])) {
        header('location: index.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/main_page.css" rel="stylesheet">
    <script src="https://unpkg.com/ionicons@6.0.1/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- тут используем js -->
    <!-- Таймер сессии -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <?php 
        include "parts/my_timer.php";
    ?>
</head>
<body>
    <?php 
        include "parts/menu.php";
    ?>
    

    <div class="container-fluid">
        <div class="row vh-100">
            <nav class="col-2 d-none d-md-block bg-secondary sidebar ">
                <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_inspector.php">
                                <ion-icon name="home-outline"></ion-icon>
                                <!-- тут используем php -->
                                <!-- выводим данные о текущем пользователе в боковую навигационную панель -->
                                <?php 
                                    require("connect.php");
                                    echo "<p>".$_SESSION["user"]["surname"]."</p><p>".$_SESSION["user"]["name"]."</p><p>".$_SESSION["user"]["second_name"]."</p><p>".$_SESSION["user"]["login"]."</p>";
                                ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_boss.php">
                                <ion-icon name="information-circle-outline"></ion-icon> Список абитуриентов
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_inspector.php">
                                <ion-icon name="information-circle-outline"></ion-icon> Список заявлений
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link text-white" href="new_exam_list.php">
                                <ion-icon name="information-circle-outline"></ion-icon> Доп. экз. результаты
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_boss_faculties.php?fac_id=1">
                                <ion-icon name="information-circle-outline"></ion-icon> Информационные Технологии
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_boss_faculties.php?fac_id=2">
                                <ion-icon name="information-circle-outline"></ion-icon> Электроника и Робототехника
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_boss_faculties.php?fac_id=3">
                                <ion-icon name="information-circle-outline"></ion-icon> Авиационная и Космическая Техника
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_boss_faculties.php?fac_id=4">
                                <ion-icon name="information-circle-outline"></ion-icon> Инженерия Материалов
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white logout" href="parts/logout.php">
                                <ion-icon name="information-circle-outline"></ion-icon> Выход
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Основное содержимое -->
            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4 vh-100">
                <div class="container mb-4">
                    <div class="row mt-5">
                        <div class="col"></div>
                        <div class="col-6"><h2>Заявления</h2></div>
                        <div class="col"></div>
                    </div>
                    <div class="row mb-4">
                        <div class="col"></div>
                        <div class="col-8 mt-4">
                            <div class="table-container mt-5">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Логин абитуриента</th>
                                            <th>ID заявления</th>
                                            <th>Имя факультета</th>
                                            <th>Суммарный балл</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        require("connect.php");
                                        $table = mysqli_query($connect, "SELECT enrollee.login, application.id, faculties.faculties_name, application.sum_mark
                                        FROM application
                                        JOIN faculties ON application.id_fac = faculties.id
                                        JOIN enrollee ON application.enrollee_id = enrollee.id
                                        ORDER BY application.sum_mark DESC");
                                        $num_rows = mysqli_num_rows($table);
                                        for ($i = 1; $i <= $num_rows; $i++) {
                                            $user = mysqli_fetch_assoc($table);
                                            echo "<tr>";
                                            echo "<td>{$user['login']}</td>";
                                            echo "<td>{$user['id']}</td>";
                                            echo "<td>{$user['faculties_name']}</td>";
                                            echo "<td>{$user['sum_mark']}</td>";
                                            echo "</tr>";
                                        }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col"></div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
