<?php 
    include "parts/start_session.php";
    $error_lock = NULL;
    if(isset($_COOKIE["error_lock"])) {
        setcookie("error_lock", '', time() - 10);
        $error_lock = true;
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
                            <a class="nav-link text-white" href="app_list_inspector.php">
                                <ion-icon name="home-outline"></ion-icon>
                                <?php 
                                    require("connect.php");
                                    echo "<p>".$_SESSION["user"]["surname"]."</p><p>".$_SESSION["user"]["name"]."</p><p>".$_SESSION["user"]["second_name"]."</p><p>".$_SESSION["user"]["login"]."</p>";
                                ?>
                            </a>
                        </li>
                        <?php 
                            if ($_SESSION['user']['role'] == 'boss') {
                        ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="app_list_boss.php">
                                <ion-icon name="information-circle-outline"></ion-icon> Список абитуриентов
                            </a>
                        </li>
                        <?php        
                            }
                        ?>   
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
                        <?php 
                            if ($_SESSION['user']['role'] == 'enrollee' || $_SESSION['user']['role'] == 'inspector') {
                        ?>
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
                        <?php        
                            }
                        ?>
                        <?php 
                            if ($_SESSION['user']['role'] == 'boss') {
                        ?>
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
                        <?php        
                            }
                        ?>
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
                            
                            <form class="my-form" action="app_updatind_by_inspector.php" method="post">
                                <?php
                                    if (isset($_POST['id_app_inspector'])) {
                                        $application = $_POST["id_app_inspector"];
                                        $_SESSION["application_id"] = $application;
                                        $query = "SELECT * FROM `application` WHERE `id` = $application";
                                        $result = mysqli_query($connect, $query);
                                        if ($result) {
                                            $userData = mysqli_fetch_assoc($result);
                                        } else {
                                            echo "<script> alert('Ошибка! Данное заявление отсутствует или было удалено!')</script>";
                                        }
                                    } else if (isset($_SESSION["application_id"])) {
                                        $application = $_SESSION["application_id"];
                                        $query = "SELECT * FROM `application` WHERE `id` = $application";
                                        $result = mysqli_query($connect, $query);
                                        if ($result) {
                                            $userData = mysqli_fetch_assoc($result);
                                        } else {
                                            echo "<script> alert('Ошибка! Данное заявление отсутствует или было удалено!')</script>";
                                        }
                                    } else {
                                        echo "Ошибка: Не передан параметр id_app_inspector.";
                                    }
                                ?>
                                <div class="form-group">
                                    <label for="certificate_number">Номер сертификата:</label>
                                    <input type="text" name="certificate_number" class="form-control" id="certificate_number" value="<?php echo $userData['certificate_number']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Льгота:</label>
                                    <input type="text" name="privileges" class="form-control" id="privileges" value="<?php echo $userData['privileges']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Допустимое достижение:</label>
                                    <input type="text" name="olymp" class="form-control" id="achievements" value="<?php echo $userData['achievements']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Первый пердмет:</label>
                                    <input type="text" name="subject1" class="form-control" id="subject1" value="<?php echo $userData['subject1']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject1b">Баллы за первый пердмет:</label>
                                    <input type="text" name="subject1b" class="form-control" id="subject1b" value="<?php echo $userData['subject1_mark']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject2">Второй пердмет:</label>
                                    <input type="text" name="subject2" class="form-control" id="subject2" value="<?php echo $userData['subject2']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject2b">Баллы за второй пердмет:</label>
                                    <input type="text" name="subject2b" class="form-control" id="subject2b" value="<?php echo $userData['subject2_mark']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject3">Третий пердмет:</label>
                                    <input type="text" name="subject3" class="form-control" id="subject3" value="<?php echo $userData['subject3']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="subject3b">Баллы за третий пердмет:</label>
                                    <input type="text" name="subject3b" class="form-control" id="subject3b" value="<?php echo $userData['subject3_mark']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="sumb">Суммарный балл:</label>
                                    <input type="text" name="sumb" class="form-control" id="sumb" value="<?php echo $userData['sum_mark']; ?>" readonly>
                                </div>
    
                                <div class="form-group">
                                    <label for="id_fac">Номер факультета:</label>
                                    <input type="text" name="id_fac" class="form-control" id="id_fac" value="<?php echo $userData['id_fac']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="enrollee_id">ID абитуриента:</label>
                                    <input type="text" name="enrollee_id" class="form-control" id="enrollee_id" value="<?php echo $userData['enrollee_id']; ?>" readonly>
                                </div>
                                <?php if ($userData['state'] != 2) { ?>
                                <div class="form-group">
                                    <label for="state">Статус заявления:</label>
                                    <input type="text" name="state" class="form-control" id="state" value="<?php echo $userData['state']; ?>"required>
                                </div>
                                <?php } else {?>
                                <?php  ?>
                                <div class="form-group">
                                    <label for="state">Статус заявления:</label>
                                    <input type="text" name="state" class="form-control" id="state" value="<?php echo $userData['state']; ?>"readonly>
                                </div>
                                <?php }?> 
                                <div class="form-group">
                                    <label for="en_state">Статус заявления:</label>
                                    <input type="text" name="en_state" class="form-control" id="state"  min="0" max="5" step="1" value="<?php echo $userData['en_state']; ?>"readonly>
                                </div>
                                <button type="submit" class="btn btn-primary">Изменить</button>
                                <p>
                                <?php 
                                    if(isset($_SESSION["application_upd_message"])) {
                                        setcookie("application_upd_message", $_SESSION["application_upd_message"], time() + 5);
                                        echo $_COOKIE["application_upd_message"];
                                    }
                                    unset($_SESSION["application_upd_message"])
                                ?> 
                                    
                                </p>
                            </form>
                                <?php 
                                    if($error_lock) {
                                        echo "<script> alert('Ошибка! Данную запись редактируют в данный момент!')</script>";
                                    }
                                ?> 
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
