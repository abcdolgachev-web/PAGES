<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='<meta name="robots" content="noindex, follow">';
?>
<?php
    $title = "МОСКВА СИТИ - Страница не найдена";
    $description = "Страница не найдена";
include 'components/head.php';
?>
	<body id="top">
<?php include 'components/yandexMetrika.php'; ?>  
    
<?php include 'components/preloader.php'; ?>

<?php include 'components/header.php'; ?>

<?php include 'components/navigation.php'; ?>

  
    	<!-- end servie -->
        <!--Crumbs start-->
    	<div class="container">
            <ul class="crumbs-menu">
                <li><a href="/" title="Сайт ММДЦ Москва Сити">Москва Сити</a></li>
                <li><a href="/404" class="crumbs-menu_active">Страница не найдена</a></li>
            </ul>
        </div>
        <!--Crumbs end-->
    	<!-- start service -->
    	<section id="service" class="serv-description">
    		<div class="container">
    			<div class="row">
    				<div class="col-md-12">
    					<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Такой страницы не существует</span></h1>
    				</div>
    				<div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
    					<p>
                        Похоже, этот адрес был удалён или изменён. Но на сайте Москва-Сити вы можете найти актуальные предложения по аренде и продаже офисов, апартаментов, торговых помещений и машиномест, а также информацию о зданиях, инфраструктуре, управляющей компании, ресторанах, гостиницах, конференц-залах и площадках для мероприятий.
                        Чтобы подобрать подходящий вариант, позвоните по номеру: <a href="tel:+7 (495) 748-40-88">+7 (495) 748-40-88</a> или вернитесь на главную страницу сайта.
</p>
<a class="forpdf" href="/" title="Moscow City Towers: Сайт недвижимости Москва Сити">Вернуться на главную</a>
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