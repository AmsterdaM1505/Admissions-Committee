<?php
    session_start();
    unset($_SESSION["application_id"]);
    unset($_SESSION['user']);
    setcookie("log", '', time() - 3600, '/ssp');
    setcookie("role", '', time() - 3600, '/ssp');
    setcookie("second_name", '', time() - 3600, '/ssp');
    setcookie("name", '', time() - 3600, '/ssp');
    setcookie("surname", '', time() - 3600, '/ssp');
    setcookie("id", '', time() - 3600, '/ssp');
    setcookie("password", '', time() - 3600, '/ssp');
    $_SESSION = array();
    $_COOKIE = array();
    session_unset();
    session_destroy();
    header("location: ../index.php");
?>