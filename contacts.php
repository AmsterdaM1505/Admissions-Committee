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
                <h1>Контакты</h1>
                <p>Свяжитесь с нами, чтобы получить дополнительную информацию о наших программах, событиях или задать любые вопросы, которые у вас могут возникнуть.</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <h2>Адрес</h2>
                <p>Технический институт<br>
                   ул. Примерная, 123<br>
                   Город, Страна</p>
            </div>
            <div class="col-md-6">
                <h2>Контактная информация</h2>
                <p>Email: info@example.com<br>
                   Телефон: +7 (123) 456-7890</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col">
                <h2>Форма обратной связи</h2>
                <form>
                    <div class="form-group">
                        <label for="fullName">ФИО</label>
                        <input type="text" class="form-control" id="fullName" placeholder="Введите ваше ФИО">
                    </div>
                    <div class="form-group">
                        <label for="email">Email адрес</label>
                        <input type="email" class="form-control" id="email" placeholder="Введите ваш Email">
                    </div>
                    <div class="form-group">
                        <label for="message">Сообщение</label>
                        <textarea class="form-control" id="message" rows="4" placeholder="Введите ваше сообщение"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Подключение Bootstrap JS и Popper.js (необходимо для работы некоторых компонентов Bootstrap) -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
