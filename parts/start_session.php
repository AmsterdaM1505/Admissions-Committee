<?php
    session_start();
    if (!isset($_SESSION['user']) &&
    !isset($_COOKIE['role']) &&
    !isset($_COOKIE['second_name']) &&
    !isset($_COOKIE['name']) &&
    !isset($_COOKIE['surname']) &&
    !isset($_COOKIE['id']) &&
    !isset($_COOKIE['log']) &&
    !isset($_COOKIE['password'])) {
        header('location: index.php');
    } else if (!isset($_SESSION['user']) &&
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
?>