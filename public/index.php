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
                    На своєму шляху Фейра відкриває для себе Двір Ночі та його правителя, Різенда, який стає її справжнім соулмейтом. Різенд допомагає Фейрі знайти свою справжню силу, а також підтримує її в боротьбі проти темних сил, які загрожують їхньому світу. Разом вони долають     небезпеки, змови та відкривають для себе справжнє кохання.</p>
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



        </div>
    </div>

</body>
</html>
