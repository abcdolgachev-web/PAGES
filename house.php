<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='';
?>
<?php
    $title = "МОСКВА СИТИ - Жилая площадь";
    $description = "Апартаменты в Москва-Сити: комфорт, престиж, современные удобства. Жилые комплексы премиум-класса с великолепным видом на столицу.";
    $keywords = "ММДЦ Москва Сити, Гостиницы, здания Москва Сити. все гостиницы москва сити, ммдц москва сити, moscow city";
include 'components/head.php';
?>
	<body id="top">
	
	<?php include 'components/yandexMetrika.php'; ?>
	<?php include 'components/preloader.php'; ?>
	<?php include 'components/header.php'; ?>
	<?php include 'components/navigation.php'; ?>


    	<div class="container">
            <ul class="crumbs-menu">
                <li><a href="/">МОСКВА-СИТИ</a></li>
                <li><a href="/house" class="crumbs-menu_active">Жилые апартаменты</a></li>
            </ul>
        </div>
        <!--Crumbs end-->
    	
    	<!-- start service -->
    	<section id="service" class="serv-house">
    		<div class="container">
    			<div class="row">
    				<div class="col-md-12">
    					<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Жилые апартаменты <span>Москва Сити</span></h1>
    				</div>
    				<div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
    					<p class="opistext opistextmarb">Московский Междунарожный Деловой Центр <span>«Москва Сити»</span> (Moscow City) — крупнейший деловой, культурный и архитектурный центр в России, имеющий мировое значение, совмещающий интересы российских и зарубежных компаний. Деловой центр Москва-Сити включает в себя бизнес-центры, офисно-жилые здания и многофункциональные комплексы, соединяющие все необходимое для бизнеса, отдыха и развлечений.</p>
    				</div>

                    <div class="wrapper">

                      <div class="features">
                        <article>
                            <h3 class="househ3">Башня Империя</h3>
                            <p class="meta">
                              
                            </p>
                            <a class="house-sale" href="house/impere-sell">Покупка<br><span>30 предложений доступно</span></a>
                            <a class="house-rent no-active" href="javascript:\\">Аренда<br><span>Предложений нет</span></a>
                            <div class="thumbnail" style="background-image: url(images/house/bashnja-imperija1.jpg);"></div>
                        </article>
                        <article>
                            <h3 class="househ3">Город столиц</h3>
                            <p class="meta">
                            </p>
                            <a class="house-sale" href="house/capital-sell">Покупка<br><span>99+ предложений доступно</span></a>
                            <a class="house-rent" href="house/house-rent-long?bash=gstm">Аренда<br><span>9 предложений доступно</span></a>
                            <div class="thumbnail" style="background-image: url(images/house/gorod-stolic.jpg);"></div>
                        </article>
                        <article>
                            <h3 class="househ3">IQ квартал</h3>
                            <p class="meta">
                            </p>
                            <a class="house-sale" href="house/iq-sell">Покупка<br><span>58 предложений доступно</span></a>
                            <a class="house-rent no-active" href="javascript:\\">Аренда<br><span>Предложений нет</span></a>
                            <div class="thumbnail" style="background-image: url(images/house/iq-kvartal.jpg);"></div>
                        </article>
                        <article>
                            <h3 class="househ3">ОКО</h3>
                            <p class="meta">
                            </p>
                            <a class="house-sale" href="house/oko-sell">Покупка<br><span>99+ предложений доступно</span></a>
                            <a class="house-rent" href="house/house-rent-long?bash=oko">Аренда<br><span>8 предложений доступно</span></a>
                            <div class="thumbnail" style="background-image: url(images/house/oko.jpg);"></div>
                        </article>
                        <article>
                          <h3 class="househ3">Neva Towers</h3>
                          <p class="meta"> 
                          </p>
                          <a class="house-sale" href="house/newa-sell">Покупка<br><span>99+ предложений доступно</span></a>
                            <a class="house-rent no-active" href="javascript:\\">Аренда<br><span>Предложений нет</span></a>
                          <div class="thumbnail" style="background-image: url(images/house/neva.jpg);"></div>
                         </article>
                        <article>
                            <h3 class="househ3">Башня Федерация</h3>
                            <p class="meta">
                            </p>
                            <a class="house-sale" href="house/federation-sell">Покупка<br><span>99+ предложений доступно</span></a>
                            <a class="house-rent" href="house/house-rent-long?bash=fed">Аренда<br><span>9 предложений доступно</span></a>
                            <div class="thumbnail" style="background-image: url(images/house/bashnya-federaciya-moskva.jpg);"></div>
                        </article>
                        <article>
                            <h3 class="househ3">Башня Меркурий</h3>
                            <p class="meta">
                            </p>
                            <a class="house-sale" href="house/mercurii-sell">Покупка<br><span>99+ предложений доступно</span></a>
                            <a class="house-rent" href="house/house-rent-long?bash=mer">Аренда<br><span>9 предложений доступно</span></a>
                            <div class="thumbnail" style="background-image: url(images/house/mercury.jpg);"></div>
                        </article>
                      </div>
                    </div>
                   <div class="row">
                      <h3 style="text-align: center">Лучшие предложения жилой недвижимости в Сити:</h3>
                      <div class="akordeon akordeon_home_list col-md-12" id="buttons">
                        <div class="akordeon-item expanded">
                            <div class="akordeon-item-head">
                                <div class="akordeon-item-head-container">
                                    <div class="akordeon-heading">
                                    БАШНЯ ИМПЕРИЯ
                                    </div>
                                </div>
                            </div>
                            <div class="akordeon-item-body">
                                 <div class="red filter-button">

                                    <div id="first-slider" class="slider_house col-xs-12 col-sm-4">
                            <div id="carousel-example-generic1" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic1" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic1" data-slide-to="1" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox"> 
                                    <img src="../images/real-estate/apartments-sale/empire/bashnja-imperija1.jpg" alt="Купить апартаменты 50 кв.м. в башне Империя за 29 млн. рублей" title="Продажа апартаментов в башне Империя" class="item itemop slide1 active">
                                    <img src="../images/real-estate/apartments-sale/empire/team-img5.jpg" alt="1-комнатная квартира в башне Империя" title="Продажа апартаментов в башне Империя" class="item itemop slide2">
                                </div>
                                <!-- End Item 4 -->
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic1" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic1" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                        </div>

                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            1-комнатная квартира, <b>50 м<sup>2</sup></b> <br>
                                           Пресненская наб., 6, стр. 2 <br><br>
                                           <a class="sale_house_btn" href="tel:+7 (495) 748-40-88">Купить: +7 (495) 748-40-88</a>                                           
                                        </p>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            <b>29 млн. рублей </b><br>
                                           36 этаж из 60
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="akordeon-item">
                            <div class="akordeon-item-head">
                                <div class="akordeon-item-head-container">
                                    <div class="akordeon-heading">
                                        ГОРОД СТОЛИЦ
                                    </div>
                                </div>
                            </div>
                            <div class="akordeon-item-body">
                                <div class="red filter-button">

                                    <div id="first-slider" class="slider_house col-xs-12 col-sm-4">
                            <div id="carousel-example-generic2" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic2" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic2" data-slide-to="1" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox"> 
                                    <img src="../images/real-estate/apartments-sale/city-capital/90.jpg" alt="Снять квартиру 90 кв.м. в башне Город столиц за 250 тысяч рублей в месяц" title="Аренда апартаментов в башне Город столиц" class="item itemop slide1 active">
                                    <img src="../images/real-estate/apartments-sale/city-capital/team-img5.jpg" alt="1-комнатная квартира 90 квадратных метров в башне Город столиц" title="Аренда апартаментов в башне Город столиц" class="item itemop slide2">
                                </div>
                                <!-- End Item 4 -->
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic2" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic2" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                        </div>

                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            1-комнатная квартира, <b>90 м<sup>2</sup></b> <br>
                                           Пресненская набережная, 8с1 <br><br>
                                           <a class="sale_house_btn" href="tel:+7 (495) 748-40-88">Снять: +7 (495) 748-40-88</a>    
                                        </p>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            <b>250 000 рублей </b> в месяц <br>
                                           14 этаж из 73
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="akordeon-item">
                            <div class="akordeon-item-head">
                                <div class="akordeon-item-head-container">
                                    <div class="akordeon-heading">
                                       IQ КВАРТАЛ
                                    </div>
                                </div>
                            </div>
                            <div class="akordeon-item-body">
                                <div class="red filter-button">
   
                                    <div id="first-slider" class="slider_house col-xs-12 col-sm-4">
                            <div id="carousel-example-generic3" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic3" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic3" data-slide-to="1" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox"> 
                                    <img src="../images/real-estate/apartments-sale/iq/iq-kvartal.jpg" alt="Купить двухкомнатную квартиру в башне IQ Квартал за 18 миллионов рублей" title="Продажа апартаментов на 6 этаже в башне IQ Квартал" class="item itemop slide1 active">
                                    <img src="../images/real-estate/apartments-sale/iq/team-img5.jpg" alt="Продается 2-х комнатная квартира 59 квадратных метров в башне IQ Квартал" title="Продажа апартаментов на 6 этаже в башне IQ Квартал" class="item itemop slide2">
                                </div>
                                <!-- End Item 4 -->
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic3" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic3" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                        </div>

                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            2-комнатная квартира, <b>59 м<sup>2</sup></b> <br>
                                           Пресненская наб., 11 <br><br>
                                           <a class="sale_house_btn" href="tel:+7 (495) 748-40-88">Купить: +7 (495) 748-40-88</a>   
                                        </p>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            <b>18.26 млн. рублей </b><br>
                                           6 этаж из 22
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="akordeon-item">
                            <div class="akordeon-item-head">
                                <div class="akordeon-item-head-container">
                                    <div class="akordeon-heading">
                                        НЕВА ТАУЭРС
                                    </div>
                                </div>
                            </div>
                            <div class="akordeon-item-body">
                                <div class="blue filter-button">

                                    <div id="first-slider" class="slider_house col-xs-12 col-sm-4">
                            <div id="carousel-example-generic4" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic4" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic4" data-slide-to="1" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox"> 
                                    <img src="../images/real-estate/apartments-sale/neva-tower/110.jpg" alt="Купить трехкомнатную квартиру в башне Нева Тауэрс за 101 миллион рублей" title="Продажа апартаментов на 48 этаже в башне Neva Towers" class="item itemop slide1 active">
                                    <img src="../images/real-estate/apartments-sale/neva-tower/team-img5.jpg" alt="Продаются 3-х комнатные апартаменты 110 квадратных метров в башне Neva Towers" title="Продажа апартаментов на 48 этаже в башне Neva Towers" class="item itemop slide2">
                                </div>
                                <!-- End Item 4 -->
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic4" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic4" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                        </div>

                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            3-комнатная квартира, <b>110 м<sup>2</sup></b> <br>
                                           1-й Красногвардейский проезд, вл. 17-18 <br><br>
                                           <a class="sale_house_btn" href="tel:+7 (495) 748-40-88">Купить: +7 (495) 748-40-88</a>   
                                        </p>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            <b>101,08 млн. рублей </b><br>
                                           48 этаж из 76
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="akordeon-item">
                            <div class="akordeon-item-head">
                                <div class="akordeon-item-head-container">
                                    <div class="akordeon-heading">
                                        ОКО
                                    </div>
                                </div>
                            </div>
                            <div class="akordeon-item-body">
                                <div class="blue filter-button">

                                    <div id="first-slider" class="slider_house col-xs-12 col-sm-4">
                            <div id="carousel-example-generic5" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic5" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic5" data-slide-to="1" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox"> 
                                    <img src="../images/real-estate/apartments-sale/oko/193.jpg" alt="Купить трехкомнатную квартиру в башне Око за 92 миллиона рублей" title="Продажа апартаментов на 58 этаже в башне Око" class="item itemop slide1 active">
                                    <img src="../images/real-estate/apartments-sale/oko/team-img5.jpg" alt="Продаются апартаменты 193 квадратных метров в башне Око ценой 92 миллиона рублей" title="Продажа апартаментов на 58 этаже в башне Око" class="item itemop slide2">
                                </div>
                                <!-- End Item 4 -->
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic5" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic5" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                        </div>

                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            3-комнатная квартира, <b>193 м<sup>2</sup></b> <br>
                                           1-ый Красногвардейский пр-д, 21 стр. 2 <br><br>
                                           <a class="sale_house_btn" href="tel:+7 (495) 748-40-88">Купить: +7 (495) 748-40-88</a>   
                                        </p>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            <b>92,47 млн. рублей </b>  <br>
                                           58 этаж из 85
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="akordeon-item">
                            <div class="akordeon-item-head">
                                <div class="akordeon-item-head-container">
                                    <div class="akordeon-heading">
                                        БАШНЯ ФЕДЕРАЦИЯ
                                    </div>
                                </div>
                            </div>
                            <div class="akordeon-item-body">
                                <div class="green filter-button">
  
                                    <div id="first-slider" class="slider_house col-xs-12 col-sm-4">
                            <div id="carousel-example-generic6" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic6" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic6" data-slide-to="1" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox"> 
                                    <img src="../images/real-estate/apartments-sale/fed/530.jpg" alt="Снять большую квартиру в башне Федерация" title="Аренда апартаментов в башне Федерация за 1 миллион рублей в месяц" class="item itemop slide1 active">
                                    <img src="../images/real-estate/apartments-sale/fed/team-img5.jpg" alt="Сдаются большие апартаменты 530 квадратных метров в башне Федерация" title="Аренда апартаментов в башне Федерация за 1 миллион рублей в месяц" class="item itemop slide2">
                                </div>
                                <!-- End Item 4 -->
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic6" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic6" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                        </div>

                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            6-комнатная квартира, <b>530 м<sup>2</sup></b> <br>
                                           Пресненская набережная, 12 <br><br>
                                           <a class="sale_house_btn" href="tel:+7 (495) 748-40-88">Снять: +7 (495) 748-40-88</a>   
                                        </p>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            <b>1 225 220 рублей </b> в месяц <br>
                                           54 этаж из 97
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="akordeon-item">
                            <div class="akordeon-item-head">
                                <div class="akordeon-item-head-container">
                                    <div class="akordeon-heading">
                                        МЕРКУРИЙ ТАУЭР
                                    </div>
                                </div>
                            </div>
                            <div class="akordeon-item-body">
                                <div class="green filter-button">

                                    <div id="first-slider" class="slider_house col-xs-12 col-sm-4">
                            <div id="carousel-example-generic7" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic7" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic7" data-slide-to="1" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox"> 
                                    <img src="../images/real-estate/apartments-sale/mercury/mercury.jpg" alt="Снять квартиру в Меркурий Тауэр" title="Аренда апартаментов 220 квадратных метров в башне Меркурий Тауэр" class="item itemop slide1 active">
                                    <img src="../images/real-estate/apartments-sale/mercury/team-img5.jpg" alt="Сдаются апартаменты 220 квадратных метров в башне Меркурий" title="Аренда апартаментов 220 квадратных метров в башне Меркурий Тауэр" class="item itemop slide2">
                                </div>
                                <!-- End Item 4 -->
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic7" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic7" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                        </div>

                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            3-комнатная квартира, <b>220 м<sup>2</sup></b> <br>
                                           1-й Красногвардейский проезд, 15 <br><br>
                                           <a class="sale_house_btn" href="tel:+7 (495) 748-40-88">Снять: +7 (495) 748-40-88</a>   
                                        </p>
                                    </div>
                                    <div class="col-xs-12 col-sm-4">
                                        <p>
                                            <b>600 000 рублей </b> в месяц <br>
                                           47 этаж из 75
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   </div>
                   
                    <div class="col-md-7 active wow fadeIn" data-wow-offset="50" data-wow-delay="0.9s">
    					<div id="first-slider" class="">
                            <div id="carousel-example-generic" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic" data-slide-to="0" class=""></li>
                                    <li data-target="#carousel-example-generic" data-slide-to="1" class="active"></li>
                                    <li data-target="#carousel-example-generic" data-slide-to="2" class=""></li>
                                    <li data-target="#carousel-example-generic" data-slide-to="3" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                    <!-- Item 1 -->
                                    <div class="item itemop slide1" style="background-image: url(images/hotels/Sky-Apartments.jpg)">
                                        <div class="row">
                                            <div class="container">
<!--
                                                <div class="col-md-3 text-right">
                                                    <img style="max-width: 200px;" data-animation="animated zoomInLeft" src="https://s20.postimg.org/pfmmo6qj1/window_domain.png"
                                                    class="">
                                                </div>
-->
<!--
                                                <div class="col-md-12 text-left">
                                                     <h3 data-animation="animated fadeInDown" class="">Add images, or even your logo!</h3>

                                                     <h4 data-animation="animated fadeInUp" class="">Easily use stunning effects</h4> 
                                                </div>
-->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Item 2 -->
                                    <div class="item itemop slide2 active" style="background-image: url(images/hotels/high-level-hostel.jpg)">
                                        <div class="row">
                                            <div class="container">
<!--
                                                <div class="col-md-12 text-left">
                                                     <h3 data-animation="animated fadeInDown" class=""> 50 animation options A beautiful</h3>

                                                     <h4 data-animation="animated fadeInUp" class="">Create beautiful slideshows </h4>

                                                </div>
-->
<!--
                                                <div class="col-md-5 text-right">
                                                    <img style="max-width: 200px;" data-animation="animated zoomInLeft" src="https://s20.postimg.org/sp11uneml/rack_server_unlock.png"
                                                    class="">
                                                </div>
-->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Item 3 -->
                                    <div class="item itemop slide3" style="background-image: url(images/hotels/impaer.jpg)">
                                        <div class="row">
                                            <div class="container">
<!--
                                                <div class="col-md-12 text-left">
                                                     <h3 data-animation="animated fadeInDown" class="">Simple Bootstrap Carousel</h3>

                                                     <h4 data-animation="animated fadeInUp" class="">Bootstrap Image Carousel Slider with Animate.css</h4>

                                                </div>
-->
<!--
                                                <div class="col-md-5 text-right">
                                                    <img style="max-width: 200px;" data-animation="animated zoomInLeft" src="https://s20.postimg.org/eq8xvxeq5/globe_network.png"
                                                    class="">
                                                </div>
-->
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Item 4 -->
                                    <div class="item itemop slide4" style="background-image: url(images/hotels/panorama-city.jpg)">
                                        <div class="row">
                                            <div class="container">
<!--
                                                <div class="col-md-12 text-left">
                                                     <h3 data-animation="animated fadeInDown" class="">We are creative</h3>

                                                     <h4 data-animation="animated fadeInUp" class="">Get start your next awesome project</h4>

                                                </div>
-->
<!--
                                                <div class="col-md-5 text-right">
                                                    <img style="max-width: 200px;" data-animation="animated zoomInLeft" src="https://s20.postimg.org/9vf8xngel/internet_speed.png"
                                                    class="">
-->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Item 4 -->
                                </div>
                                <!-- End Wrapper for slides--> <a class="left carousel-control" href="#carousel-example-generic" role="button"
                                data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                         <a class="right carousel-control" href="#carousel-example-generic"
                                role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>

                            </div>
                        </div>
                        <div class="col-md-5 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
    					<p class="opistext">Уникальное расположение <span>МДЦЦ Москва Сити </span> на Пресненской набережной вблизи известных достопримечательностей Москвы, таких как Дом Правительства РФ, Центр Международной Торговли, гостиница «Украина» реализовано не случайно. Удобство месторасположения обеспечивается с точки зрения транспортной доступности наличием главных автомобильных магистралей: ТТК, Новый Арбат, Кутузовский проспект.</p>
    					<p>Москва-Сити — это уникальный комплекс бизнес-центров, который находится в процессе постоянного развития, но уже, безусловно, стал достопримечательностью столицы. На сегодняшний день проект Москва-Сити можно считать самым перспективной и уникальной идеей среди всех без исключения архитектурных проектов России. Главная идея застройщика Москва-Сити — создать такой деловой квартал, который станет не только центром бизнеса, но и развлечений для огромного мегополиса, такого коим является Москва - столица России. 
</p>
    				    </div>
    				</div>
    		</div>
    	</section>
    	<!-- end servie -->    	    	
    	    	    	
        <!-- start about -->
		<section id="about">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
    					<h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">Факты о<span> Москва-Сити</span></h2>
    				</div>
					<div class="col-md-4 col-sm-4 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
						<div class="media">
							<div class="media-heading-wrapper">
								<div class="media-object pull-left">
									<i class="fa fa-building"></i>
								</div>
								<h3 class="media-heading">Общая площадь</h3>
							</div>
							<div class="media-body">
								<p>Общая площадь всех строений в ММДЦ Москва-Сити составляет 4 014 318 кв.м., это примерно вдвое больше чем вся территория княжества Монако и в восемь раз больше Ватикана.</p>
							</div>
						</div>
					</div>
					<div class="col-md-4 col-sm-4 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="0.9s">
						<div class="media">
							<div class="media-heading-wrapper">
								<div class="media-object pull-left">
									<i class="fa fa-comment"></i>
								</div>
								<h3 class="media-heading">7 из 10</h3>
							</div>
							<div class="media-body">
								<p>Семь из десяти самых высоких зданий в Европе расположены в Москва-Сити. Более того, 5 из них занимают соответственно с 1го по 5е место: "Башня Федерация", "Москва Сити", "Меркурий Сити", "Нева Тауэрс" и "Евразия".</p>
							</div>
						</div>
					</div>
					<div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
						<div class="media">
							<div class="media-heading-wrapper">
								<div class="media-object pull-left">
									<i class="fa fa-subway"></i>
								</div>
								<h3 class="media-heading">3 Станции Метро</h3>
							</div>
							<div class="media-body">
								<p>Территория Москва-Сити граничит сразу с 3-мя станциями Московского метрополитена: "Выставочная", "Деловой центр" и "Международная". Таким образом к каждому зданию Сити дорога от метро составит менее 5 минут.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- end about -->

        <?php include 'components/contacts.php'; ?>
        <?php include 'components/footer.php'; ?>
        <?php include 'components/jivosite.php'; ?>
            

            <!-- Start slider script  -->
            <script type="text/javascript">
            var $cont = document.querySelector('.cont');
            var $elsArr = [].slice.call(document.querySelectorAll('.el'));
            var $closeBtnsArr = [].slice.call(document.querySelectorAll('.el__close-btn'));

            setTimeout(function() {
              $cont.classList.remove('s--inactive');
            }, 200);

            $elsArr.forEach(function($el) {
              $el.addEventListener('click', function() {
                if (this.classList.contains('s--active')) return;
                $cont.classList.add('s--el-active');
                this.classList.add('s--active');
              });
            });

            $closeBtnsArr.forEach(function($btn) {
              $btn.addEventListener('click', function(e) {
                e.stopPropagation();
                $cont.classList.remove('s--el-active');
                document.querySelector('.el.s--active').classList.remove('s--active');
              });
            });        

            </script>
<!-- End slider script  -->
    <script type="text/javascript">
        $(document).ready(function () {
            $('#buttons').akordeon();
            $('#button-less').akordeon({ buttons: false, toggle: true, itemsOrder: [2, 0, 1] });
        });
    </script>

	</body>
</html>



