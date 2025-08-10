<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connect=mysqli_connect("localhost","root","your_password","project");
    if(mysqli_connect_errno()){
        echo "error".mysqli_connect_error();
    }  
?>