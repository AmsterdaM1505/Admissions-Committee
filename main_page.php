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

    <!-- Основной контент -->
    <div class="container mb-4">
        <div class="row">
            <div class="col">
                <h1>Добро пожаловать в приемную комиссию!</h1>
                <p><h5>Мы рады приветствовать вас на странице приемной комиссии нашего института. Здесь вы найдете всю необходимую информацию о приеме, а также сможете связаться с нами для получения дополнительной поддержки.</h5></p>
            </div>
        </div>
    </div>

    <div class="container-fluid my-carousel">
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <!-- Индикаторы слайдов -->
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
            </div>
    
            <div class="carousel-inner">
                <!-- Первый слайд -->
                <div class="carousel-item active">
                    <img src="img//comp.jpg" class="d-block w-100 h-80" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Факультет Информационных Технологий</h5>
                    </div>
                </div>
    
                <!-- Второй слайд -->
                <div class="carousel-item">
                    <img src="img//electro.jpg" class="d-block w-100 h-80" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Факультет Электроники и Робототехники</h5>
                    </div>
                </div>
    
                <!-- Третий слайд -->
                <div class="carousel-item">
                    <img src="img//plain.jpg" class="d-block w-100 h-80" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Факультет Авиационной и Космической Техники</h5>
                    </div>
                </div>
    
                <!-- Четвертый слайд -->
                <div class="carousel-item">
                    <img src="img//ingener.jpg" class="d-block w-100 h-80" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Факультет Инженерии Материалов</h5>
                    </div>
                </div>
            </div>
    
            <!-- Кнопки управления -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    


            
    <div class="container mb-4">
        <div class="row mt-4">
            <div class="col-12"><h1>Информация о факультетах</h1></div>
        </div>
        <div class="row">
            <div class="col">
                <p><h2>Факультет Информационных Технологий:</h2></p>
                <p><h5>На факультете Информационных Технологий наши студенты изучают современные технологии программирования, облачные вычисления и искусственный интеллект. Здесь мы создаем инноваторов, способных решать сложные задачи в мире высоких технологий.</h5></p>
            </div>
            <div class="col">
                <ion-icon name="desktop-outline" class="icon"></ion-icon>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><h2>Факультет Электроники и Робототехники:</h2></p>
                <p><h5>Факультет Электроники и Робототехники предоставляет уникальные возможности для изучения электронных систем, автоматизированных устройств и разработки робототехнических решений. Студенты нашего факультета создают интеллектуальные устройства, изменяющие будущее технического мира.</h5></p>
            </div>
            <div class="col">
                <ion-icon name="hardware-chip-outline" class="icon"></ion-icon>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><h2>Факультет Авиационной и Космической Техники:</h2></p>
                <p><h5>На Факультете Авиационной и Космической Техники студенты погружаются в мир авиации, аэрокосмической инженерии и разработки космических аппаратов. У нас формируются специалисты, способные осуществлять беспилотные полеты, проектировать ракетные системы и вести исследования в космосе.</h5></p>
            </div>
            <div class="col">
                <ion-icon name="airplane-outline" class="icon"></ion-icon>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><h2>Факультет Инженерии Материалов:</h2></p>
                <p><h5>Факультет Инженерии Материалов предлагает уникальные программы по изучению свойств и применению различных материалов в современной индустрии. Студенты этого факультета занимаются исследованиями новых материалов, создают инновационные технологии производства и участвуют в проектах по разработке новых материалов для различных отраслей.</h5></p>
            </div>
            <div class="col">
                <ion-icon name="analytics-outline" class="icon"></ion-icon>
            </div>
        </div>
        

    </div>
        
        <!-- Пример формы для связи -->
    <div class="container mb-4">
        <div class="row mb-4">
            <div class="col"></div>
            <div class="col-6">
                <h2>Свяжитесь с нами</h2>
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
            <div class="col"></div>
        </div>
    </div>

    <!-- Подключение Bootstrap JS и Popper.js (необходимо для работы некоторых компонентов Bootstrap) -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
