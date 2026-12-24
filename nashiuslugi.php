<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='';
?>
<?php
    $title = "МОСКВА СИТИ - Наши услуги";
    $description = "Полезная и интересная информация о Московском международном деловом центре МОСКВА-СИТИ";
    $keywords = "ММДЦ Москва Сити, Описание, технические характеристики здания Москва Сити. все здания москва сити, ммдц москва сити, moscow city";
include 'components/head.php';
?>
	<body id="top">
<?php include 'components/yandexMetrika.php'; ?>  
    
<?php include 'components/preloader.php'; ?>

<?php include 'components/header.php'; ?>

<?php include 'components/navigation.php'; ?>

    	<!-- end servie -->
    	<div class="container">
            <ul class="crumbs-menu">
                <li><a href="/">МОСКВА-СИТИ</a></li>
                <li><a href="/kontakty">Контакты</a></li>
                <li><a href="/nashiuslugi" class="crumbs-menu_active">Наши услуги</a></li>
            </ul>
        </div>
    	
    	<!-- start service -->
    	<section id="service" class="serv-nashiuslugi">
    		<div class="container">
    			<div class="row">
    				<div class="col-md-12">
    					<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Наши услуги</h1>
    				</div>
    				<div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
    					<p class="opistext opistextmarb">Московский Междунарожный Деловой Центр <span>«Москва Сити»</span> (Moscow City) — крупнейший деловой, культурный и архитектурный центр в России, имеющий мировое значение, совмещающий интересы российских и зарубежных компаний. Деловой центр Москва-Сити включает в себя бизнес-центры, офисно-жилые здания и многофункциональные комплексы, соединяющие все необходимое для бизнеса, отдыха и развлечений.</p>
    				</div>
                    <div class="col-md-7 wow fadeIn imgusl" data-wow-offset="50" data-wow-delay="0.6s">
                        <img src="images/Neva-Towers.jpg" alt="">
                    </div>
                    <div class="col-md-5 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
    					<p class="opistext">Уникальное расположение <span>МДЦЦ Москва Сити </span> на Пресненской набережной вблизи известных достопримечательностей Москвы, таких как Дом Правительства РФ, Центр Международной Торговли, гостиница «Украина» реализовано не случайно. Удобство месторасположения обеспечивается с точки зрения транспортной доступности наличием главных автомобильных магистралей: ТТК, Новый Арбат, Кутузовский проспект.</p>
    					<p>Москва-Сити — это уникальный комплекс бизнес-центров, который находится в процессе постоянного развития, но уже, безусловно, стал достопримечательностью столицы. На сегодняшний день проект Москва-Сити можно считать самым перспективной и уникальной идеей среди всех без исключения архитектурных проектов России. Главная идея застройщика Москва-Сити — создать такой деловой квартал, который станет не только центром бизнеса, но и развлечений для огромного мегополиса, такого коим является Москва - столица России.</p>
                    </div>
                    
                    <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
						<div class="media">
							<div class="media-heading-wrapper">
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
    	<!-- end servie -->

<?php include 'components/contacts.php'; ?>

<?php include 'components/footer.php'; ?>

<?php include 'components/jivosite.php'; ?>

	</body>
</html>