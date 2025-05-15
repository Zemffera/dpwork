<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Путівник Прифії</title>

    <link rel="website icon" type="png" href="img/logo.png">

    <link rel="stylesheet" href="css/main.css">

    <script src="js/gsap/gsap.min.js" defer></script>
    <script src="js/gsap/ScrollTrigger.min.js" defer></script>
    <script src="js/gsap/ScrollSmoother.min.js" defer></script>

    <script src="js/app.js" defer></script>

</head>

<body>

    <div class="wrapper">
        <div class="content">

            <header class="transparent-nav">
                <nav class="nav-wrapper">
                    <div class="burger" id="burger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <ul class="navigation" id="nav-menu">
                        <li><a href="#characters">Персонажі</a></li>
                        <li><a href="bookstore.php">Крамниця</a></li>
                        <li><a href="index.php">Головна</a></li>
                        <li><a href="#manual">Посібник</a></li>
                        <li><a href="#community">Спільнота</a></li>
                    </ul>
                </nav>

            </header>

            <header class="main-header">
                <div class="layers">
                    <div class="layer__header">
                        <div class="layers__caption">Сара Джанет Маас - “Двір шипів і троянд”</div>
                        <div class="layers__title">Путівник Прифії</div>
                    </div>
                    <div class="layer layers__base" style="background-image: url(img/layer-base.png);"></div>
                    <div class="layer layers__middle" style="background-image: url(img/layer-middle.png);"></div>
                    <div class="layer layers__front" style="background-image: url(img/layer-front.png);"></div>
                </div>
            </header>

            <article class="main-article" style="background-image: url(img/dungeon.jpg);">
                <div class="main-article__content">
                    <h2 class="main-article__header">Анотація</h2>
                    <p class="main-article__paragraph">Цикл романтичних фентезі романів "Двір шипів і троянд" розповідає про Фейру Арчерон, молоду мисливицю, яка випадково потрапляє у світ фейрі. Її життя змінюється назавжди, коли вона опиняється у Дворі Весни, де зустрічає загадкового і привабливого Темліна. Проте це лише початок її неймовірної подорожі.
                        На своєму шляху Фейра відкриває для себе Двір Ночі та його правителя, Різенда, який стає її справжнім соулмейтом. Різенд допомагає Фейрі знайти свою справжню силу, а також підтримує її в боротьбі проти темних сил, які загрожують їхньому світу. Разом вони долають небезпеки, змови та відкривають для себе справжнє кохання.</p>
                </div>
                <button class="btn" onclick="location.href='bookstore.php'">Детальніше</button>
                <div class="copy">© WebDesign Master</div>
            </article>

            <div class="prythian-map-container">
                <h2>Карта Прифії</h2>
                <div class="content-wrapper">
                    <div class="map-wrapper">
                        <img src="img/pryphiya.png" alt="Карта Прифії" usemap="#prythian-map">
                        <map name="prythian-map">
                            <area shape="rect" coords="50,50,100,100" alt="Регіон 1" data-region="region1">
                            <area shape="circle" coords="200,200,50" alt="Регіон 2" data-region="region2">
                        </map>
                    </div>
                </div>

            </div>




            <footer class="custom-footer">
                <!-- Лінія на самому верху футера -->
                <div class="footer-divider"></div>

                <div class="footer-container">
                    <!-- Колонка 1: Фентезійний Світ -->
                    <div class="footer-column">
                        <h3>Путівник Прифії</h3>
                        <p>Дізнавайтеся про новинки та цікаві історії першими!</p>
                    </div>

                    <!-- Колонка 2: Інформація -->
                    <div class="footer-column">
                        <h3>Інформація</h3>
                        <ul>
                            <li><a href="#characters">Персонажі</a></li>
                            <li><a href="b">Крамниця</a></li>
                            <li><a href="#guide">Посібник</a></li>
                            <li><a href="#community">Спільнота</a></li>
                        </ul>
                    </div>

                    <!-- Колонка 3: Контакти -->
                    <div class="footer-column ">
                        <h3>Контакти</h3>
                        <div class="footer-icons">
                            <a href="mailto:zimaanastasia595@gmail.com" target="_blank">
                                <img src="img/details/gmail-icon.jpg" alt="Gmail Icon">
                            </a>
                            <a href="https://www.instagram.com/anastasiievnaa" target="_blank">
                                <img src="img/details/inst-icon.jpg" alt="Instagram Icon">
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Нижня частина футера -->
                <div class="footer-bottom">
                    <p>&copy; 2025 Путівник Прифії. Всі права захищені.</p>
                    <div class="footer-links">
                        <a href="terms.php">Умови користування</a>
                        <a href="privacy.php">Політика конфіденційності</a>
                    </div>
                </div>
            </footer>

        </div>
    </div>

</body>

</html>
