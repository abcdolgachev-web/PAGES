<!DOCTYPE html>
<html lang="ru">
<?php
// В переменную $head_content вставляем уникальный контент для head страницы.
$head_content = '';

$title = "Фотогалерея Москва-Сити: башни, офисы, жильё и паркинги";
$description = "Фотографии башен и пространств Москва-Сити: офисы, квартиры и апартаменты, паркинги, рестораны и торговые помещения. Изучите район и перейдите к предложениям по покупке или аренде.";
$keywords = "фотогалерея Москва-Сити, фото башен Москва-Сити, офисы Москва-Сити фото, апартаменты Москва-Сити фото, паркинг Москва-Сити фото, недвижимость Москва-Сити";

include 'components/head.php';
?>

<body id="top">

<?php include 'components/yandexMetrika.php'; ?>

<?php include 'components/preloader.php'; ?>

<?php include 'components/header.php'; ?>

<?php include 'components/navigation.php'; ?>

<!-- Crumbs start -->
<div class="container">
    <ul class="crumbs-menu">
        <li><a href="/">МОСКВА-СИТИ</a></li>
        <li><a href="/opisanie">Описание МОСКВА-СИТИ</a></li>
        <li><a href="/photogallery" class="crumbs-menu_active">Фотогалерея Москва-Сити</a></li>
    </ul>
</div>
<!-- Crumbs end -->

<section id="about">
    <div class="container">

        <!-- Башни и панорамы -->
        <div class="row">
            <div class="col-md-12">
                <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    Фотогалерея <span>Москва-Сити</span>
                </h1>
                <p>
                    Посмотрите фотографии башен, интерьеров и пространств делового района. Галерея помогает составить представление о Москва-Сити, но фотографии не являются каталогом объектов, доступных сейчас для покупки или аренды. Если вас заинтересовала конкретная башня или тип недвижимости, перейдите в соответствующий раздел сайта и уточните актуальные предложения.
                </p>
            </div>
        </div>

        <div class="row photogallery-row">
            <?php
            $bc_view = 'buildings';
            include './components/random_photogallery.php';
            ?>
        </div>

        <div class="row photogallery-lead-row">
            <div class="col-md-12">
                <p class="photogallery-lead">
                    Хотите узнать, как формировался облик делового района? В разделе истории собрана хронология строительства башен и инфраструктуры Москва-Сити.
                </p>
                <a class="btn btn-default btnplus" href="/history">История строительства Москва-Сити</a>
            </div>
        </div>

        <!-- Рестораны -->
        <div class="row">
            <div class="col-md-12">
                <h2 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    Рестораны и кафе <span>Москва-Сити</span>
                </h2>
                <p>
                    Рестораны, кафе и кофейни — часть повседневной инфраструктуры района. При выборе офиса или жилья полезно оценить не только само помещение, но и сервисы рядом с нужной башней: где можно пообедать, встретиться с партнёрами или провести время после работы.
                </p>
            </div>
        </div>

        <div class="row photogallery-row">
            <?php
            $bc_view = 'cafes';
            include './components/random_photogallery.php';
            ?>
        </div>

        <div class="row photogallery-lead-row">
            <div class="col-md-12">
                <p class="photogallery-lead">
                    Чтобы подробнее изучить заведения района, перейдите в раздел ресторанов. Состав заведений и условия посещения могут меняться.
                </p>
                <a class="btn btn-default btnplus" href="/restorans">Рестораны Москва-Сити</a>
            </div>
        </div>

        <!-- Жильё -->
        <div class="row">
            <div class="col-md-12">
                <h2 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    Квартиры и апартаменты <span>в Москва-Сити</span>
                </h2>
                <p>
                    На фотографиях можно увидеть примеры жилых пространств района. Планировка, вид из окна, отделка и правовой статус отличаются у каждого объекта. Если вы выбираете жильё для покупки или долгосрочной аренды, проверяйте фотографии, характеристики и условия в карточке конкретного предложения.
                </p>
            </div>
        </div>

        <div class="row photogallery-row">
            <?php
            $bc_view = 'flats';
            include './components/random_photogallery.php';
            ?>
        </div>

        <div class="row photogallery-lead-row">
            <div class="col-md-12">
                <p class="photogallery-lead">
                    Перейдите к предложениям по продаже или долгосрочной аренде жилья. Если у вас уже есть предпочтения по башне, площади и бюджету, сообщите их при обращении.
                </p>
                <a class="btn btn-default btnplus" href="/house/house-rent-long">Долгосрочная аренда жилья</a>
                <a class="btn btn-default btnplus" href="/house/house-sale">Купить квартиру или апартаменты</a>
            </div>
        </div>

        <!-- Офисы -->
        <div class="row">
            <div class="col-md-12">
                <h2 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    Офисные пространства <span>Москва-Сити</span>
                </h2>
                <p>
                    Офисы в башнях различаются площадью, планировкой, состоянием отделки и условиями сделки. Фотографии в этой галерее показывают примеры пространств, но не подтверждают, что изображённое помещение сейчас продаётся или сдаётся. Для выбора сравните актуальные предложения в каталогах офисов.
                </p>
            </div>
        </div>

        <div class="row photogallery-row">
            <?php
            $bc_view = 'offices';
            include './components/random_photogallery.php';
            ?>
        </div>

        <div class="row photogallery-lead-row">
            <div class="col-md-12">
                <p class="photogallery-lead">
                    Ищете офис? Укажите, планируете покупку или аренду, какая нужна площадь, когда хотите начать пользоваться помещением и какой бюджет рассматриваете.
                </p>
                <a class="btn btn-default btnplus" href="/arenda">Офисы в аренду</a>
                <a class="btn btn-default btnplus" href="/sale">Офисы на продажу</a>
            </div>
        </div>

        <!-- Паркинг -->
        <div class="row">
            <div class="col-md-12">
                <h2 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    Паркинги и машиноместа <span>в Москва-Сити</span>
                </h2>
                <p>
                    Паркинги различаются расположением въездов, маршрутом до башни и условиями доступа. Фотографии помогают оценить пространство, но не показывают полный список свободных машиномест. Предложения по аренде и продаже быстро меняются: наличие, стоимость и параметры конкретного места уточняются по запросу.
                </p>
            </div>
        </div>

        <div class="row photogallery-row">
            <?php
            $bc_view = 'parking';
            include './components/random_photogallery.php';
            ?>
        </div>

        <div class="row photogallery-lead-row">
            <div class="col-md-12">
                <p class="photogallery-lead">
                    Нужна парковка рядом с конкретной башней? Выберите покупку или долгосрочную аренду и сообщите предпочтительную локацию и ориентир бюджета.
                </p>
                <a class="btn btn-default btnplus" href="/parking">Арендовать машиноместо</a>
                <a class="btn btn-default btnplus" href="/parking-sale">Купить машиноместо</a>
            </div>
        </div>

        <!-- Торговые помещения -->
        <div class="row">
            <div class="col-md-12">
                <h2 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    Торговые пространства <span>Москва-Сити</span>
                </h2>
                <p>
                    В районе представлены торговые помещения и пространства для сервисного бизнеса. При выборе важны конкретная локация, условия доступа, характеристики помещения и состав аудитории поблизости. Фотографии в галерее иллюстрируют пространства района, но не означают, что показанные помещения доступны для сделки.
                </p>
            </div>
        </div>

        <div class="row photogallery-row">
            <?php
            $bc_view = 'retail';
            include './components/random_photogallery.php';
            ?>
        </div>

        <div class="row photogallery-lead-row">
            <div class="col-md-12">
                <p class="photogallery-lead">
                    Если вы ищете торговое помещение в Москва-Сити, сообщите желаемую локацию, площадь, формат бизнеса и бюджет. Актуальные предложения необходимо проверять отдельно.
                </p>
                <a class="btn btn-default btnplus" href="/torgovye-pomesheniya">Торговые помещения</a>
            </div>
        </div>

    </div>
</section>

<?php include 'components/contacts.php'; ?>

<?php include 'components/footer.php'; ?>

<?php include 'components/jivosite.php'; ?>

</body>
</html>