<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='';
?>
<?php
    $title = 'Башни Москва-Сити: офисы, апартаменты и торговые помещения';
    $description = 'Каталог зданий Москва-Сити: характеристики башен, офисы, апартаменты, торговые помещения и машиноместа. Подбор вариантов для аренды и покупки.';
    $keywords = 'башни Москва-Сити, здания Москва-Сити, офисы Москва-Сити, апартаменты Москва-Сити, аренда офиса Москва-Сити, купить офис Москва-Сити';
include 'components/head.php';
?>
    <style>
        .zdanieblock .citybut {
  color: white !important;
}
        .buildings-intro {
            margin-bottom: 30px;
        }
        .buildings-intro p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .buildings-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            padding: 14px 0;
            margin: 20px 0 30px;
            border-top: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
        }
        .buildings-nav a {
            color: #0047ab;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
        }
        .buildings-nav a:hover {
            text-decoration: underline;
        }
        .buildings-table-wrap {
            overflow-x: auto;
            margin-bottom: 30px;
        }
        .buildings-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .buildings-table th,
        .buildings-table td {
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            text-align: left;
            vertical-align: top;
        }
        .buildings-table th {
            background: #f5f7fa;
            font-weight: 600;
        }
        .buildings-table a {
            color: #0047ab;
            text-decoration: none;
            font-weight: 500;
        }
        .buildings-table a:hover {
            text-decoration: underline;
        }
        .buildings-subtitle {
            font-size: 20px;
            margin: 10px 0 15px;
        }
        .projects-note {
            font-size: 14px;
            color: #666;
            margin: 10px 0 30px;
            padding: 10px 14px;
            background: #f9f9f9;
            border-left: 3px solid #ccc;
        }
        .tower-section {
            margin-bottom: 40px;
            padding-bottom: 20px;
        }
        .tower-section::after {
            content: "";
            display: table;
            clear: both;
        }
        .tower-section h2 {
            margin-top: 20px;
        }
        .tower-content {
            margin-top: 20px;
        }
        .tower-content h3 {
            font-size: 19px;
            margin: 22px 0 8px;
        }
        .tower-content p {
            font-size: 15px;
            line-height: 1.6;
        }
        .tower-content ul {
            padding-left: 20px;
        }
        .tower-content li {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 6px;
        }
        .tower-divider {
            border: 0;
            border-top: 1px solid #e0e0e0;
            margin: 40px 0;
        }
        .zdanieblock h3 {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 10px;
        }
        a.citybut {
            display: block;
            color: #0047ab;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 4px;
        }
        a.citybut:hover {
            text-decoration: underline;
        }
        .buildings-faq {
            margin-top: 50px;
        }
        .buildings-faq h2 {
            font-size: 26px;
            margin-bottom: 20px;
        }
        .buildings-faq h3 {
            font-size: 18px;
            margin-top: 22px;
            margin-bottom: 8px;
        }
    </style>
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
                <li><a href="/zdaniya" class="crumbs-menu_active">Башни Москва-Сити</a></li>
            </ul>
        </div>
        <!--Crumbs end-->

        <!-- start about -->
        <section id="portfoliomix">
            <div class="container">
                <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    <span>Башни и здания Москва-Сити</span>
                </h1>

                <div class="buildings-intro">
                    <p>
                        На этой странице собраны офисные башни, многофункциональные комплексы,
                        апартаменты, торговые помещения и паркинги делового центра «Москва-Сити».
                        Для каждого здания приведены основные характеристики, состав недвижимости
                        и ссылки на разделы аренды и покупки.
                    </p>
                    <p>
                        При выборе недвижимости в Москва-Сити стоит учитывать назначение помещения,
                        площадь, состояние отделки, этаж и видовые характеристики, транспортную
                        доступность, условия аренды или покупки, а также состав эксплуатационных
                        платежей.
                    </p>
                </div>

                <nav class="buildings-nav" aria-label="Навигация по странице">
                    <a href="#catalog">Все здания</a>
                    <a href="#offices">Офисы</a>
                    <a href="#flats">Квартиры / Апартаменты</a>
                    <a href="#retail">Торговые помещения</a>
                    <a href="#projects">Проекты</a>
                    <a href="#faq">Вопросы и ответы</a>
                </nav>


<!-- ====== ТАБЛИЦА ВВЕДЁННЫХ ЗДАНИЙ ====== -->
<div class="table-buidings" id="catalog">
    <h2 class="buildings-subtitle">Введённые здания Москва-Сити</h2>
    <div class="buildings-table-wrap">
        <table class="buildings-table">
            <thead>
                <tr>
                    <th>Здание</th>
                    <th>Этажей</th>
                    <th>Высота</th>
                    <th>Площадь</th>
                    <th>Год ввода</th>
                    <th>Основной формат</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><a href="#bashnya-2000">Башня 2000</a></td>
                    <td>34</td>
                    <td>104 м</td>
                    <td>61 057 м<sup>2</sup></td>
                    <td>2001</td>
                    <td>Бизнес-центр</td>
                </tr>
                <tr>
                    <td><a href="#bashnya-na-naberezhnoy">Башня на набережной</a></td>
                    <td>17–59</td>
                    <td>268 м</td>
                    <td>265 602 м<sup>2</sup></td>
                    <td>2007</td>
                    <td>Бизнес-центр</td>
                </tr>
                <tr>
                    <td><a href="#severnaya">Северная башня</a></td>
                    <td>27</td>
                    <td>108 м</td>
                    <td>135 000 м<sup>2</sup></td>
                    <td>2008</td>
                    <td>Бизнес-центр</td>
                </tr>
                <tr>
                    <td><a href="#gorod-stolits">Комплекс Город Столиц</a></td>
                    <td>65 и 76</td>
                    <td>302 м</td>
                    <td>288 000 м<sup>2</sup></td>
                    <td>2009</td>
                    <td>Многофункциональный комплекс</td>
                </tr>
                <tr>
                    <td><a href="#afimoll">Афимолл Сити</a></td>
                    <td>6</td>
                    <td>53 м</td>
                    <td>283 000 м<sup>2</sup></td>
                    <td>2011</td>
                    <td>Торгово-развлекательный центр</td>
                </tr>
                <tr>
                    <td><a href="#empire">Деловой центр Империя</a></td>
                    <td>60</td>
                    <td>239 м</td>
                    <td>203 191 м<sup>2</sup></td>
                    <td>2011</td>
                    <td>Офисно-жилой комплекс</td>
                </tr>
                <tr>
                    <td><a href="#city-point">City Point (Novotel)</a></td>
                    <td>10</td>
                    <td>55 м</td>
                    <td>52 116 м<sup>2</sup></td>
                    <td>2013</td>
                    <td>Многофункциональный комплекс</td>
                </tr>
                <tr>
                    <td><a href="#evraziya">Башня Евразия</a></td>
                    <td>72</td>
                    <td>309 м</td>
                    <td>207 542 м<sup>2</sup></td>
                    <td>2014</td>
                    <td>Офисно-гостиничный комплекс</td>
                </tr>
                <tr>
                    <td><a href="#mercury-city">Меркурий Сити Тауэр</a></td>
                    <td>75</td>
                    <td>338,8 м</td>
                    <td>173 960 м<sup>2</sup></td>
                    <td>2014</td>
                    <td>Офисно-жилой комплекс</td>
                </tr>
                <tr>
                    <td><a href="#evolyutsiya">Башня Эволюция</a></td>
                    <td>54</td>
                    <td>255 м</td>
                    <td>154 000 м<sup>2</sup></td>
                    <td>2015</td>
                    <td>Бизнес-центр</td>
                </tr>
                <tr>
                    <td><a href="#oko">Башня ОКО</a></td>
                    <td>49 и 85</td>
                    <td>354 м</td>
                    <td>249 610 м<sup>2</sup></td>
                    <td>2015</td>
                    <td>Офисно-жилой комплекс</td>
                </tr>
                <tr>
                    <td><a href="#federatsiya">Башня Федерация</a></td>
                    <td>63 и 97</td>
                    <td>374 м</td>
                    <td>443 000 м<sup>2</sup></td>
                    <td>2017</td>
                    <td>Офисно-жилой комплекс</td>
                </tr>
                <tr>
                    <td><a href="#iq-kvartal">IQ Квартал</a></td>
                    <td>21–42</td>
                    <td>173 м</td>
                    <td>228 000 м<sup>2</sup></td>
                    <td>2017</td>
                    <td>Офисно-жилой комплекс</td>
                </tr>
                <tr>
                    <td><a href="#neva-towers">Neva Towers</a></td>
                    <td>68 и 79</td>
                    <td>345 м</td>
                    <td>357 000 м<sup>2</sup></td>
                    <td>2021</td>
                    <td>Офисно-жилой комплекс</td>
                </tr>
                <tr>
                    <td><a href="#capital-towers">Capital Towers</a></td>
                    <td>66–70</td>
                    <td>295 м</td>
                    <td>243 000 м<sup>2</sup></td>
                    <td>2024</td>
                    <td>Жилой комплекс</td>
                </tr>
                <tr>
                    <td>Moscow Towers</td>
                    <td>62</td>
                    <td>283 м</td>
                    <td>400 000 м<sup>2</sup></td>
                    <td>2024</td>
                    <td>Многофункциональный комплекс</td>
                </tr>
                <tr>
                    <td><a href="#icity">iCITY (Time Tower)</a></td>
                    <td>34</td>
                    <td>141 м</td>
                    <td>151 000 м<sup>2</sup></td>
                    <td>2025</td>
                    <td>Офисный небоскрёб, бизнес-центр</td>
                </tr>
                <tr>
                    <td><a href="#icity">iCITY (Space Tower)</a></td>
                    <td>61</td>
                    <td>258 м</td>
                    <td>79 000 м<sup>2</sup></td>
                    <td>2025</td>
                    <td>Офисный небоскрёб, бизнес-центр</td>
                </tr>
            </tbody>
        </table>
    </div>

                    <p class="projects-note">
                        В таблице представлены все построенные и введённые в эксплуатацию здания «Москва-Сити». Объекты расположены в порядке возрастания даты ввода в эксплуатацию.

                    </p>

</div>

<!-- ====== ТАБЛИЦА ПРОЕКТОВ ====== -->
<div class="table-buidings" id="projects">
    <h2 class="buildings-subtitle">Заявленные проекты</h2>

    <div class="buildings-table-wrap">
        <table class="buildings-table">
            <thead>
                <tr>
                    <th>Проект</th>
                    <th>Заявленная этажность</th>
                    <th>Заявленная высота</th>
                    <th>Статус</th>
                    <th>Планируемая дата ввода</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Сити 4</td>
                    <td>18</td>
                    <td>68 м</td>
                    <td>строительство</td>
                    <td>II кв. 2027</td>
                </tr>

                <tr>
                    <td>Дом Дау</td>
                    <td>91</td>
                    <td>340 м</td>
                    <td>строительство</td>
                    <td>II кв. 2027</td>
                </tr>

                <tr>
                    <td>Sezar Tower (Сезар Тауэр)</td>
                    <td>52</td>
                    <td>248,6 м</td>
                    <td>строительство</td>
                    <td>IV кв. 2029</td>
                </tr>

                <tr>
                    <td>TOP Tower</td>
                    <td>64</td>
                    <td>303 м</td>
                    <td>строительство</td>
                    <td>IV кв. 2029</td>
                </tr>

                <tr>
                    <td>One (One Tower)</td>
                    <td>89</td>
                    <td>384 м</td>
                    <td>строительство</td>
                    <td>II кв. 2030</td>
                </tr>

                <tr>
                    <td>Башня «Багратион» (Wildberries &amp; Russ)</td>
                    <td>80</td>
                    <td>439,7 м</td>
                    <td>строительство</td>
                    <td>III кв. 2030</td>
                </tr>

                <tr>
                    <td>AURUS Residences (башня 1)</td>
                    <td>96</td>
                    <td>395 м</td>
                    <td>строительство</td>
                    <td>IV кв. 2031</td>
                </tr>

                <tr>
                    <td>AURUS Residences (башня 2)</td>
                    <td>83</td>
                    <td>345 м</td>
                    <td>строительство</td>
                    <td>IV кв. 2031</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="projects-note">
        Информация о проектах носит справочный характер. Этажность, высота, статус
        и сроки ввода основаны на публичных данных застройщиков и профильных
        источников по состоянию на сентябрь 2026 года и могут измениться.
        Квартал ввода указан по данным девелопера из проектной декларации,
        разрешительной документации или официального сайта. Перед принятием решений сверяйтесь с актуальной проектной документацией
        и официальными каналами застройщика.
    </p>
</div>
<!-- ====== /ТАБЛИЦА ПРОЕКТОВ ====== -->





        <!-- end about -->





               <!-- ====== ТАБЛИЦА ЗДАНИЙ С ОФИСАМИ ====== -->
<div class="table-buidings" id="offices">
    <h2 class="buildings-subtitle">Здания Москва-Сити с офисами</h2>

   <div class="buildings-table-wrap">
        <table class="buildings-table">
            <thead>
                <tr>
                    <th scope="col">Здание</th>
                    <th scope="col">~ Общая площадь офисов</th>
                    <th scope="col">Аренда офисов</th>
                    <th scope="col">Продажа офисов</th>
                    <th scope="col">Распределение офисов по корпусам</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td><a href="#federatsiya">Башня Федерация</a></td>
                    <td>226 000 м<sup>2</sup></td>
                    <td><a href="/federation/rent/offices">снять офис</a></td>
                    <td><a href="/federation/sale/offices">купить офис</a></td>
                    <td>Восток — около 69%<br>Запад — около 31%</td>
                </tr>

                <tr>
                    <td><a href="#moscowtowers">Moscow Towers</a></td>
                    <td>206 700 м<sup>2</sup></td>
                    <td><a href="/arenda">ограниченное предложение</a></td>
                    <td><a href="#0">нет предложений</a></td>
                    <td>Единый офисный комплекс</td>
                </tr>

                <tr>
                    <td><a href="#bashnya-na-naberezhnoy">Башня на набережной</a></td>
                    <td>163 000 м<sup>2</sup></td>
                    <td><a href="/tower-on-the-embankment/rent/offices">снять офис</a></td>
                    <td><a href="#0">нет предложений</a></td>
                    <td>Башня C — основная офисная часть<br>Башня B — около 29 200 м<sup>2</sup><br> Башня A — офисные помещения</td>
                </tr>

                <tr>
                    <td><a href="#icity">iCITY</a></td>
                    <td>140 000 м<sup>2</sup></td>
                    <td><a href="/icity/rent/offices">снять офис</a></td>
                    <td><a href="/icity/sale/offices">купить офис</a></td>
                    <td>Space Tower — около 66%<br>Time Tower — около 34%</td>
                </tr>

                <tr>
                    <td><a href="#iq-kvartal">IQ Квартал</a></td>
                    <td>123 192 м<sup>2</sup></td>
                    <td><a href="/iq-quarter/rent/offices">снять офис</a></td>
                    <td><a href="/sale">купить офис</a></td>
                    <td>Башня 33 этажа — около 60%<br>Башня 42 этажа — около 36%<br>Башня 21 этаж — около 4%</td>
                </tr>

                <tr>
                    <td><a href="#oko">Башня ОКО</a></td>
                    <td>122 493 м<sup>2</sup></td>
                    <td><a href="/oko/rent/offices">снять офис</a></td>
                    <td><a href="/oko/sale/offices">купить офис</a></td>
                    <td>Северная башня — офисный формат<br>Южная башня — апартаменты</td>
                </tr>

                <tr>
                    <td><a href="#empire">Деловой центр Империя</a></td>
                    <td>121 497 м<sup>2</sup></td>
                    <td><a href="/imperia/rent/offices">снять офис</a></td>
                    <td><a href="/imperia/sale/offices">купить офис</a></td>
                    <td>Офисные помещения в составе многофункционального комплекса</td>
                </tr>                

                <tr>
                    <td><a href="#gorod-stolits">Город Столиц</a></td>
                    <td>100 000 м<sup>2</sup></td>
                    <td><a href="/gorod-stolic/rent/offices">снять офис</a></td>
                    <td><a href="/gorod-stolic/sale/offices">купить офис</a></td>
                    <td>Башня «Москва» и стилобатная часть<br>В башне «Санкт-Петербург» — отдельные офисные блоки</td>
                </tr>

                <tr>
                    <td><a href="#evraziya">Башня Евразия</a></td>
                    <td>93 878 м<sup>2</sup></td>
                    <td><a href="/arenda">снять офис</a></td>
                    <td><a href="/sale">ограниченное предложение</a></td>
                    <td>Офисная часть — этажи 3–45<br>Апартаменты — верхние этажи</td>
                </tr>


                <tr>
                    <td><a href="#mercury-city">Меркурий Сити Тауэр</a></td>
                    <td>87 600 м<sup>2</sup></td>
                    <td><a href="/mercury/rent/offices">снять офис</a></td>
                    <td><a href="/sale">купить офис</a></td>
                    <td>Офисная часть — этажи 4–39<br>Апартаменты — этажи 42–75</td>
                </tr>                


                <tr>
                    <td><a href="#evolyutsiya">Башня Эволюция</a></td>
                    <td>86 600 м<sup>2</sup></td>
                    <td><a href="/arenda">нет предложений</a></td>
                    <td><a href="/sale">нет предложений</a></td>
                    <td>Единое офисное здание</td>
                </tr>



                <tr>
                    <td><a href="#severnaya">Северная башня</a></td>
                    <td>76 000 м<sup>2</sup></td>
                    <td><a href="/severnaya-bashnya/rent/offices">снять офис</a></td>
                    <td><a href="/sale">ограниченное предложение</a></td>
                    <td>Единое офисное здание</td>
                </tr>

                <tr>
                    <td><a href="#neva-towers">Neva Towers</a></td>
                    <td>60 000 м<sup>2</sup></td>
                    <td><a href="/neva/rent/offices">снять офис</a></td>
                    <td><a href="/neva/sale/offices">купить офис</a></td>
                    <td>Башня 1 — офисная часть на нижних этажах<br>Башня 2 — апартаменты</td>
                </tr>

                <tr>
                    <td><a href="#bashnya-2000">Башня 2000</a></td>
                    <td>26 000 м<sup>2</sup></td>
                    <td><a href="/2000/rent/offices">снять офис</a></td>
                    <td><a href="/sale">купить офис</a></td>
                    <td>Единое офисное здание<br>Офисы — этажи 2–27</td>
                </tr>

                <tr>
                    <td><a href="#city-point">City Point (Novotel)</a></td>
                    <td>15 000 м<sup>2</sup></td>
                    <td><a href="/city-point/rent/offices">снять офис</a></td>
                    <td><a href="/sale">ограниченное предложение</a></td>
                    <td>Офисная часть — этажи 3–8<br>Гостиница Novotel — отдельный блок</td>
                </tr>

            </tbody>
        </table>
    
    <p class="buildings-note">Все здания Москва-Сити с офисными помещениями — рейтинг по общей площади офисной недвижимости</p>


    </div>
</div>
<!-- ====== /ТАБЛИЦА ЗДАНИЙ С ОФИСАМИ ====== -->





<!-- ====== ТАБЛИЦА ЗДАНИЙ С АПАРТАМЕНТАМИ / КВАРТИРАМИ ====== -->
<div class="table-buidings" id="flats">
    <h2 class="buildings-subtitle">Здания Москва-Сити с апартаментами и квартирами</h2>


    <div class="buildings-table-wrap">
        <table class="buildings-table">
            <thead>
                <tr>
                    <th scope="col">Здание</th>
                    <th scope="col">~ Общая площадь апартаментов / квартир</th>
                    <th scope="col">Кол-во</th>
                    <th scope="col">Аренда</th>
                    <th scope="col">Продажа</th>
                    <th scope="col">Распределение по корпусам</th>
                </tr>
            </thead>

            <tbody>
                <!-- 1. Neva Towers -->
                <tr>
                    <td><a href="#neva-towers">Neva Towers</a></td>
                    <td>183 961 м<sup>2</sup></td>
                    <td>1 210 апарт.</td>
                    <td><a href="/neva/rent/apartments">снять апартаменты</a></td>
                    <td><a href="/neva/sale/apartments">купить апартаменты</a></td>
                    <td>Башня 1 (68 эт.): офисы 1–26 эт., апартаменты 28–68 эт.<br>Башня 2 (79 эт.): преимущественно апартаменты</td>
                </tr>

                <!-- 2. Башня ОКО -->
                <tr>
                    <td><a href="#oko">Башня ОКО</a></td>
                    <td>122 507 м<sup>2</sup></td>
                    <td>583 апарт.</td>
                    <td><a href="/oko/rent/apartments">снять апартаменты</a></td>
                    <td><a href="/oko/sale/apartments">купить апартаменты</a></td>
                    <td>Южная башня (85 эт.): офисы 3–45 эт., апартаменты 46–85 эт.<br>Северная башня (49 эт.): офисы</td>
                </tr>

                <!-- 3. Capital Towers -->
                <tr>
                    <td><a href="#capital-towers">Capital Towers</a></td>
                    <td>105 000 м<sup>2</sup></td>
                    <td>837 квартир</td>
                    <td><a href="/capital-towers/rent/apartments">снять квартиру</a></td>
                    <td><a href="/capital-towers/sale/apartments">купить квартиру</a></td>
                    <td>Три жилые башни: River Tower, City Tower, Park Tower<br>Статус — квартиры (не апартаменты), постоянная прописка</td>
                </tr>

                <!-- 4. Город Столиц -->
                <tr>
                    <td><a href="#gorod-stolits">Город Столиц</a></td>
                    <td>101 440 м<sup>2</sup></td>
                    <td>~970 апарт.</td>
                    <td><a href="/gorod-stolic/rent/apartments">снять апартаменты</a></td>
                    <td><a href="/gorod-stolic/sale/apartments">купить апартаменты</a></td>
                    <td>Башня «Москва» (76 эт.): офисы 4–17 эт., апартаменты выше<br>Башня «Санкт-Петербург» (65 эт.): офисы 4–17 эт., апартаменты выше</td>
                </tr>

                <!-- 5. Башня Федерация -->
                <tr>
                    <td><a href="#federatsiya">Башня Федерация</a></td>
                    <td>75 700 м<sup>2</sup></td>
                    <td>250 апарт.</td>
                    <td><a href="/federation/rent/apartments">снять апартаменты</a></td>
                    <td><a href="/federation/sale/apartments">купить апартаменты</a></td>
                    <td>Башня «Восток» (97 эт.): апартаменты с 69-го этажа (платиновые — 90–97 эт.)<br>Башня «Запад» (63 эт.): апартаменты 49–59 эт.</td>
                </tr>

                <!-- 6. Империя -->
                <tr>
                    <td><a href="#empire">Деловой центр Империя</a></td>
                    <td>45 377 м<sup>2</sup></td>
                    <td>192 апарт.</td>
                    <td><a href="/house/house-rent-long">снять апартаменты</a></td>
                    <td><a href="/house/house-sale">купить апартаменты</a></td>
                    <td>Офисы 4-41 эт.<br>Апартаменты 43–59 эт.* (192 апарт. площадью 60–350 м<sup>2</sup>)</td>
                </tr>

                <!-- 7. Башня Евразия -->
                <tr>
                    <td><a href="#evraziya">Башня Евразия</a></td>
                    <td>26 907 м<sup>2</sup></td>
                    <td>149 апарт.</td>
                    <td><a href="/house/house-rent-long">снять апартаменты</a></td>
                    <td><a href="/house/house-sale">купить апартаменты</a></td>
                    <td>Офисы 3–45 эт.<br>Апартаменты с 46-го этажа (149 апарт. площадью 100–400 м<sup>2</sup>)</td>
                </tr>

                <!-- 8. Меркурий Сити Тауэр -->
                <tr>
                    <td><a href="#mercury-city">Меркурий Сити Тауэр</a></td>
                    <td>22 619 м<sup>2</sup></td>
                    <td>137 апарт. <br>+ пентхаус</td>
                    <td><a href="/mercury/rent/apartments">снять апартаменты</a></td>
                    <td><a href="/mercury/sale/apartments">купить апартаменты</a></td>
                    <td>Офисы 4–39 эт.<br>Апартаменты 42–75 эт. (137 апарт. + двухуровневый пентхаус)</td>
                </tr>

                <!-- 9. Moscow Towers -->
                <tr>
                    <td><a href="#moscow-towers">Moscow Towers</a></td>
                    <td>19 000 м<sup>2</sup></td>
                    <td>210 апарт. <br>+ 14 пентхаусов</td>
                    <td><a href="/house/house-rent-long">снять апартаменты</a></td>
                    <td><a href="/house/house-sale">купить апартаменты</a></td>
                    <td>Башня 1 (62 эт.): офисы + апартаменты на верхних этажах<br>Башня 2 (62 эт.): офисы (штаб-квартира РЖД)<br>Свободные лоты на открытом рынке ограничены</td>
                </tr>

                <!-- 10. IQ Квартал -->
                <tr>
                    <td><a href="#iq-kvartal">IQ Квартал</a></td>
                    <td>14 500 м<sup>2</sup></td>
                    <td>207 апарт.</td>
                    <td><a href="/house/house-rent-long">снять апартаменты</a></td>
                    <td><a href="/sale/apartments">купить апартаменты</a></td>
                    <td>Башня 1 (22 эт.): 207 апартаментов 31–115 м<sup>2</sup><br> Башня 2 (42 эт.): офисы (Россельхозбанк)<br>Башня 3 (33 эт.): офисы (федеральные министерства)</td>
                </tr>
            </tbody>
        </table>

    <p class="buildings-note">Все здания Москва-Сити с апартаментами и квартирами — рейтинг по общей площади жилой недвижимости</p>


    </div>
</div>
<!-- ====== /ТАБЛИЦА ЗДАНИЙ С АПАРТАМЕНТАМИ / КВАРТИРАМИ ====== -->



















        <!-- start Описаний башен Москва-Сити -->
        <section id="about" class="arendfa">
            <div class="container">
                <div class="row">

                    <!-- ========== IQ Квартал ========== -->
                    <div class="tower-section" id="offices">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="iq-kvartal"><span>МФК IQ Квартал</span></h2>
                            <p class="gltexth5">МФК IQ Квартал — офисно-жилой комплекс из трёх башен переменной этажности с офисами, апартаментами и торговыми помещениями.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/IQ-Quarter_buildings.jpg" class="wow fadeIn animated" alt="МФК IQ Квартал — фасад" title="IQ Quarter (МФК Айкью Квартал)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес IQ Квартал</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 11</p>
                                <p class="citybut">Пресненская набережная, 10, стр. 2</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/IQ-Quarter_reception.jpg" class="wow fadeIn animated" alt="МФК IQ Квартал — внутренние пространства" title="IQ Quarter (МФК Айкью Квартал)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ IQ Квартал</h3>
                                <p class="citybut">3 здания</p>
                                <p class="citybut">21, 33, 42 этажа</p>
                                <p class="citybut">ГАЛС-Девелопмент</p>
                                <p class="citybut">GBA: 228 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: 137 500 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2012–2016</p>
                                <p class="citybut">45 лифтов</p>
                                <p class="citybut">Офисы 123 192 м<sup>2</sup></p>
                                <p class="citybut">207 апартаментов</p>
                                <p class="citybut">Паркинг 716 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/IQ-Quarter_real-estate.jpg" class="wow fadeIn animated" alt="МФК IQ Квартал — офисы и апартаменты" title="IQ Quarter (МФК Айкью Квартал)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость IQ Квартал</h3>
                                <a class="citybut" href="/iq-quarter/rent/offices" title="Арендовать офисное помещение в МФК IQ-Квартал">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/sale" title="Приобрести офисное помещение в МФК IQ-Квартал">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/house/house-rent-long" title="Арендовать апартаменты в МФК IQ-Квартал">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/sale/apartments" title="Приобрести апартаменты в МФК IQ-Квартал">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в МФК IQ-Квартал">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в МФК IQ-Квартал">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>IQ Квартал</strong> — многофункциональный комплекс класса А на 11-м участке
                                ММДЦ «Москва-Сити» по адресу: Москва, Пресненская набережная, 10, стр. 2.
                                Комплекс объединяет три башни высотой до 169 метров, в которых представлены
                                офисы, апартаменты, торговые помещения и внутренняя инфраструктура.
                                МФК введён в эксплуатацию в 2017 году. Общая площадь комплекса — 228 000 м²,
                                арендопригодная — около 137 500 м².
                            </p>

                            <h3>Три башни IQ Квартала</h3>
                            <p>
                                Комплекс состоит из трёх зданий переменной этажности — 21, 33 и 42 этажа.
                                Башни объединены двухуровневым атриумом с сервисами для резидентов и
                                посетителей. В комплексе работают кафе и рестораны, магазины, банки,
                                фитнес- и бьюти-сервисы, зоны бытового обслуживания.
                            </p>
                            <ul>
                                <li><strong>Офисная башня:</strong> офисы для компаний, которым важны адрес, видовые характеристики и расположение в деловом кластере.</li>
                                <li><strong>Административная башня:</strong> часть комплекса занимают государственные структуры и крупные корпоративные резиденты.</li>
                                <li><strong>Башня с апартаментами:</strong> 207 апартаментов для проживания, представительского размещения и деловых задач.</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                В IQ Квартале можно арендовать или купить офис различной площади — от
                                компактных блоков для небольших команд до помещений для крупных компаний.
                                Встречаются лоты с готовой отделкой, кабинетной планировкой или открытым
                                пространством, а также видовые помещения на верхних этажах.
                            </p>

                            <h3>Апартаменты</h3>
                            <p>
                                Апартаменты в IQ Квартале — формат деловой недвижимости в центре Москвы.
                                Перед покупкой или арендой рекомендуется уточнить назначение конкретного
                                помещения, условия использования, регистрации и состав эксплуатационных
                                платежей.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                В комплексе предусмотрены центральное кондиционирование, контроль доступа
                                и круглосуточный режим работы. Вертикальное сообщение обеспечивают 45 лифтов,
                                включая лифты системы TWIN; подземная часть включает многоуровневый паркинг
                                примерно на 716 машино-мест. Панорамное остекление и высота потолков от
                                3,25 м создают комфортные условия для работы.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                IQ Квартал расположен в центральной части Москва-Сити и имеет прямую связь
                                с ТРЦ «Афимолл Сити». В пешей доступности — станции метро «Международная»,
                                «Выставочная» и «Деловой центр», а также МЦК, МЦД и основные городские
                                магистрали. Рядом расположены башни «Евразия», «Федерация», «ОКО»,
                                «Меркурий», Neva Towers, «Город Столиц» и «Эволюция».
                            </p>

                            <p>Операции с недвижимостью в МФК IQ Квартал:
                                <a href="/iq-quarter/rent/offices" title="Арендовать офис в IQ Квартале">снять офис</a> ·
                                <a href="/sale" title="Купить офис в IQ Квартале">купить офис</a> ·
                                <a href="/house/house-rent-long" title="Арендовать апартаменты в IQ Квартале">снять апартаменты</a> ·
                                <a href="/parking" title="Арендовать машино-место в IQ Квартале">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Афимолл ========== -->
                    <div class="tower-section" id="retail">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="afimoll"><span>Афимолл Сити</span></h2>
                            <p class="gltexth5">Афимолл Сити — торгово-развлекательный центр в центральном ядре Москва-Сити с торговыми помещениями, ресторанами и развлекательной инфраструктурой.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Afimall_building.jpg" class="wow fadeIn animated" alt="Фасад Афимолл Сити" title="Афимолл Сити" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Афимолл Сити</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участки 6–7–8</p>
                                <p class="citybut">Пресненская набережная, 2</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Afimall_reception.jpg" class="wow fadeIn animated" alt="Афимолл Сити — интерьер ТРЦ" title="Афимолл Сити" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Афимолл Сити</h3>
                                <p class="citybut">1 здание</p>
                                <p class="citybut">6 этажей</p>
                                <p class="citybut">AFI Development</p>
                                <p class="citybut">GBA: 283 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: 166 800 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2007–2011</p>
                                <p class="citybut">55 лифтов</p>
                                <p class="citybut">Магазинов: 450+</p>
                                <p class="citybut">Высота: 53 м</p>
                                <p class="citybut">Паркинг: 2 700 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Afimall_real-estate.jpg" class="wow fadeIn animated" alt="Афимолл Сити — ритейл и общественные зоны" title="Афимолл Сити" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Афимолл Сити</h3>
                                <a class="citybut" href="/torgovye-pomesheniya" title="Арендовать торговое помещение в ТРЦ Афимолл Сити">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/torgovye-pomesheniya" title="Приобрести торговое помещение в ТРЦ Афимолл Сити">&rArr; КУПИТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в ТРЦ Афимолл Сити">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в ТРЦ Афимолл Сити">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Афимолл Сити</strong> — торгово-развлекательный центр в составе
                                ММДЦ «Москва-Сити», расположенный в центральном ядре комплекса
                                (участки 6–8) по адресу: Москва, Пресненская набережная, 2. Шесть
                                надземных этажей торговли, ресторанов и развлечений под стеклянным
                                куполом с прямыми выходами из станций метро и подземной связью
                                с башнями комплекса. ТРЦ введён в эксплуатацию в 2011 году. Общая
                                площадь здания — 283 000 м², арендопригодная — около 166 800 м².
                            </p>

                            <h3>Формат ТРЦ</h3>
                            <p>
                                Афимолл Сити — не только торговый центр, но и транзитный узел
                                Москва-Сити: через него проходят пешеходные потоки из метро, из башен
                                и с набережной. Этажи распределены по тематике — от масс-маркета и
                                супермаркета на первых уровнях до детского этажа, кинотеатра и
                                фудкорта на верхних.
                            </p>

                            <h3>Торговые помещения и островки</h3>
                            <p>
                                В Афимолл Сити можно арендовать или купить торговое помещение
                                различной площади — от островков и киосков от 5 м² до линейных
                                магазинов и якорных площадей. Наиболее востребованы лоты с витринными
                                окнами на транзитных маршрутах, помещения рядом с якорными арендаторами
                                и площади на фудкорт-уровне. Условия аренды зависят от этажа, формата
                                и местоположения.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Здание оборудовано приточно-вытяжной вентиляцией, центральным
                                кондиционированием, автоматической системой пожаротушения и
                                дымоудаления. Вертикальное сообщение обеспечивают 55 лифтов и
                                эскалаторы. Собственная подземная парковка на 2 700 машино-мест
                                работает круглосуточно; три въезда — с Пресненской набережной,
                                с 1-го Красногвардейского проезда и с Третьего транспортного кольца.
                                Для арендаторов доступны долгосрочные контракты на машино-места,
                                для посетителей — почасовая парковка.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Афимолл Сити занимает центральное положение в Москва-Сити и является
                                распределительным узлом пешеходных потоков квартала. Выходы станций
                                метро «Деловой центр» организованы непосредственно внутрь ТРЦ.
                                В пешей доступности — станции «Выставочная», «Международная» и
                                «Москва-Сити», МЦК, МЦД, Третье транспортное кольцо и пешеходный
                                мост «Багратион». Через подземные переходы доступны башни
                                «Федерация», «Империя», «Город Столиц», «Эволюция», «Меркурий»,
                                «ОКО», Neva Towers, IQ Квартал и «Евразия».
                            </p>

                            <p>Операции с недвижимостью в ТРЦ Афимолл:
                                <a href="/torgovye-pomesheniya" title="Снять торговое помещение в Афимолле">снять торговое помещение</a> ·
                                <a href="/torgovye-pomesheniya" title="Купить торговое помещение в Афимолле">купить торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в Афимолле">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Башня 2000 ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="bashnya-2000"><span>Башня 2000</span></h2>
                            <p class="gltexth5">Башня 2000 — 34-этажный офисный небоскрёб на правом берегу Москвы-реки, соединённый с основной территорией Москва-Сити пешеходным мостом «Багратион».</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Tower-2000_building.jpg" class="wow fadeIn animated" alt="Башня 2000 — фасад" title="Башня 2000 (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Башня 2000</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЗАО</p>
                                <p class="citybut">район Дорогомилово</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 0</p>
                                <p class="citybut">наб. Тараса Шевченко, 23А</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Tower-2000_reception.jpg" class="wow fadeIn animated" alt="Башня 2000 — внутренние пространства" title="Башня 2000 (Москва-Сити)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Башня 2000</h3>
                                <p class="citybut">1 здание</p>
                                <p class="citybut">34 этажа</p>
                                <p class="citybut">ОАО «Сити»</p>
                                <p class="citybut">GBA: 61 057 м<sup>2</sup></p>
                                <p class="citybut">GLA: 26 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 1996–2001</p>
                                <p class="citybut">10 лифтов Schindler</p>
                                <p class="citybut">Офисы 26 000 м<sup>2</sup></p>
                                <p class="citybut">Высота: 104 м</p>
                                <p class="citybut">Паркинг: 400 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Tower-2000_real-estate.jpg" class="wow fadeIn animated" alt="Башня 2000 — офисы и места общего пользования" title="Башня 2000 (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Башня 2000</h3>
                                <a class="citybut" href="/2000/rent/offices" title="Арендовать офисное помещение в БЦ Башня 2000">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/sale" title="Приобрести офисное помещение в БЦ Башня 2000">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в БЦ Башня 2000">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в БЦ Башня 2000">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Башня 2000</strong> — 34-этажный офисный небоскрёб класса А на нулевом
                                участке ММДЦ «Москва-Сити» по адресу: Москва, набережная Тараса Шевченко, 23А.
                                Это первое здание, введённое в эксплуатацию в составе делового центра (2001 год).
                                Башня расположена на правом берегу Москвы-реки и соединена с основной
                                территорией «Москва-Сити» торгово-пешеходным мостом «Багратион». Общая
                                площадь здания — 61 057 м², арендопригодная — около 26 000 м².
                            </p>

                            <h3>Офисы</h3>
                            <p>
                                В Башне 2000 можно арендовать или купить офис различной площади — от
                                компактных блоков от 30 м² до помещений открытой и смешанной планировки
                                площадью до 3 000 м². Офисы расположены со 2-го по 27-й этаж. На нижних
                                этажах размещены рестораны, кафе, супермаркет, отделение банка и салоны
                                красоты. Встречаются лоты с панорамными окнами на Москва-Сити и
                                Москву-реку, а также блоки с готовой отделкой и кабинетной планировкой.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Здание оборудовано центральной системой кондиционирования,
                                приточно-вытяжной вентиляцией, спринклерной системой пожаротушения,
                                круглосуточной охраной и видеонаблюдением. Вертикальное сообщение
                                обеспечивают 10 лифтов Schindler. Подведены оптоволоконные сети
                                с возможностью подключения альтернативных провайдеров. Высота
                                потолков — 2,7–2,8 м. Подземная парковка рассчитана примерно на
                                400 машино-мест, также имеется наземная парковка. Режим работы
                                здания — круглосуточный, 7 дней в неделю.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня 2000 — единственное здание Москва-Сити на правом берегу
                                Москвы-реки. Через мост «Багратион» пешеходы попадают напрямую
                                в ТРЦ «Афимолл Сити» и к центральному ядру комплекса. Ближайшие
                                станции метро — «Выставочная» и «Деловой центр», а также «Киевская»
                                и «Студенческая». Кутузовский проспект и Третье транспортное кольцо
                                обеспечивают автомобильный доступ со стороны центра и области.
                            </p>

                            <p>Операции с недвижимостью в Башне 2000:
                                <a href="/2000/rent/offices" title="Снять офис в Башне 2000">снять офис</a> ·
                                <a href="/sale" title="Купить офис в Башне 2000">купить офис</a> ·
                                <a href="/parking" title="Арендовать машино-место в Башне 2000">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Башня Евразия ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="evraziya"><span>Башня Евразия</span></h2>
                            <p class="gltexth5">Башня Евразия — 72-этажный многофункциональный небоскрёб на 12-м участке Москва-Сити с офисами класса А, апартаментами и торговой инфраструктурой.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Evrazia_building.jpg" class="wow fadeIn animated" alt="Башня Евразия — фасад" title="Башня Евразия (Eurasia Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Башня Евразия</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 12</p>
                                <p class="citybut">Пресненская набережная, 10, стр. 1</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Evrazia_reception.jpg" class="wow fadeIn animated" alt="Башня Евразия — внутренние пространства" title="Башня Евразия (Eurasia Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Башня Евразия</h3>
                                <p class="citybut">1 здание</p>
                                <p class="citybut">72 этажа</p>
                                <p class="citybut">МосСитиГрупп / ВТБ</p>
                                <p class="citybut">GBA: 207 542 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~129 100 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2005–2014</p>
                                <p class="citybut">39 лифтов</p>
                                <p class="citybut">Офисы 93 878 м<sup>2</sup></p>
                                <p class="citybut">149 апартаментов</p>
                                <p class="citybut">Высота: 309 м</p>
                                <p class="citybut">Паркинг: 953 машино-места</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Evrazia_real-estate.jpg" class="wow fadeIn animated" alt="Башня Евразия — офисы, апартаменты, места общего пользования" title="Башня Евразия (Eurasia Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Башня Евразия</h3>
                                <a class="citybut" href="/arenda" title="Арендовать офисное помещение в БЦ Башня Евразия">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/sale" title="Приобрести офисное помещение в БЦ Башня Евразия">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/house/house-rent-long" title="Арендовать апартаменты в Башне Евразия">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/house" title="Приобрести апартаменты в Башне Евразия">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в Башне Евразия">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в Башне Евразия">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Башня Евразия</strong> — многофункциональный небоскрёб класса А на
                                12-м участке ММДЦ «Москва-Сити» по адресу: Москва, Пресненская набережная,
                                10, стр. 1. Здание высотой 309 метров и общей площадью 207 542 м² введено
                                в эксплуатацию в 2014 году. В башне представлены офисы класса А (3–45 этажи),
                                апартаменты (верхние этажи) и торговая инфраструктура на трёхэтажном
                                стилобате. Арендопригодная площадь — около 129 100 м², из которых
                                93 878 м² занимают офисы, около 26 907 м² — апартаменты и 8 322 м² —
                                торговые помещения.
                            </p>

                            <h3>Офисы</h3>
                            <p>
                                В Башне Евразия можно арендовать или купить офис различной площади —
                                от компактных блоков площадью от 60 м² до офисных этажей от 842 м².
                                Офисы расположены с 3-го по 45-й этаж, площадь этажа — более 2 000 м².
                                Встречаются лоты с панорамными видами на Москва-Сити и Москву-реку,
                                блоки с готовой отделкой, кабинетной планировкой и открытым пространством.
                            </p>

                            <h3>Апартаменты</h3>
                            <p>
                                В Башне Евразия расположены 149 апартаментов общей площадью
                                около 26 907 м². Для жильцов предусмотрен отдельный вход и
                                собственные скоростные лифты, потоки офисных сотрудников и
                                резидентов разделены. Перед покупкой или арендой рекомендуется
                                уточнить назначение конкретного помещения, условия использования,
                                регистрации и состав эксплуатационных платежей.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Здание оборудовано центральным кондиционированием, приточно-вытяжной
                                вентиляцией, спринклерной системой пожаротушения и дымоудаления.
                                Вертикальное сообщение обеспечивают 39 скоростных лифтов с разделением
                                потоков для офисных арендаторов и жителей апартаментов. Подземная
                                часть — 5 уровней, включающих паркинг на 953 машино-места и технические
                                помещения. На трёхэтажном стилобате размещены фитнес-центр, рестораны,
                                кафе, отделения банков и торговые точки.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня Евразия расположена в западной части Москва-Сити на 12-м участке,
                                вблизи Третьего транспортного кольца. В пешей доступности — станции
                                метро «Международная», «Выставочная» и «Деловой центр», а также МЦК,
                                МЦД и основные городские магистрали. Через подземную торговую галерею
                                на уровне минус первого этажа башня связана с «Федерацией», «Меркурием»
                                и «Башней на набережной». Прямой переход в ТРЦ «Афимолл Сити».
                            </p>

                            <p>Операции с недвижимостью в Башне Евразия:
                                <a href="/arenda" title="Снять офис в Башне Евразия">снять офис</a> ·
                                <a href="/sale" title="Купить офис в Башне Евразия">купить офис</a> ·
                                <a href="/house/house-rent-long" title="Снять апартаменты в Башне Евразия">снять апартаменты</a> ·
                                <a href="/parking" title="Арендовать машино-место в Башне Евразия">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Башня на набережной ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="bashnya-na-naberezhnoy"><span>Башня на набережной</span></h2>
                            <p class="gltexth5">Башня на набережной — офисный комплекс Москва-Сити из трёх башен разной этажности в чистом офисном формате класса А.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Naberezhnaya_building.jpg" class="wow fadeIn animated" alt="Башня на набережной — фасад" title="Башня на набережной (Naberezhnaya Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Башня на набережной</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 10</p>
                                <p class="citybut">Пресненская набережная, 10</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Naberezhnaya_reception.jpg" class="wow fadeIn animated" alt="Башня на набережной — внутренние пространства" title="Башня на набережной (Naberezhnaya Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Башня на набережной</h3>
                                <p class="citybut">3 здания</p>
                                <p class="citybut">17, 27, 59 этажей</p>
                                <p class="citybut">ENKA</p>
                                <p class="citybut">GBA: 265 602 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~163 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2003–2007</p>
                                <p class="citybut">45 лифтов</p>
                                <p class="citybut">Офисы ~163 000 м<sup>2</sup></p>
                                <p class="citybut">Высота: 268 м</p>
                                <p class="citybut">Паркинг: 1 295 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Naberezhnaya_real-estate.jpg" class="wow fadeIn animated" alt="Башня на набережной — офисы и места общего пользования" title="Башня на набережной (Naberezhnaya Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Башня на набережной</h3>
                                <a class="citybut" href="/arenda" title="Арендовать офисное помещение в БЦ Башня на набережной">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/sale" title="Приобрести офисное помещение в БЦ Башня на набережной">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в БЦ Башня на набережной">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в БЦ Башня на набережной">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Башня на набережной</strong> — офисный комплекс класса А на 10-м участке
                                ММДЦ «Москва-Сити» по адресу: Москва, Пресненская набережная, 10. Комплекс из
                                трёх башен высотой до 268 метров введён в эксплуатацию в 2004–2007 годах и
                                стал одним из первых полностью заселённых зданий делового центра. Общая
                                площадь комплекса — 265 602 м², арендопригодная — около 163 000 м².
                            </p>

                            <h3>Три башни комплекса</h3>
                            <p>
                                Комплекс состоит из трёх зданий разной этажности — 17, 27 и 61 этаж.
                                Все три башни объединены на уровне минус первого этажа общим торговым
                                холлом с кафе, ресторанами и пунктами обслуживания. На нижних этажах
                                размещены отделения банков, салоны красоты и предприятия бытового
                                обслуживания.
                            </p>
                            <ul>
                                <li><strong>Башня A:</strong> 17 этажей, высота 85 м. Общая площадь — 39 800 м².</li>
                                <li><strong>Башня B:</strong> 27 этажей, высота 127 м. Общая площадь — 53 994 м², арендуемая — 29 200 м².</li>
                                <li><strong>Башня C:</strong> 61 этаж, высота 268 м. Общая площадь — 160 200 м², включая 1 100 м² торговых площадей.</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                В Башне на набережной можно арендовать офис различной площади — от
                                компактных блоков от 115 м² до этажей площадью до 1 361 м². Офисы
                                расположены во всех трёх башнях и предлагаются с готовой отделкой,
                                кабинетной планировкой и открытым пространством. Встречаются видовые
                                лоты в башне C с панорамными окнами на Москва-Сити, Москву-реку и
                                центр столицы. Продажа офисов в комплексе представлена ограниченно —
                                значительная часть помещений выкуплена собственниками.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Здание оборудовано центральным кондиционированием, приточно-вытяжной
                                вентиляцией, спринклерной системой пожаротушения, круглосуточной охраной
                                и видеонаблюдением. Вертикальное сообщение обеспечивают 45 лифтов KONE
                                со скоростью до 8 м/с. Подведены оптоволоконные сети нескольких
                                провайдеров. Высота потолков — около 3 м. Подземная часть: 4 уровня
                                у башен A и B, 5 уровней у башни C — включает паркинг на 1 295
                                машино-мест и технические помещения.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня на набережной расположена в западной части Москва-Сити на 10-м
                                участке, вблизи Третьего транспортного кольца и пересечения Пресненской
                                набережной с 1-м Красногвардейским проездом. В пешей доступности —
                                станции метро «Международная» и «Деловой центр», МЦК, МЦД и основные
                                городские магистрали. Через подземные переходы башня связана с
                                ТРЦ «Афимолл Сити» и центральным ядром комплекса.
                            </p>

                            <p>Операции с недвижимостью в Башне на набережной:
                                <a href="/arenda" title="Снять офис в Башне на набережной">снять офис</a> ·
                                <a href="/sale" title="Купить офис в Башне на набережной">купить офис</a> ·
                                <a href="/parking" title="Арендовать машино-место в Башне на набережной">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Башня ОКО ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="oko"><span>Башня ОКО</span></h2>
                            <p class="gltexth5">МФК ОКО — многофункциональный комплекс класса А+ на 16-м участке Москва-Сити из двух башен: офисной Северной и жилой Южной с апартаментами.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/OKO_buildings.jpg" class="wow fadeIn animated" alt="Башня ОКО — фасад" title="Башня ОКО (OKO Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Башня ОКО</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 16</p>
                                <p class="citybut">1-й Красногвардейский проезд, 21, стр. 1</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/OKO_reception.jpg" class="wow fadeIn animated" alt="Башня ОКО — внутренние пространства" title="Башня ОКО (OKO Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Башня ОКО</h3>
                                <p class="citybut">2 здания</p>
                                <p class="citybut">49 и 85 этажей</p>
                                <p class="citybut">Capital Group</p>
                                <p class="citybut">GBA: 249 600 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~242 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2011–2015</p>
                                <p class="citybut">55 лифтов</p>
                                <p class="citybut">Офисы 122 493 м<sup>2</sup></p>
                                <p class="citybut">Апартаменты 122 507 м<sup>2</sup></p>
                                <p class="citybut">Высота: 354 м</p>
                                <p class="citybut">Паркинг: 3 400 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/OKO_real-estate.jpg" class="wow fadeIn animated" alt="Башня ОКО — офисы, апартаменты, места общего пользования" title="Башня ОКО (OKO Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Башня ОКО</h3>
                                <a class="citybut" href="/oko/rent/offices" title="Арендовать офисное помещение в БЦ Башня ОКО">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/oko/sale/offices" title="Приобрести офисное помещение в БЦ Башня ОКО">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/oko/rent/apartments" title="Арендовать апартаменты в Башне ОКО">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/oko/sale/apartments" title="Приобрести апартаменты в Башне ОКО">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в Башне ОКО">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в Башне ОКО">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Башня ОКО</strong> («объединённые кристаллом основания») — многофункциональный
                                комплекс класса А+ на 16-м участке ММДЦ «Москва-Сити» по адресу: Москва, 
                                1-й Красногвардейский проезд, 21, стр. 1. Комплекс введён в эксплуатацию
                                в 2015 году и состоит из двух башен, объединённых шестиэтажным стилобатом
                                в форме многогранного кристалла. Общая площадь комплекса — 249 600 м²,
                                из которых 122 493 м² занимают офисы, 122 507 м² — апартаменты и около
                                11 325 м² — торговые помещения.
                            </p>

                            <h3>Две башни комплекса</h3>
                            <p>
                                Комплекс состоит из двух зданий разной этажности и назначения,
                                объединённых общим стилобатом с торговой галереей, ресторанами
                                и сервисными службами. Потоки офисных арендаторов и жителей
                                апартаментов разделены.
                            </p>
                            <ul>
                                <li><strong>Северная башня (офисная):</strong> 49 этажей, высота 245 м. Офисный формат класса А+ с арендной площадью около 110 000 м². Офисные лоты — от 47 до 205 м² с потолками 3,25 м и панорамным остеклением. Нижние 6 этажей входят в состав единого стилобата.</li>
                                <li><strong>Южная башня (жилая):</strong> 85 этажей, высота 354 м. В башне расположены апартаменты площадью от 42,5 до 460 м².</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                В Башне ОКО можно арендовать или купить офис различной площади — от
                                компактных блоков от 47 м² до этажей. Офисы расположены в Северной
                                башне с 1-го по 49-й этаж (включая стилобат 1-6 этаж). Встречаются лоты с панорамными видами на
                                Москву-реку, Парк Победы и Москва-Сити, а также блоки с готовой
                                отделкой, кабинетной планировкой и открытым пространством.
                                Электрическая мощность — 75 Вт/м², высота потолков — 3,25 м.
                            </p>

                            <h3>Апартаменты</h3>
                            <p>
                                В Южной башне расположены апартаменты общей площадью 122 507 м².
                                Площади и форматы варьируются — от компактных лотов до просторных
                                резиденций на верхних этажах. Для жителей предусмотрен отдельный
                                вход и лифты, консьерж-сервис 24/7, фитнес-клуб с бассейном и SPA,
                                теннисные корты, частный кинозал, конференц-залы и room-service.
                                Перед покупкой или арендой рекомендуется уточнить назначение
                                конкретного помещения, условия использования, регистрации и состав
                                эксплуатационных платежей.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Комплекс оборудован системами воздухоподготовки с многоступенчатой
                                очисткой, центральным кондиционированием, приточно-вытяжной
                                вентиляцией, спринклерной системой пожаротушения и противодымной
                                системой. Вертикальное сообщение обеспечивают 55 лифтов с разделением
                                потоков для офисных арендаторов и жителей. Подземная часть —
                                5 уровней, наземный паркинг — 14 этажей; суммарная вместимость —
                                3 400 машино-мест.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня ОКО расположена в южной части Москва-Сити на 16-м участке,
                                на первой линии 1-го Красногвардейского проезда. В пешей доступности —
                                станции метро «Международная» и «Москва-Сити», МЦК, МЦД и Третье
                                транспортное кольцо. Через подземные переходы башня связана с ТРЦ
                                «Афимолл Сити» и центральным ядром комплекса.
                            </p>

                            <p>Операции с недвижимостью в Башне ОКО:
                                <a href="/oko/rent/offices" title="Снять офис в Башне ОКО">снять офис</a> ·
                                <a href="/oko/sale/offices" title="Купить офис в Башне ОКО">купить офис</a> ·
                                <a href="/oko/rent/apartments" title="Снять апартаменты в Башне ОКО">снять апартаменты</a> ·
                                <a href="/oko/sale/apartments" title="Купить апартаменты в Башне ОКО">купить апартаменты</a> ·
                                <a href="/parking" title="Арендовать машино-место в Башне ОКО">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Башня Федерация ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="federatsiya"><span>Башня Федерация</span></h2>
                            <p class="gltexth5">МФК «Башня Федерация» — комплекс Москва-Сити на участках 13–14 из двух башен — «Восток» (97 этажей) и «Запад» (63 этажа) — с офисами и апартаментами.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Federation_building.jpg" class="wow fadeIn animated" alt="Башня Федерация — фасад" title="Башня Федерация (Federation Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Башня Федерация</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участки 13–14</p>
                                <p class="citybut">Пресненская набережная, 12</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Federation_reception.jpg" class="wow fadeIn animated" alt="Башня Федерация — внутренние пространства" title="Башня Федерация (Federation Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Башня Федерация</h3>
                                <p class="citybut">2 здания</p>
                                <p class="citybut">63 и 97 этажей</p>
                                <p class="citybut">ЗПИФ «БФ» / AEON</p>
                                <p class="citybut">GBA: 443 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~357 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2003–2017</p>
                                <p class="citybut">67 лифтов</p>
                                <p class="citybut">Офисы 226 000 м<sup>2</sup></p>
                                <p class="citybut">Апартаменты 75 700 м<sup>2</sup></p>
                                <p class="citybut">Паркинг: 1 500 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Federation_real-estate.jpg" class="wow fadeIn animated" alt="Башня Федерация — офисы, апартаменты, места общего пользования" title="Башня Федерация (Federation Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Башня Федерация</h3>
                                <a class="citybut" href="/federation/rent/offices" title="Арендовать офисное помещение в БЦ Башня Федерация">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/federation/sale/offices" title="Приобрести офисное помещение в БЦ Башня Федерация">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/federation/rent/apartments" title="Арендовать апартаменты в Башне Федерация">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/federation/sale/apartments" title="Приобрести апартаменты в Башне Федерация">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в Башне Федерация">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в Башне Федерация">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Башня Федерация</strong> — комплекс ММДЦ «Москва-Сити» на участках 13–14
                                по адресу: Москва, Пресненская набережная, 12. Комплекс состоит из двух
                                башен — «Запад» (63 этажа, 242 м) и «Восток» (97 этажей, 374 м), объединённых
                                шестиэтажным стилобатом. Общая площадь комплекса — 443 000 м²,
                                арендопригодная — около 357 000 м². Строительство велось с 2003 по 2017 год.
                            </p>

                            <h3>Две башни комплекса</h3>
                            <p>
                                Башни «Запад» и «Восток» имеют разную функциональную нагрузку и разделены
                                потоками посетителей. В стилобатной части расположены торговые галереи,
                                рестораны, сервисные службы и входные группы.
                            </p>
                            <ul>
                                <li><strong>Башня «Запад»:</strong> 63 этажа, высота 242 м. Офисный блок класса А+ с панорамным остеклением и видами на центр Москвы.</li>
                                <li><strong>Башня «Восток»:</strong> 97 этажей, высота 374 м. Нижние и средние этажи — офисы, верхние этажи — апартаменты. На 89-м этаже расположена смотровая площадка PANORAMA360.</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                В Башне Федерация можно арендовать или купить офис в обеих башнях —
                                преимущественно в «Западе» и нижних/средних этажах «Востока». Площади
                                лотов — от 100 м² до этажей. Высота потолков — от 3,5 до 4,1 м,
                                панорамное остекление, шаг колонн — 9 м. Электрическая мощность —
                                100–120 Вт/м². Встречаются видовые блоки с обзором Москва-Сити,
                                Москвы-реки и центра столицы.
                            </p>

                            <h3>Апартаменты</h3>
                            <p>
                                Апартаменты расположены в башне «Восток», начиная с 69-го этажа.
                                Площади — от 47 до 1 040 м², форматы — от компактных лотов до
                                пентхаусов с террасами. Для резидентов предусмотрен отдельный
                                вход и лифты, консьерж-сервис 24/7, доступ к инфраструктуре
                                стилобата. Перед покупкой или арендой рекомендуется уточнить
                                назначение помещения, условия регистрации и состав эксплуатационных
                                платежей.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Комплекс оснащён системами центрального кондиционирования,
                                приточно-вытяжной вентиляции с многоступенчатой фильтрацией,
                                спринклерного пожаротушения и дымоудаления. Вертикальное сообщение —
                                67 лифтов, включая высокоскоростные кабины. Подземный паркинг —
                                на 1 500 машино-мест, круглосуточный режим работы, контроль доступа,
                                видеонаблюдение. Высота потолков в офисах — до 4,1 м, в апартаментах —
                                от 3,6 м.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня Федерация расположена в центральной части Москва-Сити на первой
                                линии Пресненской набережной. В пешей доступности — станции метро
                                «Деловой центр», «Выставочная», «Международная», МЦК и МЦД. Через
                                подземные переходы комплекс связан с ТРЦ «Афимолл Сити», мостом
                                «Багратион» и другими башнями Сити. Автомобильные подъезды —
                                с Пресненской набережной и 1-го Красногвардейского проезда.
                            </p>

                            <p>Операции с недвижимостью в Башне Федерация:
                                <a href="/federation/rent/offices" title="Снять офис в Башне Федерация">снять офис</a> ·
                                <a href="/federation/sale/offices" title="Купить офис в Башне Федерация">купить офис</a> ·
                                <a href="/federation/rent/apartments" title="Снять апартаменты в Башне Федерация">снять апартаменты</a> ·
                                <a href="/federation/sale/apartments" title="Купить апартаменты в Башне Федерация">купить апартаменты</a> ·
                                <a href="/parking" title="Арендовать машино-место в Башне Федерация">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Город Столиц ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="gorod-stolits"><span>МФК «Город Столиц»</span></h2>
                            <p class="gltexth5">МФК «Город Столиц» — комплекс Москва-Сити на участке 9 из двух башен — «Москва» (76 этажей) и «Санкт-Петербург» (65 этажей) — с офисами, апартаментами и торговой галереей.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Gorod-Stolits_building.jpg" class="wow fadeIn animated" alt="Город Столиц — фасад" title="Город Столиц (Gorod Stolits)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Город Столиц</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 9</p>
                                <p class="citybut">Пресненская набережная, 8, стр. 1</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Gorod-Stolits_reception.jpg" class="wow fadeIn animated" alt="Город Столиц — внутренние пространства" title="Город Столиц (Gorod Stolits)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Город Столиц</h3>
                                <p class="citybut">2 здания</p>
                                <p class="citybut">65 и 76 этажей</p>
                                <p class="citybut">Capital Group</p>
                                <p class="citybut">GBA: 288 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~220 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2003–2009</p>
                                <p class="citybut">55 лифтов</p>
                                <p class="citybut">Офисы: 100 000 м<sup>2</sup></p>
                                <p class="citybut">Апартаменты: 101 440 м<sup>2</sup></p>
                                <p class="citybut">Высота: 302 м</p>
                                <p class="citybut">Паркинг: 2 100 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Gorod-Stolits_real-estate.jpg" class="wow fadeIn animated" alt="Город Столиц — типы недвижимости" title="Город Столиц (Gorod Stolits)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Город Столиц</h3>
                                <a class="citybut" href="/gorod-stolic/rent/offices" title="Арендовать офис в МФК Город Столиц">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/gorod-stolic/sale/offices" title="Приобрести офис в МФК Город Столиц">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/gorod-stolic/rent/apartments" title="Арендовать апартаменты в Городе Столиц">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/gorod-stolic/sale/apartments" title="Приобрести апартаменты в Городе Столиц">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в Городе Столиц">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в Городе Столиц">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>МФК «Город Столиц»</strong> — один из первых масштабных проектов
                                ММДЦ «Москва-Сити» на участке 9 по адресу: Москва, Пресненская набережная,
                                8, стр. 1. Комплекс состоит из двух башен — «Москва» (76 этажей, 302 м)
                                и «Санкт-Петербург» (65 этажей, 257 м), объединённых 17-этажным
                                стилобатом. Общая площадь — 288 000 м², арендопригодная — примерно
                                220 000 м². Строительство велось с 2003 по 2009 год. Застройщик —
                                Capital Group.
                            </p>

                            <h3>Две башни комплекса</h3>
                            <p>
                                Башни имеют разную функциональную нагрузку, но объединены общей
                                инфраструктурой в стилобатной части — торговой галереей, кафе,
                                ресторанами, сервисными службами и зонами ожидания. Потоки офисных
                                арендаторов и жителей апартаментов разделены.
                            </p>
                            <ul>
                                <li><strong>Башня «Москва»:</strong> 76 этажей, высота 302 м. В башне расположены офисы и апартаменты на верхних этажах с 19 по 73 + 3 верхних, технических этажа.</li>
                                <li><strong>Башня «Санкт-Петербург»:</strong> 65 этажей, высота 257 м. Преимущественно апартаменты и сервисные помещения; часть этажей используется под представительские офисы и шоурумы.</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                В «Городе Столиц» можно арендовать или купить офис преимущественно
                                в башне «Москва» и в стилобатной части. Площади лотов — от 60 м²
                                до нескольких тысяч квадратных метров. Высота потолков — 3,3–3,6 м,
                                панорамное остекление, шаг колонн — 8–9 м. Электрическая мощность —
                                70–100 Вт/м². Встречаются видовые блоки на средних и верхних этажах
                                с обзором Москва-Сити и центра столицы.
                            </p>

                            <h3>Апартаменты</h3>
                            <p>
                                Апартаменты расположены в обеих башнях: в «Москве» — преимущественно
                                на верхних этажах, в «Санкт-Петербурге» — с 45-го этажа и выше.
                                Площади — от 55 до 350 м², форматы — от компактных лотов до
                                многокомнатных резиденций. Для резидентов предусмотрен отдельный
                                вход и лифты, консьерж-сервис 24/7, доступ к инфраструктуре
                                стилобата, фитнес-центру и зонам отдыха. Перед покупкой или
                                арендой рекомендуется уточнить назначение помещения, условия
                                регистрации и состав эксплуатационных платежей.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Комплекс оснащён системами центрального кондиционирования,
                                приточно-вытяжной вентиляции, спринклерного пожаротушения,
                                дымоудаления и резервного электроснабжения. Вертикальное сообщение —
                                55 лифтов, включая отдельные группы для офисных арендаторов и
                                резидентов. Подземный паркинг — на 2 100 машино-мест, круглосуточный
                                режим работы, контроль доступа, видеонаблюдение. Высота потолков
                                в офисах — 3,3–3,6 м, в апартаментах — от 3,4 м.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                «Город Столиц» расположен в центральной части Москва-Сити на первой
                                линии Пресненской набережной. В пешей доступности — станции метро
                                «Деловой центр», «Выставочная», «Международная», МЦК и МЦД. Через
                                подземные переходы комплекс связан с ТРЦ «Афимолл Сити», мостом
                                «Багратион» и другими башнями Сити. Автомобильные подъезды —
                                с Пресненской набережной и 1-го Красногвардейского проезда.
                            </p>

                            <p>Операции с недвижимостью в Городе Столиц:
                                <a href="/gorod-stolic/rent/offices" title="Снять офис в Городе Столиц">снять офис</a> ·
                                <a href="/gorod-stolic/sale/offices" title="Купить офис в Городе Столиц">купить офис</a> ·
                                <a href="/gorod-stolic/rent/apartments" title="Снять апартаменты в Городе Столиц">снять апартаменты</a> ·
                                <a href="/gorod-stolic/sale/apartments" title="Купить апартаменты в Городе Столиц">купить апартаменты</a> ·
                                <a href="/parking" title="Арендовать машино-место в Городе Столиц">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Башня Эволюция ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="evolyutsiya"><span>Башня Эволюция</span></h2>
                            <p class="gltexth5">Башня Эволюция — 54-этажный небоскрёб с узнаваемым спиральным силуэтом в составе ММДЦ «Москва-Сити» с офисами и торговой галереей.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Evolution_building.jpg" class="wow fadeIn animated" alt="Башня Эволюция — фасад" title="Башня Эволюция (Evolution Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Башня Эволюция</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 3</p>
                                <p class="citybut">Пресненская набережная, 4, стр. 2</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Evolution_reception.jpg" class="wow fadeIn animated" alt="Башня Эволюция — внутренние пространства" title="Башня Эволюция (Evolution Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Башня Эволюция</h3>
                                <p class="citybut">1 здание</p>
                                <p class="citybut">54 этажа</p>
                                <p class="citybut">Горпроект / девелопер: Транснефть</p>
                                <p class="citybut">GBA: 154 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~96 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2011–2015</p>
                                <p class="citybut">22 лифта</p>
                                <p class="citybut">Офисы ~96 000 м<sup>2</sup></p>
                                <p class="citybut">Высота: 255 м</p>
                                <p class="citybut">Паркинг: 1 292 машино-места</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Evolution_real-estate.jpg" class="wow fadeIn animated" alt="Башня Эволюция — офисы, стилобат и общественные пространства" title="Башня Эволюция (Evolution Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Башня Эволюция</h3>
                                <a class="citybut" href="/arenda" title="Арендовать офисное помещение в Башне Эволюция">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/torgovye-pomescheniya" title="Арендовать торговое помещение в стилобате Башни Эволюция">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в Башне Эволюция">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Башня Эволюция</strong> — многофункциональный небоскрёб класса А
                                на 3-м участке ММДЦ «Москва-Сити» по адресу: Москва, Пресненская набережная,
                                4, стр. 2. Здание высотой 255 метров и общей площадью 154 000 м² введено
                                в эксплуатацию в 2015 году. Отличительная особенность — спиральная форма
                                фасада: каждый этаж смещён относительно предыдущего на 3°, что создаёт
                                эффект закрученной ленты.
                            </p>

                            <h3>Офисы</h3>
                            <p>
                                В Башне Эволюция можно арендовать или купить офис различной площади —
                                от небольших блоков от 60 м² до этажей. Планировки — кабинетные,
                                смешанные и open space. Встречаются видовые лоты с панорамным
                                остеклением и обзором на «Афимолл Сити», набережную и центр города.
                            </p>

                            <h3>Торговая галерея и общественные пространства</h3>
                            <p>
                                Трёхэтажный стилобат объединяет торговую галерею, пешеходные связи
                                с соседними объектами и общественные зоны. Здесь размещаются магазины,
                                кафе и рестораны, сервисные службы, а также входные группы с лобби.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Башня оснащена системами центрального кондиционирования,
                                приточно-вытяжной вентиляции, спринклерного пожаротушения и
                                дымоудаления. Вертикальное сообщение обеспечивают 22 скоростных
                                лифта. В подземной части — многоуровневый паркинг на 1 292 машино-места.
                                Высота потолков в офисах — от 3,6 м. Режим работы здания —
                                круглосуточный, действует система контроля доступа и видеонаблюдения.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня Эволюция расположена в центральной части «Москва-Сити»,
                                вблизи «Афимолл Сити» и пешеходного моста «Багратион».
                                В пешей доступности — станции метро «Деловой центр», «Выставочная»
                                и «Международная», МЦК и МЦД. Комплекс связан подземными переходами
                                с соседними башнями.
                            </p>

                            <p>Операции с недвижимостью в Башне Эволюция:
                                <a href="/arenda" title="Снять офис в Башне Эволюция">снять офис</a> ·
                                <a href="/torgovye-pomescheniya" title="Снять торговое помещение в Башне Эволюция">снять торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в Башне Эволюция">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">



                    <!-- ========== Деловой комплекс Империя ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="empire"><span>Деловой комплекс «Империя»</span></h2>
                            <p class="gltexth5">Деловой комплекс «Империя» — 60-этажная башня Москва-Сити на участке 4 с офисами класса А, апартаментами, торговыми помещениями и сервисной инфраструктурой.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Empire_building.jpg" class="wow fadeIn animated" alt="Деловой комплекс Империя — фасад" title="Деловой комплекс Империя (Empire Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес ДК Империя</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 4</p>
                                <p class="citybut">Пресненская набережная, 6, стр. 2</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Empire_reception.jpg" class="wow fadeIn animated" alt="Деловой комплекс Империя — внутренние пространства" title="Деловой комплекс Империя (Empire Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ ДК Империя</h3>
                                <p class="citybut">1 здание</p>
                                <p class="citybut">60 этажей</p>
                                <p class="citybut">УК «СИТИ»</p>
                                <p class="citybut">Архитектор: NBBJ</p>
                                <p class="citybut">GBA: 203 191 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2006–2011</p>
                                <p class="citybut">30 лифтов KONE</p>
                                <p class="citybut">Офисы: 121 497 м<sup>2</sup></p>
                                <p class="citybut">Апартаменты: 45 377 м<sup>2</sup></p>
                                <p class="citybut">Высота: 239 м</p>
                                <p class="citybut">Паркинг: 218 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Empire_real-estate.jpg" class="wow fadeIn animated" alt="Деловой комплекс Империя — офисы и апартаменты" title="Деловой комплекс Империя (Empire Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость ДК Империя</h3>
                                <a class="citybut" href="/imperia/rent/offices" title="Арендовать офис в деловом комплексе Империя">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/imperia/sale/offices" title="Приобрести офис в деловом комплексе Империя">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/house/house-rent-long" title="Арендовать апартаменты в деловом комплексе Империя">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/house/house-sale" title="Приобрести апартаменты в деловом комплексе Империя">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в деловом комплексе Империя">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в деловом комплексе Империя">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Деловой комплекс «Империя»</strong> — многофункциональная
                                60-этажная башня в ММДЦ «Москва-Сити» на участке 4 по адресу: Москва,
                                Пресненская набережная, 6, стр. 2. Здание высотой 239 м объединяет офисы,
                                апартаменты, коммерческие площади и сервисную инфраструктуру. Общая площадь
                                комплекса — 203 191 м². Башня спроектирована международным архитектурным
                                бюро NBBJ и введена в эксплуатацию в 2011 году.
                            </p>

                            <h3>Формат комплекса</h3>
                            <p>
                                «Империя» выполнена в стиле хай-тек: ключевой элемент архитектуры —
                                наклонный стеклянный объём с эллиптическим силуэтом. В комплексе
                                предусмотрены отдельные входные группы и лифтовые зоны для разных
                                категорий пользователей, что помогает разделять потоки сотрудников,
                                резидентов и посетителей.
                            </p>
                            <ul>
                                <li><strong>Офисная часть:</strong> офисы класса А расположены преимущественно на 4–41 этажах; доступны помещения с кабинетной, открытой и смешанной планировкой.</li>
                                <li><strong>Апартаменты:</strong> жилые пространства расположены на верхних этажах комплекса (43-59 этаж); представлены форматы для проживания, представительского размещения и инвестиций. На некоторых верхних этажах ряд апартаментов используется как офисы, так, например, этаж 51 целиком используется как офисный со сдачей в аренду по блокам.</li>
                                <li><strong>Коммерческие площади:</strong> в здании и его общественных зонах работают сервисы, кафе, магазины и другие объекты инфраструктуры.</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                Офисные помещения в «Империи» занимают около 121 497 м². В аренду и
                                продажу предлагаются блоки площадью от компактных офисов до крупных
                                этажей для штаб-квартир. Типовая площадь этажа составляет около 3 000 м²,
                                высота потолков — от 3,3 до 3,45 м, шаг колонн — от 7,2 до 8,1 м.
                                Панорамное остекление открывает виды на Москву-реку, центр города и
                                деловой квартал Москва-Сити.
                            </p>

                            <h3>Апартаменты</h3>
                            <p>
                                Апартаменты в комплексе занимают около 45 377 м² и расположены
                                преимущественно на верхних этажах. Встречаются лоты различной площади —
                                от компактных форматов до просторных резиденций и пентхаусов. Резидентам
                                доступны отдельные входные группы, круглосуточный сервис и инфраструктура
                                Москва-Сити. Перед покупкой или арендой рекомендуется уточнить назначение
                                конкретного помещения, условия регистрации и состав эксплуатационных платежей.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Комплекс оснащён центральным кондиционированием, приточно-вытяжной
                                вентиляцией, системами пожаротушения и дымоудаления, контролем доступа
                                и круглосуточным видеонаблюдением. Вертикальное сообщение обеспечивают
                                30 лифтов KONE со скоростью до 7 м/с. В комплексе предусмотрены три
                                уровня подземной парковки на 218 машино-мест; также доступны гостевые
                                и долгосрочные парковочные решения в деловом квартале.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Деловой комплекс «Империя» расположен на Пресненской набережной,
                                в центральной части Москва-Сити, рядом с ТРЦ «Афимолл Сити» и
                                набережной Москвы-реки. Станция метро «Деловой центр» находится
                                в нескольких минутах пешком и связана с комплексом подземным переходом.
                                Рядом также расположены станции «Выставочная», «Международная», МЦК
                                и МЦД. Автомобильный доступ обеспечивается с Пресненской набережной,
                                1-го Красногвардейского проезда и Третьего транспортного кольца.
                            </p>

                            <p>Операции с недвижимостью в ДК Империя:
                                <a href="/imperia/rent/offices" title="Снять офис в ДК Империя">снять офис</a> ·
                                <a href="/imperia/sale/offices" title="Купить офис в ДК Империя">купить офис</a> ·
                                <a href="/house/house-rent-long" title="Снять апартаменты в ДК Империя">снять апартаменты</a> ·
                                <a href="/house/house-sale" title="Купить апартаменты в ДК Империя">купить апартаменты</a> ·
                                <a href="/parking" title="Арендовать машино-место в ДК Империя">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">



                    <!-- ========== Башня Меркурий Сити ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="mercury-city"><span>Башня Меркурий Сити</span></h2>
                            <p class="gltexth5">Башня Меркурий Сити — 75-этажный многофункциональный небоскрёб на 14-м участке Москва-Сити с офисами, апартаментами и торгово-сервисной инфраструктурой.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Mercury_building.jpg" class="wow fadeIn animated" alt="Башня Меркурий Сити — фасад" title="Башня Меркурий Сити (Mercury City Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Башня Меркурий Сити</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 14</p>
                                <p class="citybut">1-й Красногвардейский проезд, 15</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Mercury_reception.jpg" class="wow fadeIn animated" alt="Башня Меркурий Сити — внутренние пространства" title="Башня Меркурий Сити (Mercury City Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Башня Меркурий Сити</h3>
                                <p class="citybut">75 этажей (+ 5 подземных)</p>
                                <p class="citybut">Меркурий Девелопмент</p>
                                <p class="citybut">GBA: 173 960 м<sup>2</sup></p>
                                <p class="citybut">GLA: 143 181 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2005–2014</p>
                                <p class="citybut">29 лифтов</p>
                                <p class="citybut">Офисы: этажи 4–39</p>
                                <p class="citybut">Апартаменты: 42–75 этажи</p>
                                <p class="citybut">Высота: 338,8 м</p>
                                <p class="citybut">Паркинг: 437 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Mercury_real-estate.jpg" class="wow fadeIn animated" alt="Башня Меркурий Сити — офисы, апартаменты, общественные зоны" title="Башня Меркурий Сити (Mercury City Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Меркурий Сити</h3>
                                <a class="citybut" href="/mercury/rent/offices" title="Арендовать офис в Башне Меркурий Сити">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/sale" title="Приобрести офис в Башне Меркурий Сити">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/mercury/rent/apartments" title="Арендовать апартаменты в Башне Меркурий Сити">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/mercury/sale/apartments" title="Приобрести апартаменты в Башне Меркурий Сити">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/torgovye-pomescheniya" title="Арендовать торговое помещение в Башне Меркурий Сити">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в Башне Меркурий Сити">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Башня Меркурий Сити</strong> — небоскрёб с характерным
                                бронзово-тонированным остеклением. Расположена на участке 14
                                по адресу: Москва, 1-й Красногвардейский проезд, 15. Высота здания
                                до крыши — 338,8 м, общая этажность — 75 надземных и 5 подземных
                                уровней. Общая площадь — 173 960 м², введена в эксплуатацию в 2014 году.
                            </p>

                            <h3>Офисы класса А+</h3>
                            <p>
                                Офисная зона занимает этажи с 4 по 39. Здесь представлены блоки
                                под кабинетную планировку, open space и готовые офисы с отделкой.
                                Встречаются видовые лоты с панорамным обзором на центр города
                                и набережную. 
                            </p>

                            <h3>Апартаменты и клубная инфраструктура</h3>
                            <p>
                                С 42-го этажа начинаются апартаменты, включая пентхаусы на верхних
                                уровнях. Жилая зона имеет отдельный вход и консьерж-службу. На 42-м
                                этаже расположена клубная зона для резидентов: лаунж, сигарная
                                комната, тренажёрный зал и спа-зона. На 40-м этаже находится
                                event-площадка Mercury Space (975 м²) для конференций, приёмов
                                и частных мероприятий.
                            </p>

                            <h3>Торговая и сервисная инфраструктура</h3>
                            <p>
                                На нижних уровнях (включая −1, 1–3 этажи) размещены магазины,
                                кафе, рестораны, фитнес-клуб с 25-метровым бассейном. Башня
                                соединена крытым переходом с ТРЦ «Афимолл Сити».
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Башня спроектирована с повышенными требованиями к устойчивости
                                (два независимых железобетонных каркаса) и энергоэффективности.
                                Установлены 29 лифтов, включая 10 лифтов системы Twin (две кабины
                                в одной шахте). Высота потолков в офисах — от 3,6 м. Подземный
                                паркинг рассчитан на 437 машино-мест, работает круглосуточно.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня находится в центральной части «Москва-Сити» и связана
                                крытым переходом с «Афимолл Сити». В пешей доступности — станции
                                метро «Деловой центр», «Выставочная», МЦК и МЦД. Рядом расположены
                                башни «Эволюция», «Федерация», «ОКО» и «Евразия». Автомобильный
                                доступ — с 1-го Красногвардейского проезда, Третьего транспортного
                                кольца и Пресненской набережной.
                            </p>

                            <p>Операции с недвижимостью в Башне Меркурий Сити:
                                <a href="/mercury/rent/offices" title="Снять офис в Башне Меркурий Сити">снять офис</a> ·
                                <a href="/sale" title="Купить офис в Башне Меркурий Сити">купить офис</a> ·
                                <a href="/mercury/rent/apartments" title="Снять апартаменты в Башне Меркурий Сити">снять апартаменты</a> ·
                                <a href="/mercury/sale/apartments" title="Купить апартаменты в Башне Меркурий Сити">купить апартаменты</a> ·
                                <a href="/torgovye-pomescheniya" title="Снять торговое помещение в Башне Меркурий Сити">снять торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в Башне Меркурий Сити">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Северная башня ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="severnaya"><span>БЦ Северная башня</span></h2>
                            <p class="gltexth5">Северная башня — 27-этажный офисный небоскрёб класса А на участке 19 ММДЦ «Москва-Сити» с 18-этажным атриумом под стеклянным куполом.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Severnaya_building.jpg" class="wow fadeIn animated" alt="Северная башня — фасад" title="Северная башня (North Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес БЦ Северная башня</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 19</p>
                                <p class="citybut">ул. Тестовская, д. 10</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Severnaya_reception.jpg" class="wow fadeIn animated" alt="Северная башня — атриум" title="Северная башня (North Tower)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Северная башня</h3>
                                <p class="citybut">27 этажей</p>
                                <p class="citybut">Strabag SE</p>
                                <p class="citybut">GBA: 135 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~76 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2003–2008</p>
                                <p class="citybut">Высота до крыши: 108 м</p>
                                <p class="citybut">Атриум: 18 этажей</p>
                                <p class="citybut">Паркинг: 688 машино-мест</p>
                                <p class="citybut">Лифты: 23 + 5 грузовых</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Severnaya_real-estate.jpg" class="wow fadeIn animated" alt="Северная башня — офисы, атриум и инфраструктура" title="Северная башня (North Tower)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Северная башня</h3>
                                <a class="citybut" href="/severnaya-bashnya/rent/offices" title="Арендовать офисное помещение в Северной башне">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/torgovye-pomescheniya" title="Арендовать торговое/сервисное помещение в Северной башне">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в Северной башне">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в Северной башне">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Северная башня</strong> — офисный комплекс класса А на участке 19
                                «Москва-Сити» по адресу: Москва, ул. Тестовская, д. 10. Здание высотой
                                108 метров и общей площадью 135 000 м² введено в эксплуатацию в 2008 году.
                                Проект реализован при участии австрийского концерна Strabag SE.
                                Главная архитектурная доминанта — 18-этажный атриум со стеклянным
                                куполом, обеспечивающий естественное освещение офисных пространств.
                            </p>

                            <h3>Офисы класса А</h3>
                            <p>
                                В Северной башне представлены офисные блоки различной площади
                                и планировок: кабинетные, смешанные и open space. Благодаря
                                атриуму и панорамному остеклению многие помещения отличаются
                                высокой освещённостью и видовыми характеристиками.
                            </p>

                            <h3>Инфраструктура и общественные пространства</h3>
                            <p>
                                На нижних уровнях и в зоне атриума расположены рестораны и кафе,
                                фитнес-клуб, медицинские и бытовые сервисы, а также концертный
                                зал для деловых и культурных мероприятий.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Северная башня оснащена системами центрального кондиционирования,
                                приточно-вытяжной вентиляции, автоматической диспетчеризации,
                                пожарной безопасности и контроля доступа. Подземный и наземный
                                паркинг рассчитан на 688 машино-мест, работает круглосуточно.
                                Режим эксплуатации здания — 24/7.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Башня расположена в удобной части «Москва-Сити» с прямым доступом
                                к основным транспортным артериям: Третьему транспортному кольцу,
                                Кутузовскому проспекту и Новому Арбату. В пешей доступности —
                                станции метро «Деловой центр» и «Международная», МЦК и МЦД.
                                Рядом находятся башни «Город Столиц», «Империя», «Эволюция» и «ОКО».
                            </p>

                            <p>Операции с недвижимостью в Северной башне:
                                <a href="/severnaya-bashnya/rent/offices" title="Снять офис в Северной башне">снять офис</a> ·
                                <a href="/torgovye-pomescheniya" title="Снять торговое помещение в Северной башне">снять торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в Северной башне">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Neva Towers ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="neva-towers"><span>Neva Towers</span></h2>
                            <p class="gltexth5">МФК Neva Towers — многофункциональный комплекс класса А+ на участках 17–18 Москва-Сити из двух башен с офисами, апартаментами и торговой галереей.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/Neva_building.jpg" class="wow fadeIn animated" alt="Neva Towers — фасад" title="Neva Towers (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Neva Towers</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участки 17–18</p>
                                <p class="citybut">1-й Красногвардейский проезд, 22, стр. 1</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Neva_reception.jpg" class="wow fadeIn animated" alt="Neva Towers — внутренние пространства" title="Neva Towers (Москва-Сити)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Neva Towers</h3>
                                <p class="citybut">2 здания</p>
                                <p class="citybut">68 и 79 этажей</p>
                                <p class="citybut">MR Group / Sminex</p>
                                <p class="citybut">GBA: 357 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~259 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2015–2021</p>
                                <p class="citybut">42 лифта</p>
                                <p class="citybut">Офисы ~60 000 м<sup>2</sup></p>
                                <p class="citybut">Апартаменты ~154 000 м<sup>2</sup></p>
                                <p class="citybut">Высота: 345 м</p>
                                <p class="citybut">Паркинг: 2 040 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/Neva_real-estate.jpg" class="wow fadeIn animated" alt="Neva Towers — офисы, апартаменты, места общего пользования" title="Neva Towers (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Neva Towers</h3>
                                <a class="citybut" href="/neva/rent/offices" title="Арендовать офисное помещение в МФК Neva Towers">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/neva/sale/offices" title="Приобрести офисное помещение в МФК Neva Towers">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/neva/rent/apartments" title="Арендовать апартаменты в Neva Towers">&rArr; СНЯТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/neva/sale/apartments" title="Приобрести апартаменты в Neva Towers">&rArr; КУПИТЬ АПАРТАМЕНТЫ</a>
                                <a class="citybut" href="/torgovye-pomesheniya" title="Арендовать торговое помещение в МФК Neva Towers">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в МФК Neva Towers">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Neva Towers</strong> — многофункциональный комплекс класса А+
                                на участках 17–18 ММДЦ «Москва-Сити» по адресу: Москва,
                                1-й Красногвардейский проезд, 22, стр. 1. Комплекс состоит из двух
                                башен — 68 и 79 этажей, объединённых общим четырёхэтажным стилобатом.
                                Общая площадь — 357 000 м², арендопригодная — около 259 000 м².
                                Строительство велось с 2015 по 2021 год. Застройщик — MR Group
                                совместно с Sminex. На крыше стилобата расположен приватный парк
                                площадью 7 000 м² с беговыми дорожками, зонами отдыха и панорамным
                                бассейном 20 метров с раздвижным остеклением.
                            </p>

                            <h3>Две башни комплекса</h3>
                            <p>
                                Башни имеют разную функциональную нагрузку, но объединены общей
                                инфраструктурой стилобата — торговой галереей, ресторанами,
                                фитнес-клубом, лаунж-зонами и сервисными службами. Потоки офисных
                                арендаторов и жителей апартаментов разделены.
                            </p>
                            <ul>
                                <li><strong>Башня 1 (офисно-жилая):</strong> 68 этажей, высота 302 м. Нижние этажи — офисы класса А+, верхние — апартаменты. Офисные лоты — от 50 до 1 700 м² с потолками 3,6 м.</li>
                                <li><strong>Башня 2 (жилая):</strong> 79 этажей, высота 345 м. Апартаменты площадью от 28 до 280 м² — от студий до многокомнатных резиденций на верхних этажах.</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                В Neva Towers можно арендовать или купить офис в первой башне.
                                Площади лотов — от 50 м² до этажей. Офисы предлагаются с готовой
                                отделкой, кабинетной планировкой и открытым пространством.
                                Встречаются видовые блоки с панорамными окнами на Москва-Сити,
                                Москву-реку и Парк Победы. Электрическая мощность — 75 Вт/м²,
                                высота потолков — 3,6 м.
                            </p>

                            <h3>Апартаменты</h3>
                            <p>
                                Апартаменты расположены в обеих башнях — общая площадь около
                                154 000 м². Площади — от 28 до 280 м², форматы — от студий до
                                четырёхкомнатных резиденций на верхних этажах. Для жителей
                                предусмотрен отдельный вход и лифты, консьерж-сервис 24/7, доступ
                                к приватному парку на крыше стилобата, панорамному бассейну,
                                фитнес-клубу с SPA-зоной, лаунж-зонам и ресторанам. Перед покупкой
                                или арендой рекомендуется уточнить назначение конкретного помещения,
                                условия использования, регистрации и состав эксплуатационных платежей.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Комплекс оборудован системами центрального кондиционирования,
                                приточно-вытяжной вентиляции с многоступенчатой очисткой,
                                спринклерного пожаротушения, дымоудаления и резервного
                                электроснабжения. Вертикальное сообщение обеспечивают 42 лифта
                                с разделением потоков для офисных арендаторов и жителей. Подземная
                                часть — 4 уровня стилобата с паркингом на 2 040 машино-мест.
                                Режим работы — круглосуточный, 7 дней в неделю, с системой контроля
                                доступа.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Neva Towers расположена в южной части Москва-Сити на участках 17–18,
                                на первой линии 1-го Красногвардейского проезда. В пешей доступности —
                                станции метро «Международная» и «Москва-Сити», МЦК, МЦД «Тестовская»
                                и Третье транспортное кольцо. Через крытый надземный переход комплекс
                                связан с ТРЦ «Афимолл Сити» и центральным ядром Москва-Сити.
                            </p>

                            <p>Операции с недвижимостью в Neva Towers:
                                <a href="/neva/rent/offices" title="Снять офис в Neva Towers">снять офис</a> ·
                                <a href="/neva/sale/offices" title="Купить офис в Neva Towers">купить офис</a> ·
                                <a href="/neva/rent/apartments" title="Снять апартаменты в Neva Towers">снять апартаменты</a> ·
                                <a href="/neva/sale/apartments" title="Купить апартаменты в Neva Towers">купить апартаменты</a> ·
                                <a href="/torgovye-pomesheniya" title="Снять торговое помещение в Neva Towers">снять торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в Neva Towers">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== City Point (Novotel) ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="city-point"><span>City Point (Novotel)</span></h2>
                            <p class="gltexth5">МФК City Point — многофункциональный комплекс в центральном ядре Москва-Сити, объединяющий бизнес-центр класса А и гостиницу Novotel Moscow City.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/CityPoint_building.jpg" class="wow fadeIn animated" alt="City Point (Novotel) — фасад" title="City Point (Novotel) (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес City Point</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 8а</p>
                                <p class="citybut">Пресненская набережная, 2</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/CityPoint_reception.jpg" class="wow fadeIn animated" alt="City Point (Novotel) — атриум" title="City Point (Novotel) (Москва-Сити)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ City Point</h3>
                                <p class="citybut">1 здание</p>
                                <p class="citybut">10 этажей</p>
                                <p class="citybut">ГК «Снегири»</p>
                                <p class="citybut">GBA: 52 116 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~15 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2010–2013</p>
                                <p class="citybut">4 лифта</p>
                                <p class="citybut">Офисы ~15 000 м<sup>2</sup></p>
                                <p class="citybut">Отель 4* — 362 номера</p>
                                <p class="citybut">Высота: 55 м</p>
                                <p class="citybut">Паркинг: 400 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/CityPoint_real-estate.jpg" class="wow fadeIn animated" alt="City Point (Novotel) — офисы, атриум, места общего пользования" title="City Point (Novotel) (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость City Point</h3>
                                <a class="citybut" href="/city-point/rent/offices" title="Арендовать офисное помещение в МФК City Point">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/city-point/sale/offices" title="Приобрести офисное помещение в МФК City Point">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/torgovye-pomesheniya" title="Арендовать торговое помещение в МФК City Point">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в МФК City Point">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в МФК City Point">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>City Point (Novotel)</strong> — многофункциональный комплекс
                                в центральном ядре ММДЦ «Москва-Сити» на участке 8а по адресу:
                                Москва, Пресненская набережная, 2. Десятиэтажное здание высотой
                                55 метров и общей площадью 52 116 м² введено в эксплуатацию в
                                2013 году. Комплекс разделён на две функциональные зоны: бизнес-центр
                                класса А с офисными помещениями и гостиницу Novotel Moscow City 4*
                                на 362 номера. Их объединяет внутренний атриум с прозрачным куполом.
                            </p>

                            <h3>Офисы</h3>
                            <p>
                                В City Point можно арендовать или купить офис различной площади —
                                от блоков от 500 м² до этажей площадью до 2 500 м². Офисы расположены
                                с 3-го по 8-й этаж, площадь этажа — около 2 000 м². Планировки —
                                открытые, кабинетные и смешанные; многие лоты предлагаются с готовой
                                отделкой. Встречаются видовые блоки с панорамными окнами на
                                Москва-Сити и Москву-реку. Электрическая мощность — 80 Вт/м²,
                                высота потолков — 3,2 м.
                            </p>

                            <h3>Гостиница Novotel Moscow City 4*</h3>
                            <p>
                                В комплексе расположен четырёхзвёздочный отель Novotel Moscow City
                                на 362 номера общей площадью около 25 000 м² — один из крупнейших
                                отелей в составе «Москва-Сити». Гостиница ориентирована на деловые
                                поездки; предусмотрены конференц-залы, рестораны, лобби-бар,
                                фитнес-центр и комнаты для переговоров. Прямой выход из отеля
                                в атриум позволяет гостям пользоваться инфраструктурой бизнес-центра.
                            </p>

                            <h3>Торговая галерея и инфраструктура</h3>
                            <p>
                                На первых двух этажах и в зоне атриума размещены торговая галерея
                                площадью около 4 200 м², кафе, рестораны, отделения банков и сервисные
                                службы. Атриум с прозрачным куполом служит также функциональным
                                пространством для выставок, презентаций и деловых мероприятий.
                                Прямой проход из атриума связывает комплекс с ТРЦ «Афимолл Сити».
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Здание оборудовано центральным кондиционированием, приточно-вытяжной
                                вентиляцией, спринклерной системой пожаротушения, круглосуточной
                                охраной и видеонаблюдением. Вертикальное сообщение обеспечивают
                                4 лифта. Подведены оптоволоконные сети нескольких провайдеров.
                                Подземный паркинг рассчитан примерно на 400 машино-мест, также
                                предусмотрена наземная гостевая стоянка. Режим работы —
                                круглосуточный, 7 дней в неделю.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                City Point расположен в центральной части «Москва-Сити» на участке 8а,
                                вблизи ТРЦ «Афимолл Сити» и пешеходного моста «Багратион». В пешей
                                доступности — станции метро «Деловой центр», «Выставочная» и
                                «Международная», МЦК, МЦД и основные городские магистрали. Через
                                подземные переходы комплекс связан со всеми башнями центрального ядра.
                            </p>

                            <p>Операции с недвижимостью в МФК City Point:
                                <a href="/city-point/rent/offices" title="Снять офис в City Point">снять офис</a> ·
                                <a href="/city-point/sale/offices" title="Купить офис в City Point">купить офис</a> ·
                                <a href="/torgovye-pomesheniya" title="Снять торговое помещение в City Point">снять торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в City Point">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== iCITY ========== -->
                    <div class="tower-section">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="icity"><span>iCITY</span></h2>
                            <p class="gltexth5">iCITY — офисный комплекс класса А рядом с «Москва-Сити» из двух башен — Time Tower (34 этажа) и Space Tower (61 этаж), объединённых стилобатом с парком.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/iCity_building.jpg" class="wow fadeIn animated" alt="iCITY — фасад" title="iCITY (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес iCITY</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 16б</p>
                                <p class="citybut">Шмитовский проезд, 37</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/iCity_reception.jpg" class="wow fadeIn animated" alt="iCITY — атриум" title="iCITY (Москва-Сити)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ iCITY</h3>
                                <p class="citybut">2 здания</p>
                                <p class="citybut">34 и 61 этаж</p>
                                <p class="citybut">MR Group</p>
                                <p class="citybut">GBA: 230 000 м<sup>2</sup></p>
                                <p class="citybut">GLA: ~140 000 м<sup>2</sup></p>
                                <p class="citybut">Строительство: 2020–2025</p>
                                <p class="citybut">48 лифтов (22 двухэтажных double-deck)</p>
                                <p class="citybut">Офисы ~140 000 м<sup>2</sup></p>
                                <p class="citybut">Ритейл 9 800 м<sup>2</sup></p>
                                <p class="citybut">Высота: 141 м и 258 м</p>
                                <p class="citybut">Паркинг: 950 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/iCity_real-estate.jpg" class="wow fadeIn animated" alt="iCITY — офисы, скай-террасы, атриум и парк" title="iCITY (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость iCITY</h3>
                                <a class="citybut" href="/icity/rent/offices" title="Арендовать офис в БЦ iCITY">&rArr; СНЯТЬ ОФИС</a>
                                <a class="citybut" href="/icity/sale/offices" title="Приобрести офис в БЦ iCITY">&rArr; КУПИТЬ ОФИС</a>
                                <a class="citybut" href="/torgovye-pomesheniya" title="Арендовать торговое помещение в БЦ iCITY">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в БЦ iCITY">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в БЦ iCITY">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>iCITY</strong> — деловой комплекс класса А на пересечении
                                Третьего транспортного кольца и Шмитовского проезда, рядом с ММДЦ
                                «Москва-Сити». Адрес: Москва, Шмитовский проезд, 37. Комплекс
                                состоит из двух башен — Time Tower (34 этажа, 141 м) и Space Tower
                                (61 этаж, 258 м), объединённых общим стилобатом. Общая площадь —
                                230 000 м², из которых около 140 000 м² отведено под офисы и
                                9 800 м² — под ритейл. Строительство завершилось в 2025 году.
                            </p>

                            <h3>Две башни комплекса</h3>
                            <p>
                                Башни имеют разную высоту, но объединены общим стилобатом
                                с торговой галереей, фитнес-центром, фуд-холлом, ресторанами
                                и сервисными службами. На крыше стилобата разбит озеленённый
                                парк площадью 14 760 м² с прогулочными дорожками, лужайками
                                и спортивными зонами.
                            </p>
                            <ul>
                                <li><strong>Time Tower:</strong> 34 этажа, высота 141 м. Офисная башня с этажами площадью до 1 960 м², скай-террасами на верхних уровнях и панорамным остеклением.</li>
                                <li><strong>Space Tower:</strong> 61 этаж, высота 258 м. Офисные этажи с 13-го по 60-й, два скай-лобби, скай-террасы с перекрытиями из полупрозрачного закалённого стекла.</li>
                            </ul>

                            <h3>Офисы</h3>
                            <p>
                                В iCITY можно арендовать или купить офис различной площади — от
                                компактных блоков до этажей до 1 960 м². Планировки организованы
                                с размещением инженерных коммуникаций и лифтовых групп в ядре
                                здания, что освобождает периметр для рабочих зон. Высота потолков —
                                от 3,5 м, шаг колонн — 9 м. Среди особенностей — открывающиеся
                                окна с системой естественной вентиляции и скай-террасы для отдыха
                                с панорамными видами на Москва-Сити.
                            </p>

                            <h3>Инфраструктура и общественные пространства</h3>
                            <p>
                                В атриуме под стеклянным куполом расположены фитнес-центр площадью
                                более 3 600 м² с панорамным бассейном, фуд-холл, рестораны, кафе,
                                отделения банков, медицинский центр, химчистка, салоны красоты,
                                мини-маркет и сервисные службы. Два скай-лобби — на 1-м и 6-м
                                этажах — обеспечивают навигацию и разделяют потоки посетителей.
                                На уровне 6-го этажа разбит ландшафтный парк с дорожками, лужайками,
                                воркаут-площадкой и беговыми дорожками.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                В башнях установлены 48 лифтов, включая 22 двухэтажных лифта
                                double-deck со скоростью до 8 м/с. Отдельная группа из 7 лифтов
                                обслуживает стилобат, среди них 4 панорамные кабины с прозрачными
                                стенами. Инженерные решения включают централизованное
                                кондиционирование, приточно-вытяжную вентиляцию, спринклерную
                                систему пожаротушения и дымоудаления. Фасады с перфорированными
                                металлическими панелями скрывают открывающиеся окна для
                                естественного проветривания. Подземный паркинг — 950 машино-мест
                                на 6 уровнях, прямой заезд с ТТК.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                iCITY расположен на пересечении Третьего транспортного кольца
                                и Шмитовского проезда — рядом с «Москва-Сити» и с удобным выездом
                                на городские магистрали. В пешей доступности — станция метро
                                «Шелепиха», «Тестовская» (МЦД-1), «Деловой центр» и МЦК «Шелепиха».
                                Через подземные и надземные переходы комплекс связан с центральным
                                ядром «Москва-Сити» и ТРЦ «Афимолл Сити».
                            </p>

                            <p>Операции с недвижимостью в БЦ iCITY:
                                <a href="/icity/rent/offices" title="Снять офис в iCITY">снять офис</a> ·
                                <a href="/icity/sale/offices" title="Купить офис в iCITY">купить офис</a> ·
                                <a href="/torgovye-pomesheniya" title="Снять торговое помещение в iCITY">снять торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в iCITY">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <hr class="tower-divider">

                    <!-- ========== Capital Towers ========== -->
                    <div class="tower-section" id="apartments">
                        <div class="col-md-12">
                            <h2 class="gltexth1 h1textpp" data-wow-offset="50" data-wow-delay="0.328s" id="capital-towers"><span>Capital Towers</span></h2>
                            <p class="gltexth5">Capital Towers — комплекс из трёх жилых небоскрёбов на участке 1 Москва-Сити на первой линии Москвы-реки с квартирами и приватной инфраструктурой.</p>
                        </div>

                        <div class="col-md-4">
                            <img src="images/city-buildings/CapitalTowers_building.jpg" class="wow fadeIn animated" alt="Capital Towers — фасад" title="Capital Towers (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Адрес Capital Towers</h3>
                                <p class="citybut">Москва</p>
                                <p class="citybut">ЦАО</p>
                                <p class="citybut">Пресненский район</p>
                                <p class="citybut">ММДЦ Москва-Сити</p>
                                <p class="citybut">Участок 1</p>
                                <p class="citybut">Краснопресненская набережная, 14</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/CapitalTowers_reception.jpg" class="wow fadeIn animated" alt="Capital Towers — лобби" title="Capital Towers (Москва-Сити)" width="100%">
                        </div>

                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>ТТХ Capital Towers</h3>
                                <p class="citybut">3 здания</p>
                                <p class="citybut">66, 70 и 67 этажей</p>
                                <p class="citybut">Capital Group</p>
                                <p class="citybut">GBA: 243 000 м<sup>2</sup></p>
                                <p class="citybut">837 квартир</p>
                                <p class="citybut">Строительство: 2018–2024</p>
                                <p class="citybut">Высота: 295 м</p>
                                <p class="citybut">Площадь квартир: 47–338 м<sup>2</sup></p>
                                <p class="citybut">Паркинг: 1 306 машино-мест</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="images/city-buildings/CapitalTowers_real-estate.jpg" class="wow fadeIn animated" alt="Capital Towers — квартиры, лобби и виды" title="Capital Towers (Москва-Сити)" width="100%">
                        </div>
                        <div class="col-md-4">
                            <div class="zdanieblock">
                                <h3>Недвижимость Capital Towers</h3>
                                <a class="citybut" href="/capital-towers/rent/apartments" title="Арендовать квартиру в ЖК Capital Towers">&rArr; СНЯТЬ КВАРТИРУ</a>
                                <a class="citybut" href="/capital-towers/sale/apartments" title="Приобрести квартиру в ЖК Capital Towers">&rArr; КУПИТЬ КВАРТИРУ</a>
                                <a class="citybut" href="/torgovye-pomesheniya" title="Арендовать торговое помещение в ЖК Capital Towers">&rArr; СНЯТЬ ТОРГОВОЕ ПОМЕЩЕНИЕ</a>
                                <a class="citybut" href="/parking" title="Арендовать машино-место в ЖК Capital Towers">&rArr; АРЕНДОВАТЬ МАШИНОМЕСТО</a>
                                <a class="citybut" href="/parking-sale" title="Приобрести машино-место в ЖК Capital Towers">&rArr; КУПИТЬ МАШИНОМЕСТО</a>
                                <p class="citybut">&#9990; +7 (495) 748-40-88</p>
                            </div>
                        </div>

                        <div class="col-md-12 tower-content">
                            <p>
                                <strong>Capital Towers</strong> — комплекс из трёх жилых небоскрёбов
                                на участке 1 ММДЦ «Москва-Сити» по адресу: Москва, Краснопресненская
                                набережная, 14. Три башни высотой 295 метров — River Tower (66 этажей),
                                City Tower (70 этажей) и Park Tower (67 этажей) — объединены общей
                                стилобатной частью и пятиуровневым подземным паркингом. Общая площадь
                                комплекса — 243 000 м², в трёх башнях расположены 837 квартир.
                                Строительство велось с 2018 по 2024 год. Застройщик — Capital Group.
                                Это первый жилой комплекс в локации «Москва-Сити» со статусом квартир
                                (не апартаментов), что даёт владельцам возможность постоянной
                                регистрации.
                            </p>

                            <h3>Три башни комплекса</h3>
                            <p>
                                Все три башни имеют жилую функцию и объединены общей инфраструктурой
                                стилобатной части — торговыми помещениями, сервисными службами и лобби.
                                Каждая башня названа в соответствии с её видовыми характеристиками.
                            </p>
                            <ul>
                                <li><strong>River Tower:</strong> 66 этажей. Южный корпус с панорамными видами на Москву-реку и парк «Красная Пресня».</li>
                                <li><strong>City Tower:</strong> 70 этажей — самая высокая из трёх. Центральный корпус с видами на башни «Москва-Сити» и центр столицы.</li>
                                <li><strong>Park Tower:</strong> 67 этажей. Северный корпус, обращённый к парку «Красная Пресня».</li>
                            </ul>

                            <h3>Квартиры</h3>
                            <p>
                                В Capital Towers представлены квартиры площадью от 47 до 338 м² — от
                                компактных одно- и двухкомнатных до многокомнатных резиденций на
                                верхних этажах. Высота потолков — 3,15–3,2 м, панорамное остекление
                                обеспечивает естественное освещение и видовое преимущество. Это
                                полноценные квартиры со статусом жилого помещения, что позволяет
                                оформить постоянную регистрацию. Для резидентов предусмотрен
                                консьерж-сервис 24/7, контроль доступа, видеонаблюдение и приватная
                                инфраструктура.
                            </p>

                            <h3>Торговая и сервисная инфраструктура</h3>
                            <p>
                                В стилобатной части комплекса размещены торговые помещения, кафе,
                                рестораны и сервисные службы. Входные группы спроектированы как
                                просторные лобби с зонами ожидания. На территории комплекса
                                предусмотрены детские игровые и спортивные площадки, зоны отдыха,
                                озеленение и благоустройство двора с ограниченным доступом.
                            </p>

                            <h3>Инженерия и инфраструктура</h3>
                            <p>
                                Комплекс оборудован системами центрального кондиционирования,
                                приточно-вытяжной вентиляции, спринклерного пожаротушения,
                                дымоудаления и резервного электроснабжения. Подземный паркинг
                                на 1 306 машино-мест расположен на пяти уровнях; предусмотрены
                                зарядные станции для электромобилей и прямой доступ с этажа
                                квартиры до паркинга. Автоматизация проезда — по BLE-меткам,
                                круглосуточное видеонаблюдение, на территории паркинга работает
                                автомойка. Режим работы — круглосуточный, 7 дней в неделю.
                            </p>

                            <h3>Расположение и транспорт</h3>
                            <p>
                                Capital Towers расположен на первой линии Москвы-реки, вблизи
                                делового центра «Москва-Сити» — около 500 м до центрального ядра
                                комплекса. В пешей доступности — станции метро «Деловой центр»
                                и «Выставочная», МЦК «Шелепиха», МЦД «Тестовская» и Третье
                                транспортное кольцо. Через подземные и надземные переходы комплекс
                                связан с ТРЦ «Афимолл Сити» и башнями центрального ядра
                                «Москва-Сити». Рядом — парк «Красная Пресня». Соседние башни —
                                «Город Столиц», «Эволюция» и «Федерация».
                            </p>

                            <p>Операции с недвижимостью в ЖК Capital Towers:
                                <a href="/capital-towers/rent/apartments" title="Снять квартиру в Capital Towers">снять квартиру</a> ·
                                <a href="/capital-towers/sale/apartments" title="Купить квартиру в Capital Towers">купить квартиру</a> ·
                                <a href="/torgovye-pomesheniya" title="Снять торговое помещение в Capital Towers">снять торговое помещение</a> ·
                                <a href="/parking" title="Арендовать машино-место в Capital Towers">арендовать машино-место</a>
                            </p>
                        </div>
                    </div>

                    <!-- последний разделитель не нужен -->

                </div> <!-- end row -->
            </div> <!-- end container -->

            <!-- ====== БЛОК FAQ ====== -->
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <section id="faq" class="buildings-faq">
                            <h2 class="gltexth1">Часто задаваемые вопросы о башнях Москва-Сити</h2>
                            <div itemscope="" itemtype="https://schema.org/FAQPage">

                                <div class="faq-item" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                                    <h3 itemprop="name">В каких башнях Москва-Сити есть офисы?</h3>
                                    <div itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            Офисы представлены в большинстве деловых башен Москва-Сити: IQ Квартал,
                                            Башня 2000, Башня Евразия, Башня на набережной, ОКО, Федерация,
                                            Город Столиц, Эволюция, Меркурий Сити, Северная башня, Neva Towers,
                                            City Point, iCITY. Часть башен совмещает офисы с апартаментами
                                            или торговыми площадями.
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-item" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                                    <h3 itemprop="name">Где можно найти апартаменты в Москва-Сити?</h3>
                                    <div itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            Апартаменты есть в IQ Квартале, ОКО, Федерации, Городе Столиц,
                                            Меркурии, Neva Towers и в других комплексах. В Capital Towers
                                            представлены квартиры со статусом жилого помещения. Состав
                                            и статус лотов рекомендуется уточнять по каждому объекту.
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-item" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                                    <h3 itemprop="name">От чего зависит стоимость аренды офиса?</h3>
                                    <div itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            Стоимость аренды зависит от башни и этажа, площади и планировки,
                                            состояния отделки, видовых характеристик, срока договора и состава
                                            эксплуатационных платежей. Итоговые условия определяются на этапе
                                            переговоров с собственником или управляющей компанией.
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-item" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                                    <h3 itemprop="name">Можно ли арендовать торговое помещение?</h3>
                                    <div itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            Да, торговые помещения доступны для аренды и покупки — например,
                                            в ТРЦ «Афимолл Сити», в стилобатной части башен, на первых этажах
                                            и в переходах. Формат и технические условия зависят от конкретного
                                            лота.
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-item" itemprop="mainEntity" itemscope="" itemtype="https://schema.org/Question">
                                    <h3 itemprop="name">На что обратить внимание перед арендой или покупкой?</h3>
                                    <div itemprop="acceptedAnswer" itemscope="" itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            Стоит проверить назначение помещения и допустимые виды использования,
                                            юридический статус объекта, состав и размер эксплуатационных платежей,
                                            срок договора и условия индексации, а также технические параметры —
                                            электрическую мощность, вентиляцию, наличие отделки.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </section>
                    </div>
                </div>
            </div>
            <!-- end FAQ -->

        </section>
        <!-- end about -->

<?php include 'components/contacts.php'; ?>

<?php include 'components/footer.php'; ?>

<?php include 'components/jivosite.php'; ?>

    </body>
</html>