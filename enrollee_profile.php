<?php 
    session_start();
    $error_num_appl = NULL;
    $error_num_fac = NULL;
    if (!isset($_COOKIE['log'])) {
        header('location: index.php');
    }
    if(isset($_COOKIE["error_num_appl"])) {
        setcookie("error_num_appl", '', time() - 10);
        $error_num_appl = true;
    }else if(isset($_COOKIE["error_num_fac"])) {
        setcookie("error_num_fac", '', time() - 10);
        $error_num_fac = true;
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
                            <a class="nav-link text-white" href="enrollee_profile.php">
                                <ion-icon name="home-outline"></ion-icon>
                                <?php 
                                    require("connect.php");
                                    echo "<p>".$_COOKIE["surname"]."</p><p>".$_COOKIE["name"]."</p><p>".$_COOKIE["second_name"]."</p><p>".$_COOKIE["log"]."</p>";
                                    //echo "<p>".$_SESSION["user"]["surname"]."</p><p>".$_SESSION["user"]["name"]."</p><p>".$_SESSION["user"]["second_name"]."</p><p>".$_SESSION["user"]["login"]."</p>";
                                ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="applications_list.php">
                                <ion-icon name="information-circle-outline"></ion-icon> Список заявлений
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="faculties_enrollee.php?fac_id=1">
                                <ion-icon name="information-circle-outline"></ion-icon> Информационные Технологии
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="faculties_enrollee.php?fac_id=2">
                                <ion-icon name="information-circle-outline"></ion-icon> Электроника и Робототехника
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="faculties_enrollee.php?fac_id=3">
                                <ion-icon name="information-circle-outline"></ion-icon> Авиационная и Космическая Техника
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="faculties_enrollee.php?fac_id=4">
                                <ion-icon name="information-circle-outline"></ion-icon> Инженерия Материалов
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="new_exam_list.php">
                                <ion-icon name="information-circle-outline"></ion-icon> Доп. экз. результаты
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
                    <div class="row mt-4">
                        <div class="col"></div>
                        <div class="col-6"><h2>Заявление</h2></div>
                        <div class="col"></div>
                    </div>
                    <div class="row mb-4">
                        <div class="col"></div>
                        <div class="col-6 mt-4">
                            
                            <form class="my-form" action="application_creating.php" method="post">
                                <div class="form-group">
                                    <label for="certificate_number">Введите номер сертификата:</label>
                                    <input type="text" name="certificate_number" class="form-control" id="certificate_number" placeholder="Введите номер аттестата" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Выберите льготу:</label>
                                    <select name="privileges" class="form-control" id="privileges" required>
                                        <option value="" disabled selected hidden>Выберите льготу</option>
                                        <option value="Льгота-1">Льгота-1</option>
                                        <option value="Льгота-2">Льгота-2</option>
                                        <option value="Льгота-3">Льгота-3</option>
                                        <option value="Нет">Нет</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Выберите допустимое достижение:</label>
                                    <select name="olymp" class="form-control" id="olymp" required>
                                        <option value="" disabled selected hidden>Выберите достижение</option>
                                        <option value="ВОШ">Всерос</option>
                                        <option value="Шаг_в_будущее">Шаг в будущее</option>
                                        <option value="Русский_медвежонок">Русский медвежонок</option>
                                        <option value="Нет">Нет</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Введите первый пердмет:</label>
                                    <input type="text" name="subject1" class="form-control" id="subject1" placeholder="Предмет 1" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject1b">Введите баллы за первый пердмет:</label>
                                    <input type="number" name="subject1b" class="form-control" id="subject1b" type="number" min="0" max="100" step="1" placeholder="Баллы 1" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject2">Введите второй пердмет:</label>
                                    <input type="text" name="subject2" class="form-control" id="subject2" placeholder="Предмет 2" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject2b">Введите баллы за второй пердмет:</label>
                                    <input type="number" name="subject2b" class="form-control" id="subject2b" min="0" max="100" step="1" placeholder="Баллы 2" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject3">Введите третий пердмет:</label>
                                    <input type="text" name="subject3" class="form-control" id="subject3" placeholder="Предмет 3" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject3b">Введите баллы за третий пердмет:</label>
                                    <input type="number" name="subject3b" class="form-control" id="subject3b" min="0" max="100" step="1" placeholder="Баллы 3" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="id_fac">Введите номер факультета:</label>
                                    <input type="number" name="id_fac" class="form-control" id="id_fac" min="1" max="4" step="1" placeholder="Номер факультета" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Отправить</button>
                            </form>
                        </div>
                        <?php 
                            if($error_num_appl) {
                                echo "<script> alert('Ошибка! Превышено допустимое количество заявлений!')</script>";
                            } else if($error_num_fac) {
                                echo "<script> alert('Ошибка! Превышено допустимое количество заявлений на данный факультет (1)!')</script>";
                            }
                        ?>
                        <div class="col"></div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
