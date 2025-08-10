<?php
    session_start();
    require("connect.php");
    if (isset($_POST["change"])) {
        if (isset($_SESSION["application_id"])) {
            $certificate_number = $_POST["certificate_number"];
            $privileges = $_SESSION['select']['privileges'];
            $olymp = $_SESSION['select']['olymp'];
            $subject1 = $_POST["subject1"];
            $subject1b = $_POST["subject1b"];
            $subject2 = $_POST["subject2"];
            $subject2b = $_POST["subject2b"];
            $subject3 = $_POST["subject3"];
            $subject3b = $_POST["subject3b"];
            $sumb = $_POST["sumb"];
            $id_fac = $_POST["id_fac"];
            $updatind_application_id = $_SESSION["application_id"];
            unset($_SESSION["application_upd_message"]);
            var_dump($_POST);
            var_dump($_SESSION);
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
                strlen($sumb)>0 && 
                strlen($id_fac)>0) 
                {
                $query="UPDATE `application` 
                SET 
                    `certificate_number` = '$certificate_number',
                    `privileges` = '$privileges',
                    `achievements` = '$olymp',
                    `subject1` = '$subject1',
                    `subject1_mark` = '$subject1b',
                    `subject2` = '$subject2',
                    `subject2_mark` = '$subject2b',
                    `subject3` = '$subject3',
                    `subject3_mark` = '$subject3b',
                    `sum_mark` = '$sumb',
                    `id_fac` = '$id_fac',
                    `state` = '0'
                WHERE 
                    `id` = '$updatind_application_id'";
                //var_dump($query);
                $res =mysqli_query($connect, $query);
                
                if(isset($res)){
                    $_SESSION["application_message"]= "sucess";
                    header("location: application_check.php");
                } else {
                    $_SESSION["application_upd_message"]= "failed";
                }
                $_SESSION[""]= "";
            } else {
                $_SESSION["application_upd_message"] = "fill in the gaps";
                header("location: application_check.php"); 
            }
        } else {
            $_SESSION["application_upd_message"]= "failed";
            header("location: application_check.php");
        }
    } elseif (isset($_POST["destroy_app"])) {
        if (isset($_SESSION["application_id"])) {
            $updatind_application_id = $_SESSION["application_id"];
            $query = "DELETE FROM application WHERE `application`.`id` = $updatind_application_id";
            $res=mysqli_query($connect, $query);
            if ($res) {
                $_SESSION["application_message"]= "sucess";
                header("location: applications_list.php");
            } else {
                $_SESSION["application_message"]= "failed";
                header("location: applications_list.php");
            }
        } else {
            $_SESSION["application_upd_message"]= "failed";
            header("location: applications_list.php");
        }
    }

?>