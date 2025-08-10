<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/main_page.css" rel="stylesheet">
    <script src="https://unpkg.com/ionicons@6.0.1/dist/ionicons/ionicons.js"></script>
    
</head>
<body>
     <!-- Навигационная панель -->
    <?php 
        include "parts/menu.php";
    ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col">
                <h1>О нас</h1>
                <p>Технический институт - это ведущее учебное заведение, специализирующееся в области технического образования и науки. Наш институт обеспечивает высококачественное обучение, инновационные исследования и развитие студентов в различных технических областях.</p>
                <p>Мы гордимся нашим опытным преподавательским составом, современной инфраструктурой и широким спектром программ обучения. Наша миссия - готовить квалифицированных специалистов, готовых к решению сложных технических задач и привнесению инноваций в современное общество.</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col">
                <h2>Наши ценности</h2>
                <ul>
                    <li>Обеспечение высокого стандарта образования</li>
                    <li>Содействие в развитии студентов как профессионалов и личностей</li>
                    <li>Поддержка научных исследований и инноваций</li>
                    <li>Создание открытой и инклюзивной образовательной среды</li>
                </ul>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col">
                <h2>Наши программы</h2>
                <p>Технический институт предлагает широкий спектр программ в различных областях, включая информационные технологии, электронику, механику, авиацию и многие другие. Наши программы разработаны с учетом современных требований рынка труда и технологических тенденций.</p>
            </div>
        </div>
    </div>

    <div class="container mb-4 test">
        <h2>Тест</h2>
        <div class="container">
            <form class="my-form">
                <label class="my-label" for="question">Выберите правильный ответ:</label>
                <input class="my-input" type="radio" id="option1" name="question" value="option1">
                <label class="my-label" for="option1">Люблю математику/информатику</label>

                <input class="my-input" type="radio" id="option2" name="question" value="option2">
                <label class="my-label" for="option2">Люблю биологию</label>

                <input class="my-input"  type="radio" id="option3" name="question" value="option3">
                <label class="my-label" for="option3">Люблю обществознание/истоию</label>

                <button class="my-button" type="button" onclick="checkAnswers()">Отправить ответ</button>
            </form>
            <div id="result"></div>
        </div>
        <!-- тут используем js -->
        <script>
            function checkAnswers() {
                var options = document.getElementsByName("question");
                var selectedOption = "";
                for (var i = 0; i < options.length; i++) {
                    if (options[i].checked) {
                        selectedOption = options[i].value;
                        break;
                    }
                }
            
                var correctAnswer = "option1";
                var resultMessage = "";
                if (selectedOption === correctAnswer) {
                    resultMessage = "Наш институт вам подходит :D";
                } else {
                    resultMessage = "Наш институт вам не подходит :(";
                }
                document.getElementById("result").innerHTML = resultMessage;
            }
        </script>
    </div>

    <!-- Подключение Bootstrap JS и Popper.js (необходимо для работы некоторых компонентов Bootstrap) -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
