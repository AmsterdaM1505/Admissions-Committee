<?php
session_start();
    require("connect.php");
    $enrollee_id = $_SESSION["user"]["id"];
    $check_num_of_applications_query1 = "SELECT * FROM application WHERE application.enrollee_id = $enrollee_id";
    $check_num_of_applications1 = mysqli_query($connect, $check_num_of_applications_query1);
    $num_rows = mysqli_num_rows($check_num_of_applications1);
    if ($num_rows >= 4) {
        setcookie("error_num_appl", '2', time() + 10 * 10);
        header("location: enrollee_profile.php");
        exit();
    }
    $id_fac = $_POST["id_fac"];
    $check_num_of_applications_query2 = "SELECT * FROM application WHERE application.id_fac = $id_fac AND application.enrollee_id = $enrollee_id";
    $check_num_of_applications2 = mysqli_query($connect, $check_num_of_applications_query2);
    $num_rows = mysqli_num_rows($check_num_of_applications2);
    if ($num_rows != 0) {
        setcookie("error_num_fac", '3', time() + 10 * 10);
        header("location: enrollee_profile.php");
        exit();
    }
    $certificate_number = $_POST["certificate_number"];
    $privileges = $_POST["privileges"];
    $olymp = $_POST["olymp"];
    $subject1 = $_POST["subject1"];
    $subject1b = $_POST["subject1b"];
    $subject2 = $_POST["subject2"];
    $subject2b = $_POST["subject2b"];
    $subject3 = $_POST["subject3"];
    $subject3b = $_POST["subject3b"];
    unset($_SESSION["application_message"]);
    
    if (
        strlen($certificate_number)>0  && 
        strlen($privileges)>0 && 
        strlen($olymp)>0 && 
        strlen($subject1)>0 && 
        strlen($subject1b)>0 && 
        strlen($subject2)>0 && 
        strlen($subject2b)>0  && 
        strlen($subject3)>0 && 
        strlen($subject3b)>0 && 
        strlen($id_fac)>0) 
        {
        $query="INSERT INTO 
        `application` (`id`, `certificate_number`, `privileges`, `achievements`, `enrollee_id`, `subject1`, `subject1_mark`, `subject2`, `subject2_mark`, `subject3`, `subject3_mark`, `sum_mark`, `id_fac`, `state`, `en_state`) 
        VALUES (NULL, '$certificate_number', '$privileges', '$olymp', '$enrollee_id', '$subject1', '$subject1b', '$subject2', '$subject2b', '$subject3', '$subject3b', '', '$id_fac', '0', 'в обработке')";
        $res =mysqli_query($connect, $query);
        if(isset($res)){
            $_SESSION["application_message"]= "sucess";
            header("location: enrollee_profile.php");
            
        } else {
            $_SESSION["application_message"]= "failed";
        }
        $_SESSION[""]= "";
    } else {
        $_SESSION["application_message"] = "fill in the gaps";
        header("location: enrollee_profile.php");
    }
?>