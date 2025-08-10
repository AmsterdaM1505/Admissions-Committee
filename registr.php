<?php
session_start();
    require("connect.php");
    $name = $_POST["name"];
    $second_name = $_POST["second_name"];
    $surname = $_POST["surname"];
    $login = $_POST["login"];
    $password = $_POST["password"];
    $passport = $_POST["passport"];
    $role = $_POST["role"];
    if (!isset($name) ||
    !isset($second_name) ||
    !isset($surname) ||
    !isset($login) ||
    !isset($password) ||
    !isset($passport) ||
    strlen($role) == 0 ||
    strlen($name) == 0 ||
    strlen($second_name) == 0 ||
    strlen($surname) == 0 ||
    strlen($login) == 0 ||
    strlen($password) == 0 ||
    strlen($passport) == 0 ||
    strlen($role) == 0) {
        $_SESSION['registr_message']= "Данные не введены";
        header("location: reg.php");
        exit();
    }
    if (strlen($passport) < 10) {
        $_SESSION['registr_message']= "Паспорт не тот";
        header("location: reg.php");
        exit();
    }
    $check_user1=mysqli_query($connect,"SELECT * FROM `enrollee` WHERE `login` = '$login'");
    $check_user2=mysqli_query($connect,"SELECT * FROM `inspector` WHERE `login` = '$login'");
    unset($_SESSION["registr_message"]);
    
    if(mysqli_num_rows($check_user1) > 0){
        $_SESSION["registr_message"]= "Пользователь с таким логином существует";
        header('location: reg.php');
    } elseif (mysqli_num_rows($check_user2) > 0) {
        $_SESSION["registr_message"]= "Пользователь с таким логином существует";
        header('location: reg.php');
    } elseif(strlen($name)>0  && strlen($second_name)>0 && strlen($surname)>0 && strlen($login)>0 && strlen($password)>0 && strlen($passport)>0 && strlen($role)>0 && $role == "enrollee"){
        $query="INSERT INTO `enrollee` (`id`, `name`, `second_name`, `surname`, `login`, `password`, `passport`, `role`) VALUES (NULL, '$name', '$second_name', '$surname', '$login', '$password', '$passport', '$role')";
        $res =mysqli_query($connect, $query);
        if(isset($res)){
            $_SESSION["registr_message"]= "sucess";
            header("location: index.php");
            
        } else {
            $_SESSION["registr_message"]= "failed";
        }
        $_SESSION[""]= "";
    } elseif (strlen($name)>0  && strlen($second_name)>0 && strlen($surname)>0 && strlen($login)>0 && strlen($password)>0 && strlen($passport)>0 && strlen($role)>0 && $role == "inspector") {
        $query="INSERT INTO `inspector` (`id`, `name`, `second_name`, `surname`, `login`, `password`, `passport`, `role`) VALUES (NULL, '$name', '$second_name', '$surname', '$login', '$password', '$passport', '$role')";
        $res =mysqli_query($connect, $query);
        if(isset($res)){
            $_SESSION["registr_message"]= "sucess";
            header("location: index.php");
            
        } else {
            $_SESSION["registr_message"]= "failed";
        }
        $_SESSION[""]= "";
    } elseif (strlen($name)>0  && strlen($second_name)>0 && strlen($surname)>0 && strlen($login)>0 && strlen($password)>0 && strlen($passport)>0 && strlen($role)>0 && $role == "boss") {
        $query="INSERT INTO `inspector` (`id`, `name`, `second_name`, `surname`, `login`, `password`, `passport`, `role`) VALUES (NULL, '$name', '$second_name', '$surname', '$login', '$password', '$passport', '$role')";
        $res = mysqli_query($connect, $query);
        if(isset($res)){
            $_SESSION["registr_message"]= "sucess";
            header("location: index.php");
            
        } else {
            $_SESSION["registr_message"]= "failed";
        }
        $_SESSION[""]= "";
    } else {
        $_SESSION["registr_message"] = "fill in the gaps";
        header("location: reg.php");
    }
?>