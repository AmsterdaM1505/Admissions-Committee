<?php
    session_start();
    require("connect.php");
    function update_report($connect){
        $query = "UPDATE `report` SET `inspector_id` = {$_SESSION['user']['id']} WHERE `application_id` = {$_SESSION['application_id']}";
        mysqli_query($connect, $query);
    }
    function update_orig_application($connect, $updatind_application_id){
        $changing_query3 = "SELECT * FROM `application_changing` WHERE `id` = $updatind_application_id";
        $changing_res3 = mysqli_query($connect, $changing_query3);
        $userData = mysqli_fetch_assoc($changing_res3);
        $changing_query4="UPDATE `application` 
        SET 
            `certificate_number` = '{$userData['certificate_number']}',
            `privileges` = '{$userData['privileges']}',
            `achievements` = '{$userData['achivements']}',
            `subject1` = '{$userData['subject1']}',
            `subject1_mark` = {$userData['subject1_mark']},
            `subject2` = '{$userData['subject2']}',
            `subject2_mark` = {$userData['subject2_mark']},
            `subject3` = '{$userData['subject3']}',
            `subject3_mark` = {$userData['subject3_mark']},
            `sum_mark` = {$userData['sum_mark']},
            `id_fac` = {$userData['id_fac']},
            `state` = {$userData['state']},
            `en_state` = '{$userData['en_state']}'
        WHERE 
            `id` = $updatind_application_id";

        $res = mysqli_query($connect, $changing_query4);
        var_dump($res);
    }
    $check_lock_f = "show open tables where In_Use > 0";
    $res_check = mysqli_query($connect, $check_lock_f);
    $fa = mysqli_fetch_assoc($res_check);
    if ($fa != NULL) {
        setcookie("error_lock", '1', time() + 10 * 10);
        header("location: app_check_inspector.php");
        exit();
    }
    if (isset($_SESSION["application_id"])) {
        $updatind_application_id = $_SESSION["application_id"];

        $lock_query = "LOCK TABLES `application` WRITE, `application_changing` WRITE";
        $check_loc = mysqli_query($connect, $lock_query);

        $changing_query1 = "SELECT * FROM `application` WHERE `id` = $updatind_application_id";
        $query2 = "SELECT * FROM `application` WHERE `id` = $updatind_application_id";
        $res2 = mysqli_query($connect, $query2);
        $data_res2 = mysqli_fetch_assoc($res2);
        $enrollee_id = $data_res2["enrollee_id"];
        $query3 = "SELECT * FROM `new_results_exam` WHERE `enrollee_id` = '$enrollee_id'";
        $res3 = mysqli_query($connect, $query3);


        $changing_res1 = mysqli_query($connect, $changing_query1);
        $userData = mysqli_fetch_assoc($changing_res1);
        $changing_query2 = "INSERT INTO
        `application_changing`(`id`, `certificate_number`, `privileges`, `achivements`, `enrollee_id`, `subject1`, `subject1_mark`, `subject2`, `subject2_mark`, `subject3`, `subject3_mark`, `sum_mark`, `id_fac`, `state`)
        VALUES
        ('{$userData['id']}','{$userData['certificate_number']}','{$userData['privileges']}','{$userData['achievements']}','{$userData['enrollee_id']}','{$userData['subject1']}','{$userData['subject1_mark']}','{$userData['subject2']}','{$userData['subject2_mark']}','{$userData['subject3']}','{$userData['subject3_mark']}','{$userData['sum_mark']}','{$userData['id_fac']}','{$userData['state']}')";
        $changing_res2 = mysqli_query($connect, $changing_query2);

        $help_quary = "SELECT * FROM `application` WHERE `id` = $updatind_application_id";
        $help_res_for_enstate = mysqli_query($connect, $help_quary);
        $userHelp = mysqli_fetch_assoc($help_res_for_enstate);

        //$lock_query = "LOCK TABLES `application_changing` WRITE";
        //$check_loc = mysqli_query($connect, $lock_query);
        if ($check_loc) {
            
            $certificate_number = $_POST["certificate_number"];
            $privileges = $_POST["privileges"];
            $olymp = $_POST["olymp"];
            $subject1 = $_POST["subject1"];
            $subject1b = $_POST["subject1b"];
            $subject2 = $_POST["subject2"];
            $subject2b = $_POST["subject2b"];
            $subject3 = $_POST["subject3"];
            $subject3b = $_POST["subject3b"];
            $sumb = $_POST["sumb"];
            $id_fac = $_POST["id_fac"];
            $state = $_POST["state"];
            $updatind_application_id = $_SESSION["application_id"];
            unset($_SESSION["application_upd_message"]);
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
                strlen($id_fac)>0 &&
                $state != 4)
                {
                    if ($state == 2) {
                        $query="UPDATE `application_changing` 
                        SET 
                            `certificate_number` = '$certificate_number',
                            `privileges` = '$privileges',
                            `achivements` = '$olymp',
                            `subject1` = '$subject1',
                            `subject1_mark` = $subject1b,
                            `subject2` = '$subject2',
                            `subject2_mark` = $subject2b,
                            `subject3` = '$subject3',
                            `subject3_mark` = $subject3b,
                            `sum_mark` = $sumb,
                            `id_fac` = $id_fac,
                            `state` = $state,
                            `en_state` = 'не зачислен'
                        WHERE
                            `id` = $updatind_application_id";
                    } else {
                        $query="UPDATE `application_changing` 
                        SET 
                            `certificate_number` = '$certificate_number',
                            `privileges` = '$privileges',
                            `achivements` = '$olymp',
                            `subject1` = '$subject1',
                            `subject1_mark` = $subject1b,
                            `subject2` = '$subject2',
                            `subject2_mark` = $subject2b,
                            `subject3` = '$subject3',
                            `subject3_mark` = $subject3b,
                            `sum_mark` = $sumb,
                            `id_fac` = $id_fac,
                            `state` = $state,
                            `en_state` = '{$userHelp['en_state']}'
                        WHERE
                            `id` = $updatind_application_id";
                    }
                $res = mysqli_query($connect, $query);
                if(isset($res) && (mysqli_affected_rows($connect) > 0)){
                    $_SESSION["application_message"]= "sucess";
                    $unlock_query = "UNLOCK TABLES";
                    sleep(10);
                    //$check_unloc = mysqli_query($connect, $unlock_query);
                    update_orig_application($connect, $updatind_application_id);
                    $del_string_query = "DELETE FROM `application_changing` WHERE `id` = $updatind_application_id";
                    mysqli_query($connect, $del_string_query);
                    update_report($connect);
                    header("location: app_check_inspector.php");
                } else {
                    $_SESSION["application_upd_message"]= "failed";
                }
            } else if (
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
                strlen($id_fac)>0 &&
                $state == 4) 
                {
                    $updatind_application_id = $_SESSION["application_id"];
                    if (isset($res2) && (mysqli_num_rows($res2) > 0)) {
                        if (isset($res3) && (mysqli_num_rows($res3) > 0)) {
                            $data_res3 = mysqli_fetch_assoc($res3);
                            $certificate_number = $_POST["certificate_number"];
                            $privileges = $_POST["privileges"];
                            $olymp = $_POST["olymp"];
                            $subject1 = $data_res3["subject1"];
                            $subject1b = max($data_res2["subject1_mark"], $data_res3["subject1_mark"]);
                            $subject2 = $data_res3["subject2"];
                            $subject2b = max($data_res2["subject2_mark"], $data_res3["subject2_mark"]);
                            $subject3 = $data_res3["subject3"];
                            $subject3b = max($data_res2["subject3_mark"], $data_res3["subject3_mark"]);
                            $sumb = $subject1b + $subject2b + $subject3b;
                            $id_fac = $_POST["id_fac"];
                            $state = $_POST["state"];
                            $updatind_application_id = $_SESSION["application_id"];
                            $query="UPDATE `application_changing` 
                            SET 
                                `certificate_number` = '$certificate_number',
                                `privileges` = '$privileges',
                                `achivements` = '$olymp',
                                `subject1` = '$subject1',
                                `subject1_mark` = $subject1b,
                                `subject2` = '$subject2',
                                `subject2_mark` = $subject2b,
                                `subject3` = '$subject3',
                                `subject3_mark` = $subject3b,
                                `sum_mark` = $sumb,
                                `id_fac` = $id_fac,
                                `state` = $state,
                                `en_state` = 'в обработке'
                            WHERE 
                                `id` = '$updatind_application_id'";
                            $res = mysqli_query($connect, $query);
                            if(isset($res) && (mysqli_affected_rows($connect) > 0)){
                                $_SESSION["application_message"]= "sucess";
                                sleep(10);
                                $unlock_query = "UNLOCK TABLES";
                                $check_unloc = mysqli_query($connect, $unlock_query);
                                
                                update_report($connect);
                                update_orig_application($connect, $updatind_application_id);
                                $del_string_query = "DELETE FROM `application_changing` WHERE `id` = $updatind_application_id";
                                mysqli_query($connect, $del_string_query);
                                $fix_amount_of_strings_in_report = "DELETE FROM report
                                WHERE application_id = $updatind_application_id
                                  AND inspector_id = {$_SESSION['user']['id']}
                                  AND id NOT IN (
                                    SELECT id
                                    FROM (
                                      SELECT MIN(id) AS id
                                      FROM report
                                      WHERE application_id = $updatind_application_id AND inspector_id = {$_SESSION['user']['id']}
                                      GROUP BY inspector_id
                                    ) AS temp
                                  )";
                                mysqli_query($connect, $fix_amount_of_strings_in_report);
                                header("location: app_check_inspector.php");
                            } else {
                                $_SESSION["application_upd_message"]= "failed";
                            }
                        }
                    }
                } else {
                    $_SESSION["application_upd_message"] = "fill in the gaps";
                    header("location: app_check_inspector.php");
                }
        }
    } else {
        $_SESSION["application_upd_message"]= "failed";
        header("location: app_check_inspector.php");
    }
?>