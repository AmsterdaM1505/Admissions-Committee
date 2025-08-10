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
                                    echo "<p>".$_SESSION["user"]["surname"]."</p><p>".$_SESSION["user"]["name"]."</p><p>".$_SESSION["user"]["second_name"]."</p><p>".$_SESSION["user"]["login"]."</p>";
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
                            
                            <form class="my-form" action="application_updating.php" method="post">
                                <?php

                                    if (isset($_POST['id_app'])) {
                                        $application = $_POST["id_app"];
                                        $_SESSION["application_id"] = $application;
                                        $query = "SELECT * FROM `application` WHERE `id` = $application";
                                        $result = mysqli_query($connect, $query);
                                        $userData = mysqli_fetch_assoc($result);
                                        $_SESSION['select']= [
                                            'privileges'=> $userData['privileges'],
                                            'olymp'=> $userData['achievements'],
                                        ];
                                    } else if (isset($_SESSION["application_id"])) {
                                        $application = $_SESSION["application_id"];
                                        $query = "SELECT * FROM `application` WHERE `id` = $application";
                                        $result = mysqli_query($connect, $query);
                                        $userData = mysqli_fetch_assoc($result);
                                        $_SESSION['select']= [
                                            'privileges'=> $userData['privileges'],
                                            'olymp'=> $userData['achievements'],
                                        ];
                                    } else {
                                        echo "Ошибка: Не передан параметр id_app.";
                                    }
                                    
                                ?>
                                <div class="form-group">
                                    <label for="certificate_number">Номер сертификата:</label>
                                    <input type="text" name="certificate_number" class="form-control" id="certificate_number" value="<?php echo $userData['certificate_number']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Льгота:</label>
                                    <select name="privileges" value="<?php echo $userData['privileges']; ?>" class="form-control" id="privileges" required>
                                        <option value="<?php echo $userData['privileges']; ?>" disabled selected hidden><?php echo $userData['privileges']; ?></option>
                                        <option value="Льгота-1">Льгота-1</option>
                                        <option value="Льгота-2">Льгота-2</option>
                                        <option value="Льгота-3">Льгота-3</option>
                                        <option value="Нет">Нет</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Допустимое достижение:</label>
                                    <select name="olymp" value="<?php echo $userData['achievements']; ?>" class="form-control" id="olymp" required>
                                        <option value="<?php echo $userData['achievements']; ?>" disabled selected hidden><?php echo $userData['achievements']; ?></option>
                                        <option value="ВОШ">Всерос</option>
                                        <option value="Шаг в будущее">Шаг в будущее</option>
                                        <option value="Русский медвежонок">Русский медвежонок</option>
                                        <option value="mosh">МОШ</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="subject1">Первый пердмет:</label>
                                    <input type="text" name="subject1" class="form-control" id="subject1" value="<?php echo $userData['subject1']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject1b">Баллы за первый пердмет:</label>
                                    <input type="number" name="subject1b" class="form-control" id="subject1b" min="0" max="100" step="1" value="<?php echo $userData['subject1_mark']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject2">Второй пердмет:</label>
                                    <input type="text" name="subject2" class="form-control" id="subject2" value="<?php echo $userData['subject2']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject2b">Баллы за второй пердмет:</label>
                                    <input type="number" name="subject2b" class="form-control" id="subject2b" min="0" max="100" step="1" value="<?php echo $userData['subject2_mark']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject3">Третий предмет:</label>
                                    <input type="text" name="subject3" class="form-control" id="subject3" value="<?php echo $userData['subject3']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject3b">Баллы за третий пердмет:</label>
                                    <input type="number" name="subject3b" class="form-control" id="subject3b" min="0" max="100" step="1" value="<?php echo $userData['subject3_mark']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="sumb">Суммарный балл:</label>
                                    <input type="number" name="sumb" class="form-control" id="sumb" min="0" max="300" step="1" value="<?php echo $userData['sum_mark']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="id_fac">Номер факультета:</label>
                                    <input type="number" name="id_fac" class="form-control" id="id_fac" min="1" max="4" step="1" value="<?php echo $userData['id_fac']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="enrollee_id">ID абитуриента:</label>
                                    <input type="text" name="enrollee_id" class="form-control" id="enrollee_id" value="<?php echo $userData['enrollee_id']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="state">Статус заявления:</label>
                                    <input type="text" name="state" class="form-control" id="state" value="<?php echo $userData['state']; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="en_state">Статус заявления:</label>
                                    <input type="text" name="en_state" class="form-control" id="en_state" value="<?php echo $userData['en_state']; ?>" readonly>
                                </div>
                                <button type="submit" class="btn btn-primary" name="change">Изменить</button>
                                <button type="submit" class="btn btn-primary" name="destroy_app">Удалить</button>
                            </form>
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
