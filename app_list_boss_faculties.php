<?php 
    include "parts/start_session.php";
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
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <?php 
        include "parts/my_timer.php";
    ?>
    <script>
    //    $(document).ready(function(){
    //      $("#resultsBtn").click(function(){
    //        var idfac = new URLSearchParams(window.location.search).get('fac_id');
    //          $.ajax({
    //              url: "boss_results.php",
    //              type: "POST",
    //              data: { idfac: idfac },
    //              success: function(response) {
    //                  $("#tableBoss").html(response);
    //              }
    //          });
    //      });
    //    });
        document.addEventListener('DOMContentLoaded', function() {
            var resultsBtn = document.getElementById('resultsBtn');
            resultsBtn.addEventListener('click', function() {
                var idfac = new URLSearchParams(window.location.search).get('fac_id');
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'boss_results.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            document.getElementById('tableBoss').innerHTML = xhr.responseText;
                        } else {
                            console.error('Произошла ошибка: ' + xhr.status);
                        }
                    }
                };
                xhr.send('idfac=' + idfac);
            });
        });
    </script>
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
                            <a class="nav-link text-white" href="enrollee_profile.php">
                                <ion-icon name="home-outline"></ion-icon>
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
            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
                <div class="container mb-4">
                    <div class="row mt-5">
                        <div class="col"></div>
                        <div class="col-6">
                            <h2>
                                <?php
                                    require("connect.php");
                                    if (isset($_GET['fac_id'])) {
                                        $faculty = $_GET["fac_id"];
                                        switch ($faculty) {
                                            case 1: echo "Информационные Технологии"; break;
                                            case 2: echo "Электроника и Робототехника"; break;
                                            case 3: echo "Авиационная и Космическая Техника"; break;
                                            case 4: echo "Инженерия Материалов"; break;
                                        }
                                    }
                                ?>
                            </h2>
                        </div>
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
                                            <th>ID-заявления</th>
                                            <th>Льготы</th>
                                            <th>Достижения</th>
                                            <th>Суммарный балл</th>
                                            <th>Статус заявления</th>
                                            <th>Статус абитуриента</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBoss">
                                        <?php
                                            if (isset($_GET['fac_id'])) {
                                                $faculty = $_GET["fac_id"];
                                                $_SESSION["faculty_id"] = $faculty;
                                                $table = mysqli_query($connect, "SELECT enrollee.login, application.id, application.privileges, application.achievements, application.sum_mark, application.state, application.en_state
                                                FROM application
                                                JOIN enrollee ON application.enrollee_id = enrollee.id
                                                WHERE application.id_fac = $faculty
                                                ORDER BY application.sum_mark DESC");
                                                $num_rows = mysqli_num_rows($table);
                                                for ($i = 1; $i <= $num_rows; $i++) {
                                                    $user = mysqli_fetch_assoc($table);
                                                    echo "<tr>";
                                                    echo "<td>{$user['login']}</td>";
                                                    echo "<td>{$user['id']}</td>";
                                                    echo "<td>{$user['privileges']}</td>";
                                                    echo "<td>{$user['achievements']}</td>";
                                                    echo "<td>{$user['sum_mark']}</td>";
                                                    echo "<td>{$user['state']}</td>";
                                                    echo "<td>{$user['en_state']}</td>";
                                                    echo "</tr>";  
                                            }
                                            } else {
                                                echo "Ошибка: Не передан параметр id_app.";
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-primary" id="resultsBtn">Подвести итог</button>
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
