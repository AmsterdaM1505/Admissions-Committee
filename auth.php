<?php
    session_start();
    require("connect.php");
    $login = $_POST["login"];
    $password = $_POST["password"];
    if (!isset($login) || !isset($password) || strlen($login) == 0 || strlen($password) == 0) {
        $_SESSION['failed_auth']= "Данные не введены";
        header("location: index.php");
        exit();
    }
    $check_user1=mysqli_query($connect,"SELECT * FROM `enrollee` WHERE `login` = '$login' AND `password` = '$password'");
    $check_user2=mysqli_query($connect,"SELECT * FROM `inspector` WHERE `login` = '$login' AND `password` = '$password'");
    if(mysqli_num_rows($check_user1) > 0){
        $user_id = mysqli_fetch_assoc($check_user1);
        //var_dump($user_id);
        $_SESSION['user']= [
            'second_name'=>$user_id['second_name'],
            'name'=> $user_id['name'],
            'surname'=> $user_id['surname'],
            'login'=> $user_id['login'],
            'id'=> $user_id['id'],
            'role'=> $user_id['role']
        ];
        setcookie ("role", $user_id['role'], time () + 60, '/ssp');
        setcookie ("second_name", $user_id['second_name'], time () + 60, '/ssp');
        setcookie ("name", $user_id['name'], time () + 60, '/ssp');
        setcookie ("surname", $user_id['surname'], time () + 60, '/ssp');
        setcookie ("id", $user_id['id'], time () + 60, '/ssp');
        setcookie ("log", $user_id['login'], time () + 60, '/ssp');
        setcookie ("password", $user_id['password'], time () + 60, '/ssp');
        header('location: enrollee_profile.php');
    } elseif (mysqli_num_rows($check_user2) > 0) {
        $user_id = mysqli_fetch_assoc($check_user2);
        //var_dump($user_id);
        $_SESSION['user']= [
            'second_name'=>$user_id['second_name'],
            'name'=> $user_id['name'],
            'surname'=> $user_id['surname'],
            'login'=> $user_id['login'],
            'id'=> $user_id['id'],
            'role'=> $user_id['role']
        ];
        setcookie ("role", $user_id['role'], time () + 60 * 60 * 24, '/ssp');
        setcookie ("second_name", $user_id['second_name'], time () + 60 * 60 * 24, '/ssp');
        setcookie ("name", $user_id['name'], time () + 60 * 60 * 24, '/ssp');
        setcookie ("surname", $user_id['surname'], time () + 60 * 60 * 24, '/ssp');
        setcookie ("id", $user_id['id'], time () + 60 * 60 * 24, '/ssp');
        setcookie ("log", $user_id['login'], time () + 60 * 60 * 24, '/ssp');
        setcookie ("password", $user_id['password'], time () + 60 * 60 * 24, '/ssp');
        if ($user_id['role'] == 'boss') {
            header('location: app_list_boss.php');
        } else {
            header('location: app_list_inspector.php');
        }
    } else {
        $_SESSION['failed_auth']= "Данный пользователь не найден";
        header("location: index.php");
    }   
?>