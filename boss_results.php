<?php
    session_start();
    require("connect.php");
    if (isset($_POST['idfac'])) {
        $faculty = $_POST['idfac'];
        $_SESSION["faculty_id"] = $faculty;

        //зачисляем всех и везде у кого льгота 1 есть
        $change_query_priv = " UPDATE application
        SET application.en_state = 'зачислен'
        WHERE application.privileges = 'Льгота-1' AND application.id_fac = $faculty AND application.state = 4;";
        $res_on_priv = mysqli_query($connect, $change_query_priv);

        //вычисляем итоговый средний балл на факультете
        $find_res_sum_mark_for_sucess = "SELECT MAX(sum_mark) AS max_value
        FROM application
        WHERE application.id_fac = $faculty AND application.privileges != 'Льгота-1';";
        $max_value = mysqli_query($connect, $find_res_sum_mark_for_sucess);
        $value = mysqli_fetch_assoc($max_value);
        $value1 = $value['max_value'] * 0.5;

        //зачисляем всех у кого балл больше 50% от максимального
        $change_query_mark1 = " UPDATE application
        SET  application.en_state = 'зачислен'
        WHERE application.sum_mark > $value1 AND application.id_fac = $faculty AND application.privileges != 'Льгота-1' AND application.state = 4;";
        $res_on_mark = mysqli_query($connect, $change_query_mark1);
        //зачисляем всех льготников-2 с баллами больше 40% и меньше 50% на 2 факультет
        if ($faculty == 2) {
            $value2 = $value['max_value'] * 0.4;
            $change_query_mark2 = " UPDATE application
            SET  application.en_state = 'зачислен'
            WHERE application.sum_mark > $value2 AND application.id_fac = $faculty AND application.privileges = 'Льгота-2' AND application.state = 4;";
            $res_on_mark = mysqli_query($connect, $change_query_mark2);
        }
        //зачисляем всех с баллами больше 40% и меньше 50% льготников-3 на 4 факультет
        if ($faculty == 4) {
            $value3 = $value['max_value'] * 0.4;
            $change_query_mark3 = " UPDATE application 
            SET  application.en_state = 'зачислен'
            WHERE application.sum_mark > $value3 AND application.id_fac = $faculty AND application.privileges = 'Льгота-3' AND application.state = 4;";
            $res_on_mark = mysqli_query($connect, $change_query_mark3);
        }
        //отказываем в зачислении всем, кто набрал мало баллов, но при этом не льготники-1 и всем, кто не довел заявление до конца проверки 
        $value4 = $value['max_value'] * 0.4;
        $change_query_mark4 = "UPDATE application 
        SET  application.state = '2'
        WHERE application.sum_mark <= $value4 AND application.id_fac = $faculty AND application.privileges != 'Льгота-1' OR application.state != 4 AND application.id_fac = $faculty";
        $res_on_mark_bad = mysqli_query($connect, $change_query_mark4);

        $change_query_state = " UPDATE application 
        SET  application.en_state = 'не зачислен'
        WHERE application.id_fac = $faculty AND application.state = 2";
        $res_on_mark_bad_state = mysqli_query($connect, $change_query_state);

        $table = mysqli_query($connect, "SELECT enrollee.login, application.id, application.privileges, application.achievements, application.sum_mark, application.state, application.en_state
        FROM application
        JOIN enrollee ON application.enrollee_id = enrollee.id
        WHERE application.id_fac = $faculty
        ORDER BY application.sum_mark DESC");
        if (isset($res_on_priv) && isset($max_value) && isset($res_on_mark) && isset($table) ) {
            $output = "";
            $num_rows = mysqli_num_rows($table);
            for ($i = 1; $i <= $num_rows; $i++) {
                $user = mysqli_fetch_assoc($table);
                $output .= "<tr>";
                $output .= "<td>{$user['login']}</td>";
                $output .= "<td>{$user['id']}</td>";
                $output .= "<td>{$user['privileges']}</td>";
                $output .= "<td>{$user['achievements']}</td>";
                $output .= "<td>{$user['sum_mark']}</td>";
                $output .= "<td>{$user['state']}</td>";
                $output .= "<td>{$user['en_state']}</td>";
                $output .= "</tr>";  
            }
            echo $output;
        }
    } else {
        echo "<tr><td colspan='3'>Ничего не найдено</td></tr>";
    }
?>
