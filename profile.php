<?php 
    session_start();
    require("connect.php");
    echo "Hello ".$_SESSION["user"]["name"]." ".$_SESSION["user"]["surname"]." ".$_SESSION["user"]["login"]." ".$_SESSION["user"]["id"];
?>