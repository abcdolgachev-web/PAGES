<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "@id": "https://moscow-city-towers.ru/ratings#webpage",
  "url": "https://moscow-city-towers.ru/ratings",
  "name": "Рейтинги зданий и аналитика Москва-Сити: высота, этажность, башни",
  "description": "Сравнительные рейтинги башен Москва-Сити по высоте, этажности, площади и ключевым параметрам. Аналитические обзоры и подбор недвижимости.",
  "isPartOf": {
    "@type": "WebSite",
    "@id": "https://moscow-city-towers.ru/#website"
  }
}
</script>
';
?>
<?php
    $title = "Рейтинги зданий и аналитика Москва-Сити: высота, этажность, башни";
    $description = "Сравнительные рейтинги башен Москва-Сити: высота в метрах, количество этажей, общая площадь и хронология застройки. Подбор офисов, жилья и машиномест: +7 (495) 748-40-88.";
    $keywords = "рейтинг Москва-Сити, рейтинги зданий Москва-Сити, самое высокое здание Москва-Сити, этажность башен Москва-Сити, высота небоскребов Москва-Сити, сравнение башен Сити, аналитика недвижимости Москва-Сити";
    include 'components/head.php';
?>
<body id="top">
<?php include 'components/yandexMetrika.php'; ?>
    
<?php include 'components/preloader.php'; ?>

<?php include 'components/header.php'; ?>

<?php include 'components/navigation.php'; ?>

    <!--Crumbs start-->
    <div class="container">
        <ul class="crumbs-menu">
            <li><a href="/">МОСКВА-СИТИ</a></li>
            <li><a href="/opisanie">Описание МОСКВА-СИТИ</a></li>
            <li><a href="/ratings" class="crumbs-menu_active">Рейтинги Москва-Сити</a></li>
        </ul>
    </div>
    <!--Crumbs end-->
    
    <!-- start about -->
    <section id="portfoliomix">
        <div class="container">
            <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Рейтинги, обзоры и аналитика Москва-Сити</span></h1>

            <div class="table-buidings">
                <h4 align="center" class="tabtitle">Самые высокие здания Москва-Сити (по фактической высоте, м)</h4>
                <p>Рейтинг высотности зданий ММДЦ «Москва-Сити» ранжирует башни делового центра по их абсолютной высоте в метрах от основания до верхней архитектурной точки. Данные актуализируются по мере завершения строительства новых очередей.</p>
                <div class="table-wrapper">
                    <table class="buid">
                        <thead class="trback">
                            <tr>
                                <th>№</th>
                                <th>Здание</th>
                                <th>Высота</th>
                                <th>Этажность</th>
                                <th>Площадь</th>
                                <th>Год ввода</th>
                                <th>Тип комплекса</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Башня Федерация (Восток / Запад)</td>
                                <td>374 м</td>
                                <td>95 этажей</td>
                                <td>443 000 м<sup>2</sup></td>
                                <td>2017</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Башня ОКО</td>
                                <td>352 м</td>
                                <td>85 этажей</td>
                                <td>249 600 м<sup>2</sup></td>
                                <td>2015</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Меркурий Сити Тауэр</td>
                                <td>339 м</td>
                                <td>75 этажей</td>
                                <td>173 960 м<sup>2</sup></td>
                                <td>2013</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Neva Towers</td>
                                <td>337 м</td>
                                <td>77 этажей</td>
                                <td>356 956 м<sup>2</sup></td>
                                <td>2019</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Башня Евразия</td>
                                <td>309 м</td>
                                <td>72 этажа</td>
                                <td>207 542 м<sup>2</sup></td>
                                <td>2015</td>
                                <td>Офисно-гостиничный комплекс</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>Комплекс «Город Столиц»</td>
                                <td>302 м</td>
                                <td>74 этажа</td>
                                <td>288 680 м<sup>2</sup></td>
                                <td>2009</td>
                                <td>Многофункциональный комплекс</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>Башня на Набережной</td>
                                <td>268 м</td>
                                <td>59 этажей</td>
                                <td>253 994 м<sup>2</sup></td>
                                <td>2007</td>
                                <td>Бизнес-центр</td>
                            </tr>													
                            <tr>
                                <td>8</td>
                                <td>Башня Эволюция</td>
                                <td>255 м</td>
                                <td>54 этажа</td>
                                <td>169 000 м<sup>2</sup></td>
                                <td>2014</td>
                                <td>Бизнес-центр</td>
                            </tr>		
                            <tr>
                                <td>9</td>
                                <td>Деловой комплекс «Империя»</td>
                                <td>239 м</td>
                                <td>60 этажей</td>
                                <td>203 191 м<sup>2</sup></td>
                                <td>2011</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>IQ-Квартал</td>
                                <td>172 м</td>
                                <td>43 этажа</td>
                                <td>228 000 м<sup>2</sup></td>
                                <td>2017</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td>Северная башня</td>
                                <td>108 м</td>
                                <td>27 этажей</td>
                                <td>135 000 м<sup>2</sup></td>
                                <td>2007</td>
                                <td>Бизнес-центр</td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td>Центральное ядро (Афимолл / Novotel)</td>
                                <td>108 м</td>
                                <td>6 этажей</td>
                                <td>450 000 м<sup>2</sup></td>
                                <td>2019</td>
                                <td>Торгово-развлекательный комплекс</td>
                            </tr>
                            <tr>
                                <td>13</td>
                                <td>Башня 2000</td>
                                <td>104 м</td>
                                <td>34 этажа</td>
                                <td>61 057 м<sup>2</sup></td>
                                <td>2001</td>
                                <td>Бизнес-центр</td>
                            </tr>
                            <tr>
                                <td>14</td>
                                <td>Экспоцентр</td>
                                <td>22 м</td>
                                <td>1-4 этажа</td>
                                <td>700 000 м<sup>2</sup></td>
                                <td>1978</td>
                                <td>Выставочный комплекс</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-buidings">
                <h4 align="center" class="tabtitle">Рейтинг этажности зданий Москва-Сити</h4>
                <p>Список зданий делового района «Москва-Сити», ранжированный по количеству надземных этажей в основной высотной секции каждого комплекса:</p>
                <div class="table-wrapper">
                    <table class="buid">
                        <thead class="trback">
                            <tr>
                                <th>№</th>
                                <th>Здание</th>
                                <th>Этажей</th>
                                <th>Высота</th>
                                <th>Площадь</th>
                                <th>Годы строительства</th>
                                <th>Тип комплекса</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Башня Федерация</td>
                                <td>95 этажей</td>
                                <td>374 м</td>
                                <td>443 000 м<sup>2</sup></td>
                                <td>2003–2017</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Башня ОКО</td>
                                <td>85 этажей</td>
                                <td>352 м</td>
                                <td>249 600 м<sup>2</sup></td>
                                <td>2011–2015</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>													
                            <tr>
                                <td>3</td>
                                <td>Neva Towers</td>
                                <td>77 этажей</td>
                                <td>337 м</td>
                                <td>356 956 м<sup>2</sup></td>
                                <td>2014–2019</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>													
                            <tr>
                                <td>4</td>
                                <td>Меркурий Сити Тауэр</td>
                                <td>75 этажей</td>
                                <td>339 м</td>
                                <td>173 960 м<sup>2</sup></td>
                                <td>2009–2013</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>													
                            <tr>
                                <td>5</td>
                                <td>Комплекс «Город Столиц»</td>
                                <td>74 этажа</td>
                                <td>302 м</td>
                                <td>288 680 м<sup>2</sup></td>
                                <td>2005–2009</td>
                                <td>Многофункциональный комплекс</td>
                            </tr>		
                            <tr>
                                <td>6</td>
                                <td>Башня Евразия</td>
                                <td>72 этажа</td>
                                <td>309 м</td>
                                <td>207 542 м<sup>2</sup></td>
                                <td>2007–2015</td>
                                <td>Офисно-гостиничный комплекс</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>Деловой комплекс «Империя»</td>
                                <td>60 этажей</td>
                                <td>239 м</td>
                                <td>203 191 м<sup>2</sup></td>
                                <td>2006–2011</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>	
                            <tr>
                                <td>8</td>
                                <td>Башня на Набережной</td>
                                <td>59 этажей</td>
                                <td>268 м</td>
                                <td>253 994 м<sup>2</sup></td>
                                <td>2003–2007</td>
                                <td>Бизнес-центр</td>
                            </tr>														
                            <tr>
                                <td>9</td>
                                <td>Башня Эволюция</td>
                                <td>54 этажа</td>
                                <td>255 м</td>
                                <td>169 000 м<sup>2</sup></td>
                                <td>2011–2014</td>
                                <td>Бизнес-центр</td>
                            </tr>	
                            <tr>
                                <td>10</td>
                                <td>IQ-Квартал</td>
                                <td>43 этажа</td>
                                <td>172 м</td>
                                <td>228 000 м<sup>2</sup></td>
                                <td>2011–2017</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>																																				
                            <tr>
                                <td>11</td>
                                <td>Башня 2000</td>
                                <td>34 этажа</td>
                                <td>104 м</td>
                                <td>61 057 м<sup>2</sup></td>
                                <td>1996–2001</td>
                                <td>Бизнес-центр</td>
                            </tr>	
                            <tr>
                                <td>12</td>
                                <td>Северная башня</td>
                                <td>27 этажей</td>
                                <td>108 м</td>
                                <td>135 000 м<sup>2</sup></td>
                                <td>2005–2007</td>
                                <td>Бизнес-центр</td>
                            </tr>
                            <tr>
                                <td>13</td>
                                <td>Центральное ядро (Афимолл / Novotel)</td>
                                <td>6 этажей</td>
                                <td>108 м</td>
                                <td>450 000 м<sup>2</sup></td>
                                <td>2005–2019</td>
                                <td>Торгово-развлекательный комплекс</td>
                            </tr>																									
                            <tr>
                                <td>14</td>
                                <td>Экспоцентр</td>
                                <td>1-4 этажа</td>
                                <td>22 м</td>
                                <td>700 000 м<sup>2</sup></td>
                                <td>1977–1978</td>
                                <td>Выставочный комплекс</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-buidings">
                <h4 align="center" class="tabtitle">Хронология ввода зданий Москва-Сити в эксплуатацию</h4>
                <p>Здания делового района «Москва-Сити», упорядоченные по фактическим годам завершения строительства и ввода в строй:</p>
                <div class="table-wrapper">
                    <table class="buid">
                        <thead class="trback">
                            <tr>
                                <th>Здание</th>
                                <th>Этажей</th>
                                <th>Высота</th>
                                <th>Площадь</th>
                                <th>Период строительства</th>
                                <th>Тип комплекса</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Экспоцентр</td>
                                <td>1-4 этажа</td>
                                <td>22 м</td>
                                <td>700 000 м<sup>2</sup></td>
                                <td>1977–1978</td>
                                <td>Выставочный комплекс</td>
                            </tr>
                            <tr>
                                <td>Башня 2000</td>
                                <td>34 этажа</td>
                                <td>104 м</td>
                                <td>61 057 м<sup>2</sup></td>
                                <td>1996–2001</td>
                                <td>Бизнес-центр</td>
                            </tr>
                            <tr>
                                <td>Башня на Набережной</td>
                                <td>59 этажей</td>
                                <td>268 м</td>
                                <td>253 994 м<sup>2</sup></td>
                                <td>2003–2007</td>
                                <td>Бизнес-центр</td>
                            </tr>
                            <tr>
                                <td>Северная башня</td>
                                <td>27 этажей</td>
                                <td>108 м</td>
                                <td>135 000 м<sup>2</sup></td>
                                <td>2005–2007</td>
                                <td>Бизнес-центр</td>
                            </tr>
                            <tr>
                                <td>Комплекс «Город Столиц»</td>
                                <td>74 этажа</td>
                                <td>302 м</td>
                                <td>288 680 м<sup>2</sup></td>
                                <td>2005–2009</td>
                                <td>Многофункциональный комплекс</td>
                            </tr>
                            <tr>
                                <td>Деловой комплекс «Империя»</td>
                                <td>60 этажей</td>
                                <td>239 м</td>
                                <td>203 191 м<sup>2</sup></td>
                                <td>2006–2011</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>Меркурий Сити Тауэр</td>
                                <td>75 этажей</td>
                                <td>339 м</td>
                                <td>173 960 м<sup>2</sup></td>
                                <td>2009–2013</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>Башня Эволюция</td>
                                <td>54 этажа</td>
                                <td>255 м</td>
                                <td>169 000 м<sup>2</sup></td>
                                <td>2011–2014</td>
                                <td>Бизнес-центр</td>
                            </tr>
                            <tr>
                                <td>Башня Евразия</td>
                                <td>72 этажа</td>
                                <td>309 м</td>
                                <td>207 542 м<sup>2</sup></td>
                                <td>2007–2015</td>
                                <td>Офисно-гостиничный комплекс</td>
                            </tr>
                            <tr>
                                <td>Башня ОКО</td>
                                <td>85 этажей</td>
                                <td>352 м</td>
                                <td>249 600 м<sup>2</sup></td>
                                <td>2011–2015</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>IQ-Квартал</td>
                                <td>43 этажа</td>
                                <td>172 м</td>
                                <td>228 000 м<sup>2</sup></td>
                                <td>2011–2017</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>Башня Федерация</td>
                                <td>95 этажей</td>
                                <td>374 м</td>
                                <td>443 000 м<sup>2</sup></td>
                                <td>2003–2017</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>Neva Towers</td>
                                <td>77 этажей</td>
                                <td>337 м</td>
                                <td>356 956 м<sup>2</sup></td>
                                <td>2014–2019</td>
                                <td>Офисно-жилой комплекс</td>
                            </tr>
                            <tr>
                                <td>Центральное ядро (Афимолл / Novotel)</td>
                                <td>6 этажей</td>
                                <td>108 м</td>
                                <td>450 000 м<sup>2</sup></td>
                                <td>2005–2019</td>
                                <td>Торгово-развлекательный комплекс</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Блок перехода к каталогам -->
            <div class="row opistext" style="margin: 40px 0; padding: 25px 20px; background: #fbfbfb; border-left: 4px solid #c59b27;">
                <div class="col-md-12">
                    <h3 style="margin-top: 0; font-size: 20px;">Подбор помещений в башнях Москва-Сити</h3>
                    <p style="margin-bottom: 15px;">Если вы выбрали подходящую башню по этажности или характеристикам, перейдите в тематические каталоги предложений:</p>
                    <p style="margin-bottom: 0;">
                        <a href="/sale" class="btn btn-default" style="margin-right: 10px; margin-bottom: 10px;">Купить офис</a>
                        <a href="/arenda" class="btn btn-default" style="margin-right: 10px; margin-bottom: 10px;">Снять офис</a>
                        <a href="/house/house-sale" class="btn btn-default" style="margin-right: 10px; margin-bottom: 10px;">Купить жильё</a>
                        <a href="/house/house-rent-long" class="btn btn-default" style="margin-right: 10px; margin-bottom: 10px;">Аренда жилья</a>
                        <a href="/parking" class="btn btn-default" style="margin-bottom: 10px;">Снять паркинг</a>
                        <a href="/parking-sale" class="btn btn-default" style="margin-bottom: 10px;">Купить паркинг</a>
                    </p>
                </div>
            </div>

            <div class="table-buidings">
                <h4 align="center" class="tabtitle">Профессиональные участники рынка недвижимости Москва-Сити</h4>
                <p>Агентства и консалтинговые компании, работающие с коммерческой и жилой недвижимостью в ММДЦ «Москва-Сити» по данным мониторинга открытых источников:</p>
                <div class="table-wrapper">
                    <table class="buid">
                        <thead class="trback">
                            <tr>
                                <th>№</th>
                                <th>Наименование</th>
                                <th>Специализация</th>
                                <th>Сайт</th>
                                <th>Телефон</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><strong>Moscow City Towers</strong></td>
                                <td>Подбор, продажа и аренда (офисы, жильё, паркинг)</td>
                                <td><a href="/">moscow-city-towers.ru</a></td>
                                <td><strong>+7 (495) 748-40-88</strong></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>MCITY</td>
                                <td>Агентство недвижимости</td>
                                <td><a href="https://mcity.ru" target="_blank" rel="nofollow noopener">mcity.ru</a></td>
                                <td>+7 (495) 798-88-00</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Moscow-City Rent</td>
                                <td>Аренда недвижимости</td>
                                <td><a href="https://moscow-city-rent.ru" target="_blank" rel="nofollow noopener">moscow-city-rent.ru</a></td>
                                <td>+7 (495) 940-91-00</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Инвест Сити Групп</td>
                                <td>Консалтинг и брокеридж</td>
                                <td><a href="https://moscow-city.online" target="_blank" rel="nofollow noopener">moscow-city.online</a></td>
                                <td>+7 (495) 777-84-48</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Moscow City ORG</td>
                                <td>Брокеридж недвижимости</td>
                                <td><a href="https://moscow-city.org" target="_blank" rel="nofollow noopener">moscow-city.org</a></td>
                                <td>+7 (495) 005-74-18</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>ILM</td>
                                <td>Коммерческая недвижимость</td>
                                <td><a href="https://amo.ru" target="_blank" rel="nofollow noopener">amo.ru</a></td>
                                <td>+7 (495) 637-85-17</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>Башни Сити</td>
                                <td>Консалтинговое агентство</td>
                                <td><a href="https://башнисити.москва" target="_blank" rel="nofollow noopener">башни-сити.москва</a></td>
                                <td>+7 (495) 132-38-01</td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>FCG</td>
                                <td>Консалтинг коммерческих площадей</td>
                                <td><a href="https://fortexgroup.ru" target="_blank" rel="nofollow noopener">fortexgroup.ru</a></td>
                                <td>+7 (495) 255-09-65</td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>Ardera</td>
                                <td>Брокеридж офисных площадей</td>
                                <td><a href="https://ardera.ru" target="_blank" rel="nofollow noopener">ardera.ru</a></td>
                                <td>+7 (495) 135-49-18</td>
                            </tr>													
                            <tr>
                                <td>10</td>
                                <td>RentNow</td>
                                <td>Аренда офисов</td>
                                <td><a href="https://rentnow.ru" target="_blank" rel="nofollow noopener">rentnow.ru</a></td>
                                <td>+7 (495) 135-49-18</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-buidings">
                <h4 align="center" class="tabtitle">Крупнейшие корпоративные арендаторы и резиденты</h4>
                <p>Примеры крупных компаний и организаций, размещающих (*исторически ранее размещавших) штаб-квартиры и ключевые офисы в башнях «Москва-Сити»:</p>
                <div class="table-wrapper">
                    <table class="buid">
                        <thead class="trback">
                            <tr>
                                <th>№</th>
                                <th>Компания</th>
                                <th>Сфера деятельности</th>
                                <th>Башня размещения</th>
                                <th>Ориентир площади</th>
                                <th>Официальный сайт</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Банк ВТБ</td>
                                <td>Банковский сектор</td>
                                <td>Башня Федерация</td>
                                <td>~60 000 м<sup>2</sup></td>
                                <td><a href="https://www.vtb.ru" target="_blank" rel="nofollow noopener">vtb.ru</a></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Кэпт (ранее KPMG)</td>
                                <td>Аудит и консалтинг</td>
                                <td>Башня на Набережной</td>
                                <td>~22 000 м<sup>2</sup></td>
                                <td><a href="https://kept.ru" target="_blank" rel="nofollow noopener">kept.ru</a></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>ТТК</td>
                                <td>Телекоммуникации и IT</td>
                                <td>Северная башня</td>
                                <td>~15 200 м<sup>2</sup></td>
                                <td><a href="https://company.ttk.ru" target="_blank" rel="nofollow noopener">ttk.ru</a></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Норникель</td>
                                <td>Горно-металлургическая отрасль</td>
                                <td>Меркурий Сити Тауэр</td>
                                <td>~14 000 м<sup>2</sup></td>
                                <td><a href="https://nornickel.ru" target="_blank" rel="nofollow noopener">nornickel.ru</a></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Renaissance Group</td>
                                <td>Девелопмент и инвестиции</td>
                                <td>Башня на Набережной</td>
                                <td>~13 900 м<sup>2</sup></td>
                                <td><a href="http://rencap.com" target="_blank" rel="nofollow noopener">rencap.com</a></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>ГК СНС</td>
                                <td>Дистрибуция</td>
                                <td>Деловой комплекс «Империя»</td>
                                <td>~13 500 м<sup>2</sup></td>
                                <td><a href="https://sns.ru" target="_blank" rel="nofollow noopener">sns.ru</a></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>Оккам (ранее Dentsu / Aegis)</td>
                                <td>Маркетинг и медиа</td>
                                <td>Деловой комплекс «Империя»</td>
                                <td>~12 000 м<sup>2</sup></td>
                                <td><a href="https://okkam.ru" target="_blank" rel="nofollow noopener">okkam.ru</a></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>Japan Tobacco International</td>
                                <td>Производство потребительских товаров</td>
                                <td>Меркурий Сити Тауэр</td>
                                <td>~10 000 м<sup>2</sup></td>
                                <td><a href="https://jti.com" target="_blank" rel="nofollow noopener">jti.com</a></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>IT-корпорации и финтех</td>
                                <td>Информационные технологии</td>
                                <td>Башня на Набережной</td>
                                <td>~8 700 м<sup>2</sup></td>
                                <td>—</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
    <!-- end about -->
       
    <!-- start analytics section -->
    <section id="about" class="arendfa">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Аналитический центр Moscow City Towers</h2>
                </div>
                <div class="col-md-12">
                    <p class="opistext">Аналитическая служба Moscow City Towers отслеживает параметры экспозиции, ставки аренды и фактические цены продаж в деловом районе «Москва-Сити». На основе мониторинга формируются как открытые справочные материалы, так и индивидуальные отчёты под задачи инвесторов, покупателей и корпоративных арендаторов. Для запроса персонального исследования рынка или подбора объекта свяжитесь с нами по телефону +7 (495) 748-40-88 или e-mail: <a href="mailto:analytics@moscow-city-towers.ru">analytics@moscow-city-towers.ru</a>.</p>
                </div>
                
                <div class="clear" style="margin-bottom:30px;"></div>

                <div class="col-md-3 col-sm-6 icn">
                    <i class="fa fa-bar-chart"></i>
                    <h4><strong>Вакантные площади в башнях</strong></h4>
                    <p>Анализ уровня вакантности офисных блоков, торговых площадей и апартаментов в ключевых комплексах Москва-Сити.</p>
                </div>

                <div class="col-md-3 col-sm-6 icn">
                    <i class="fa fa-rub"></i>
                    <h4><strong>Ставки аренды помещений</strong></h4>
                    <p>Диапазоны актуальных арендных ставок (за м²/год и за блок в месяц) с учётом НДС и эксплуатационных расходов.</p>
                </div>

                <div class="col-md-3 col-sm-6 icn">
                    <i class="fa fa-line-chart"></i>
                    <h4><strong>Цены продажи квадратного метра</strong></h4>
                    <p>Мониторинг цен покупки офисов, апартаментов и машиномест по башням с разделением на готовые лоты и строящиеся объекты.</p>
                </div>

                <div class="col-md-3 col-sm-6 icn">
                    <i class="fa fa-pie-chart"></i>
                    <h4><strong>Динамика спроса и сделок</strong></h4>
                    <p>Оценка темпов поглощения площадей, распределения спроса по башням и инвестиционной ликвидности объектов в деловом центре.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- end analytics section -->

<?php include 'components/contacts.php'; ?>

<?php include 'components/footer.php'; ?>

<?php include 'components/jivosite.php'; ?>

</body>
</html>