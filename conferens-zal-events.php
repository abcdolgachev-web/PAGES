<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='';
?>
<?php
    $title = "МОСКВА СИТИ - Организация мероприятий в конференц-залах Москва Сити";
    $description = "Организуйте незабываемые мероприятия в современных конференц-залах Москвы-Сити. Профессиональное оборудование, стильный интерьер и внимательное обслуживание.";
    $keywords = "ММДЦ Москва Сити, Описание, технические характеристики здания Москва Сити. все здания москва сити, ммдц москва сити, moscow city, Организация мероприятий";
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
				<li><a href="/conferens-zal">Конференц-залы Москва-Сити</a></li>
                <li><a href="/conferens-zal-events" class="crumbs-menu_active">Мероприятия</a></li>
            </ul>
        </div>
        <!--Crumbs end-->
    	
    	<!-- start service -->
    	<section id="service">
    		<div class="container">
    			<div class="row">
    				<div class="col-md-12">
    					<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Организация мероприятий в конференц-залах <span>Москва Сити</span></h1>
    				</div>
    				<div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
    					<p class="opistext opistextmarb">Аренда площадок для конференций, тренингов,
                        мероприятий, мастер-классов, корпоративов,
                        съемок и частных праздников по лучшим ценам.</p>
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
                                    <div style="background-image: url(images/conferens-zal/9.jpg)" class="item itemop slide1">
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
                                    <div style="background-image: url(images/conferens-zal/6.jpg)" class="item itemop slide2 active">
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
                                    <div style="background-image: url(images/conferens-zal/4.jpg)" class="item itemop slide3">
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
                                    <div style="background-image: url(images/conferens-zal/2.jpg)" class="item itemop slide4">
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
    					<p class="opistext">Все технические средства конференц-залов отвечают современным требованиям. Они оснащены стереосистемами и специальным оборудованием для синхронного перевода, проведения видеоконференций, демонстрации фильмов и презентаций.<br><br>
    					Уникальным преимуществом делового центра “Москва Сити” является наличие просторных многофункциональных конференц-залов, рассчитанных как на проведение конференций и презентаций, так и на организацию различных корпоративных мероприятий, банкетов и праздников.
</p>
    				    </div>
    				    <div class="row step65">
    				        <div class="col-md-4 col-sm-12">
    				            <span class="fa fa-picture-o"></span>
    				            <h3>Вид на всю Москву</h3>
    				            <p>Панорамное остекление залов
                                    и сногсшибательная высота
                                    делают наши залы поистине
                                    уникальными и потрясающими.</p>
    				        </div>
                            <div class="col-md-4 col-sm-12">
    				            <span class="fa fa-road"></span>
    				            <h3>Удобное расположение</h3>
    				            <p>Москва-Сити располагается в 
                                        пределах 3-го кольца, рядом с 
                                        центром. Метро и МЦК в 
                                        шаговой доступности.</p>
    				        </div>
                            <div class="col-md-4 col-sm-12">
    				            <span class="fa fa-car"></span>
    				            <h3>Большая парковка</h3>
    				            <p>Гостям не придется искать
                                    место для автомобиля. Прямо 
                                    под башнями располагается
                                    паркинг на 3000 мест.</p>
    				        </div>
                            <div class="col-md-4 col-sm-12">
    				            <span class="fa fa-arrow-circle-up"></span>
    				            <h3>Индивидуальный подход</h3>
    				            <p>Персональный менеджер сопровождает Вас от получения заявки и до ухода последнего гостя.</p>
    				        </div>
                            <div class="col-md-4 col-sm-12">
    				            <span class="fa fa-sign-language "></span>
    				            <h3>Отличный сервис</h3>
    				            <p>Встреча гостей, заказ кейтеринга, оформление помещения - это и многое другое мы готовы взять на себя</p>
    				        </div>
                            <div class="col-md-4 col-sm-12">
    				            <span class="fa fa-users"></span>
    				            <h3>Профессионализм</h3>
    				            <p>Над Вашим проектом будет трудиться целая команда профессионалов, любящих и знающих свое дело.</p>
    				        </div>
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

	</body>
</html>