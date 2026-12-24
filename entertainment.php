<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='';
?>
<?php
    $title = "МОСКВА СИТИ - Развлечения и досуг";
    $description = "Развлекайтесь в Москва-Сити: рестораны, клубы, кинотеатры, спорткомплексы. Яркий отдых и насыщенный досуг для всей семьи и друзей.";
    $keywords = "ММДЦ Москва Сити, Moscow city towers все здания москва сити, ммдц москва сити, развлечения, досуг, moscow city";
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
                <li><a href="/entertainment" class="crumbs-menu_active">Развлечения</a></li>
            </ul>
        </div>
        <!--Crumbs end-->
    	
    	<!-- start service -->
    	<section id="service" class="serv-entertainment">
    		<div class="container">
    			<div class="row ">
    				<div class="col-md-12">
    					<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Развлечения <span>Москва Сити</span></h1>
    					<div class="row">
    					    <div class="col-sm-6 entertainment-left">
                                 <p>Для взрослых</p>
                                 <div class="sticker-left" data-sticker="Ping Pong Club Moscow">
                                     <p>В торговой галерее, в общественной части, в свободном доступе имеется все для 
                                     любителей пинг-понга: мячи, ракетки, игровые столы.</p>
                                     <p class="fa fa-location-arrow ">г. Москва, Пресненская набережная, 6, стр.2 (Башня "Империя"), -1 этаж</p>
                                     <img src="images/entertaiment/PingPongClubMoscow2.jpg">
                                 </div>
                                 <div class="sticker-left sticker-info" data-sticker="Смотровая площадка">
                                     <p>Смотровая площадка располагается в небоскребе «Империя» на 58 этаже в деловом комплексе Москва-Сити. Вы подниметесь на скоростном лифте со скоростью 7 м/с менее чем за минуту, увидите Москву с высоты 230 метров. Через панорамные окна от потолка до пола видно: здания Ходынского поля, Дом правительства России и Москвы, МГУ имени Ломоносова, храм Христа Спасителя, сталинки, Экспоцентр, Воробьевы горы и другие достопримечательности Москвы. Прекрасно виден Кремль - до него около 4 км. Вас впечатлит вид на окружающие небоскребы - Evolution Tower, Башню Федерацию Восток, Меркурий, Евразию. Также будет время на самостоятельный осмотр площадки.</p>
                                     <p class="fa fa-location-arrow ">г. Москва, Пресненская набережная, 6, стр.2 (Башня "Империя"), 58 этаж</p>
                                     <img src="images/entertaiment/smotra1.jpg">
                                 </div>
                                 <div class="sticker-left sticker-danger text-center" data-sticker="Формула кино">
                                     <p>«Формула Кино Сити» - это высокотехнологичный кинотеатр в Москва-Сити. В нем 10 залов и 1870 посадочных мест(177 + 230 + 208 + 231 + 73 + 232 + 232 + 232 + 177 + 78). Для посетителей доступны кинобар, кафе и кафе IMAX sapphire в которых вы сможете купить чипсы, сэндвичи, хрустящий поп-корн, мороженое и десерты, кофе, чай, молочные коктейли, прохладительные напитки. </p>
                                     <p class="fa fa-location-arrow "> г. Москва, Пресненская набережная, 2 (ТРЦ Афимолл), 5 этаж</p>
                                     <img src="images/entertaiment/cinema.jpg">
                                 </div>
                             </div>
                             <div class="col-sm-6 entertainment-right">
                                 <p>Для детей</p>
                                 <div class="sticker-left" data-sticker="Космик">
                                     <p>Просторный зал для бильярда со столами для игры в пирамиду и пул, боулинг с использованием современной концепции boutique, магазины аксессуаров для боулинга и бильярда (магазины «Pro-shop»), СПОРТ-кафе с широкоэкранными дисплеями и прямыми спортивными трансляциями, детские Игротеки, пивной ресторан, семейное кафе «Горошек» - приходите и выбирайте такой вид отдыха, который нравится Вам.</p>
                                     <p class="fa fa-location-arrow ">г. Москва, Пресненская набережная, 2 (ТРЦ Афимолл), 4 этаж</p>
                                     <img src="images/entertaiment/kosmik.jpg">
                                 </div>
                                 <div class="sticker-left sticker-info" data-sticker="Детская комната">
                                    <p>Это место является приятным сюрпризом для родителей. Оставив своих детей в руках опытных аниматоров посетители торгового комплекса смогут налегке совершить покупки. Чадо сможет находится в ней в интервале от одного до четырех часов, цена в будние дни составляет 300 рублей в час. По выходным и праздничным дням - 400 рублей в час.  Возраст детей, которые принимаются в игровую комнату от 2 до 8 лет.</p>
                                    <p class="fa fa-location-arrow ">г. Москва, Пресненская набережная, 2 (ТРЦ Афимолл), 4 этаж</p>
                                    <img src="images/entertaiment/kids-room.jpeg"> 
                                 </div>
                                 <div class="sticker-left sticker-danger text-center" data-sticker="Мастерславль">
                                     <p>Крупнейший игровой проект для детей в России, развивающий в интерактивной форме. Это мини-город со своей инфраструктурой. В основу вошли наилучшие образцы социального обустройства. Возраст для посещения: от 5 до 15 лет.</p>
                                     <p class="fa fa-location-arrow ">г. Москва, Пресненская набережная, 4к1 (около Башни Эволюция), -2 этаж</p>
                                    <img src="images/entertaiment/masterslavl.jpg">
                                 </div>
                             </div>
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