<?php
$title = "Карта сайта ММДЦ Москва-Сити — Офисы, апартаменты, паркинг и аналитика рынка 2026";
$description = "Структурированная карта сайта Moscow-City-Towers по офисам, апартаментам, паркингу и ритейлу в ММДЦ Москва-Сити. Быстрая навигация по аренде, продаже и аналитике рынка 2026 года.";
$keywords = "карта сайта москва сити, структура сайта moscow city towers, все здания москва сити, аналитика москва сити 2026, инвестиции в сити";

$head_content = ''; 

include 'components/head.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <meta name="description" content="<?php echo $description; ?>">
    <meta name="keywords" content="<?php echo $keywords; ?>">
    <?php echo $head_content; ?>
    <style>
        /* Премиальные стили для Sitemap 2026 */
        .sitemap-wrapper {
            padding-top: 120px; /* Отступ под липкую шапку */
            padding-bottom: 60px;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .sitemap-header {
            text-align: center;
            margin-bottom: 60px;
        }
        .sitemap-header h1 {
            font-size: 42px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .sitemap-header p {
            font-size: 18px;
            color: #666;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .seo-module {
            margin-bottom: 50px;
            background: #fff;
            border-radius: 15px;
            transition: all 0.3s ease;
            padding: 30px;
            border: 1px solid #eee;
        }
        .seo-module:hover {
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            border-color: #4c89ab;
        }
        .seo-module h2 a {
            color: #1a1a2e;
            text-decoration: none;
            transition: color 0.3s ease;
            display: block;
            margin-bottom: 15px;
        }
        .seo-module h2 a:hover {
            color: #4c89ab;
        }
        .seo-text {
            font-size: 16px;
            line-height: 1.8;
            color: #444;
            margin-bottom: 25px;
            text-align: justify;
        }
        .links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 15px;
        }
        .link-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }
        .link-item:hover {
            background: #f0f4f8;
            border-left-color: #1a1a2e;
            color: #1a1a2e;
            transform: translateX(5px);
        }
        .link-item i {
            margin-right: 10px;
            font-size: 14px;
        }
        .tower-table-container {
            margin-top: 60px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #eee;
        }
        .tower-table-container h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .ranking-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ranking-table th {
            background: #1a1a2e;
            color: #fff;
            padding: 15px;
            text-align: left;
        }
        .ranking-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .ranking-table tr:hover {
            background: #fcfcfc;
        }
        .ranking-table a {
            color: #4c89ab;
            text-decoration: none;
            font-weight: bold;
        }
        .ranking-table a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body id="top">
<?php include 'components/yandexMetrika.php'; ?>

    <!-- preloader -->
    <div class="preloader">
        <div class="sk-spinner sk-spinner-wave">
            <div class="sk-rect1"></div>
            <div class="sk-rect2"></div>
            <div class="sk-rect3"></div>
            <div class="sk-rect4"></div>
            <div class="sk-rect5"></div>
        </div>
    </div>

<?php include 'components/header.php'; ?>
<?php include 'components/navigation.php'; ?>

<div class="sitemap-wrapper">
    <div class="container">
        
        <!-- Хлебные крошки теперь ВНУТРИ контейнера и с отступом -->
        <div class="container">
            <ul class="crumbs-menu">
                <li><a href="/">МОСКВА-СИТИ</a></li>
                <li><a href="/sitemap" class="crumbs-menu_active">Карта сайта</a></li>
            </ul>
        </div>


        <div class="sitemap-header">
            <h1 class="gltexth1">Карта сайта ММДЦ <span style="color: #4c89ab;">Москва-Сити</span></h1>
            <p>Эта карта сайта выступает профессиональным навигатором по ММДЦ «Москва-Сити» на Пресненской набережной: башни Федерация, ОКО, Империя, Neva Towers, Город Столиц, Евразия, Башня на Набережной, iCity и другие знаковые комплексы делового центра. В одном месте собраны все ключевые разделы по аренде и продаже офисов класса A, апартаментов, торговых площадей и паркинга, а также аналитические и сервисные разделы портала Moscow-City-Towers, важные для инвесторов и управляющих компаний.

</p>
        </div>

        <!-- Блок 1: Общее -->
        <div class="seo-module">
            <h2><a href="/">📌 Общая информация о Москва-Сити и навигация по разделам</a></h2>
            <div class="seo-text">
                Портал Moscow-City-Towers представляет собой крупнейшую экосистему данных о ММДЦ «Москва-Сити». Мы объединяем техническую информацию по всем башням, актуальные новости строительства и профессиональные услуги по подбору недвижимости. Наша цель — формировать прозрачный рынок, на котором инвесторы могут выбирать объекты с максимальным потенциалом доходности, опираясь на достоверные цифры и актуальную аналитику.
            </div>
            <div class="links-grid">
                <a href="/" class="link-item">📰 Главная страница</a>
                <a href="/english" class="link-item">🌍 English Version</a>
                <a href="/coworking" class="link-item">💻 Коворкинги в Сити</a>
                <a href="/upr-komp" class="link-item">⚙️ Управляющая компания</a>
                <a href="/nashiuslugi" class="link-item">💼 Наши услуги</a>
                <a href="/contacts" class="link-item">📞 Контакты и поддержка</a>

            </div>
        </div>

        <!-- Блок 2: Коммерция -->
        <div class="seo-module">
            <h2><a href="/arenda">💼 Коммерческая недвижимость Москва-Сити</a></h2>
            <div class="seo-text">
               Рынок офисов класса A в Москва-Сити отличается дефицитом качественных площадей, что усиливает инвестиционную привлекательность коммерческой недвижимости в деловом центре. На портале представлены варианты аренды и покупки офисов — от компактных кабинетов для стартапов до этажных пространств для крупных компаний. Также доступны предложения по купле-продаже торговых площадей и сегмент ГАБ (готовый арендный бизнес), который обеспечивает стабильный денежный поток и высокий потенциал доходности.


            </div>
            <div class="links-grid">
                <a href="/arenda" class="link-item">🏢 Аренда офисов</a>
                <a href="/sale" class="link-item">💰 Продажа офисов</a>
                <a href="/arenda-ofisov_prodazha-ofisov" class="link-item">📐 Офисы по зданиям</a>
                <a href="/torgovye-pomesheniya" class="link-item">🛍 Торговые помещения</a>
                <a href="/arendny-business" class="link-item">📈 Готовый бизнес (ГАБ)</a>
                <a href="/parking-sale" class="link-item">🚗 Продажа машиномест</a>
                
            </div>
        </div>

        <!-- Блок 3: Жилье -->
        <div class="seo-module">
            <h2><a href="/house-sale">🏙 Премиальная жилая недвижимость</a></h2>
            <div class="seo-text">
                Жизнь в Москва-Сити — это статус, комфорт и инвестиционная устойчивость. Стоимость квадратного метра в топовых башнях превысила отметку в 1 млн рублей, что подтверждает статус Сити как одного из главных центров сохранения капитала. Мы помогаем подобрать апартаменты для жизни или сдачи в аренду, учитывая вид из окна, этажность и инфраструктуру башни. Также предлагаем полный каталог машиномест как важную часть недвижимости в деловом центре.
            </div>
            <div class="links-grid">
                <a href="/house-sale" class="link-item">🔑 Продажа апартаментов</a>
                <a href="/house-rent-long" class="link-item">🏠 Аренда жилья (долгосрок)</a>
                <a href="/parking" class="link-item">🚗 Паркинг</a>
            </div>
        </div>

        <!-- Блок 4: Аналитика (GOLD) -->
        <div class="seo-module" style="border-left: 5px solid #4c89ab;">
            <h2><a href="/reviews/analytics" style="color: #4c89ab;">📈 Экспертный центр и Аналитика 2026</a></h2>
            <div class="seo-text">
                Аналитический отдел Moscow-City-Towers публикует рыночную аналитику по ММДЦ, включая расчёт доходности, анализ вакантности офисов и прогноз тенденций развития «Большого Сити». Обзоры основаны на данных крупнейших агентств, деловой прессы и собственной сделочной практике, что делает их полезными для инвесторов и собственников. При этом материалы не являются прямой финансовой рекомендацией.
            </div>
            <div class="links-grid">
                <a href="/reviews/analytics" class="link-item">📊 Общий хаб аналитики</a>
                <a href="/reviews/market-review-2026" class="link-item">💎 Экспертный обзор 2026</a>
                <a href="/reviews/office-rate" class="link-item">📉 Ставки аренды офисов</a>
                <a href="/reviews/office-price" class="link-item">💵 Стоимость продажи офисов</a>
                <a href="/reviews/apartments-rate" class="link-item">🏘 Анализ аренды жилья</a>
                <a href="/reviews/apartments-price" class="link-item">📐 Стоимость м² жилья</a>
                <a href="/reviews/retail-price" class="link-item">🛍 Аналитика ритейла</a>
                <a href="/reviews/gab-analytics" class="link-item">💸 Анализ ГАБ и инвестиций</a>
                <a href="/reviews/city-market" class="link-item">🗞 Обзоры рынка и СМИ</a>
            </div>
        </div>

        <!-- Блок 5: Инфраструктура -->
        <div class="seo-module">
            <h2><a href="/afimoll">🎡 Инфраструктура и Досуг в Сити</a></h2>
            <div class="seo-text">
                Москва-Сити — это полноценный город в городе, где бизнес-процессы переплетаются с лучшим в стране ритейлом и гастрономией. От гигантского ТЦ Афимолл до эксклюзивных смотровых площадок на высоте 300 метров — мы создали детальный гид по всем точкам притяжения комплекса. Узнайте, где провести деловой обед, как организовать мероприятие или где найти лучшие панорамные виды на столицу.
            </div>
            <div class="links-grid">
                <a href="/afimoll" class="link-item">🛒 ТЦ Афимолл</a>
                <a href="/smotrovye-ploshadki" class="link-item">🔭 Смотровые площадки</a>
                <a href="/restoraunts" class="link-item">🍽 Рестораны и Кафе</a>
                <a href="/coworking" class="link-item">💻 Рабочие пространства</a>
            </div>
        </div>

        <!-- Справочник башен -->
        <div class="tower-table-container">
            <h2 class="gltexth2">🏢 Справочник зданий ММДЦ</h2>
            <div class="table-wrap" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="ranking-table">
                    <thead>
                        <tr>
                            <th>Башня / Объект</th>
                            <th>Специализация</th>
                            <th>Профиль объекта</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Башня Федерация</td><td>Офисы, Апартаменты</td><td><a href="https://federation.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Башня Империя</td><td>Офисы, Апартаменты</td><td><a href="https://imperia.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Neva Towers</td><td>Офисы, Апартаменты</td><td><a href="https://neva-towers.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Башня ОКО</td><td>Офисы, Апартаменты</td><td><a href="https://oko.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Башня Эволюция</td><td>Офисы</td><td><a href="https://эволюция.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Башня Евразия</td><td>Офисы</td><td><a href="https://eurasia-city-tower.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Башня на Набережной</td><td>Офисы</td><td><a href="https://embankment-city-tower.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Меркурий Сити</td><td>Офисы, Апартаменты</td><td><a href="https://mercury.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Город Столиц</td><td>Офисы, Апартаменты</td><td><a href="https://город-столиц.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>IQ Квартал</td><td>Офисы, Апартаменты</td><td><a href="https://iq-quartal.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Башня 2000</td><td>Офисы</td><td><a href="https://башня-2000.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                        <tr><td>Novotel City Point</td><td>Офисы, Отель</td><td><a href="https://novotel-city-point.moscow-city-towers.ru" target="_blank">Подробнее →</a></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php include 'components/contacts.php'; ?>
<?php include 'components/footer.php'; ?>
<?php include 'components/jivosite.php'; ?>

</body>
</html>