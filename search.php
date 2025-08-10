<?php
    require("connect.php");
    if (isset($_POST['keyword'])) {
        /*$keyword = mysqli_real_escape_string($connect, $_POST['keyword']);*/
        $keyword = $_POST['keyword'];
        

        if ($keyword != NULL) {
            $query = "SELECT application.id, faculties.faculties_name
            FROM application
            JOIN faculties ON application.id_fac = faculties.id
            WHERE application.id = $keyword
            ORDER BY application.id;";
            $result = mysqli_query($connect, $query);
            $num_rows = mysqli_num_rows($result);
            if ($num_rows > 0) {
                $output = "";
                $i = 1;
                while ($appl = mysqli_fetch_assoc($result)) {
                    $output .= "<tr>";
                    $output .= "<td>{$appl['id']}</td>";
                    $output .= "<td>{$appl['faculties_name']}</td>";
                    $output .= "<td>";
                    $output .= "<form method='post' action='app_check_inspector.php'>";
                    $output .= "<input type='hidden' name='id_app_inspector' value='{$appl['id']}'>";
                    $output .= "<input type='submit' value='Посмотреть'>";
                    $output .= "</form>";
                    $output .= "</td>";
                    $output .= "</tr>";
                    $i++;
                }
                echo $output;
            } else {
                echo "<tr><td colspan='3'>Ничего не найдено</td></tr>";
            }
        } else {
            $query = "SELECT application.id, faculties.faculties_name
            FROM application
            JOIN faculties ON application.id_fac = faculties.id
            ORDER BY application.id;";
            $result = mysqli_query($connect, $query);
            $num_rows = mysqli_num_rows($result);
            if ($num_rows > 0) {
                $output = "";
                $i = 1;
                while ($appl = mysqli_fetch_assoc($result)) {
                    $output .= "<tr>";
                    $output .= "<td>{$appl['id']}</td>";
                    $output .= "<td>{$appl['faculties_name']}</td>";
                    $output .= "<td>";
                    $output .= "<form method='post' action='app_check_inspector.php'>";
                    $output .= "<input type='hidden' name='id_app_inspector' value='{$appl['id']}'>";
                    $output .= "<input type='submit' value='Посмотреть'>";
                    $output .= "</form>";
                    $output .= "</td>";
                    $output .= "</tr>";
                    $i++;
                }
                echo $output;
            }
        }
    }

?>