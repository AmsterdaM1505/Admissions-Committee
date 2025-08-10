<div class="container-fluid navig">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <a class="navbar-brand" href="#">Приемная комиссия</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="main_page.php">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about_us.php">О нас</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contacts.php">Контакты</a>
                    </li>
                    
                    <?php
                        if(isset($_COOKIE["log"])){
                    ?>
                    <li class="nav-item my-nav">
                        <a class="nav-link" href="index.php">Личный кабинет(<?php echo $_COOKIE["name"]; ?>)</a>
                    </li>
                    <?php } else { ?>
                    <li class="nav-item my-nav">
                        <a class="nav-link" href="index.php">Вход/Регистрация</a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </nav>
</div>