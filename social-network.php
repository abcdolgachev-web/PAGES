<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='';
?>
<?php
    $title = "Социальные сети о Москва-Сити — полезные сообщества и видео";
    $description = "Подборка сообществ ВКонтакте и видеоканалов RuTube о Москва-Сити: новости ММДЦ, жизнь в башнях, обзоры офисов, апартаментов и паркинга.";
    $keywords = "Москва Сити социальные сети ВКонтакте RuTube сообщества ММДЦ новости башни офисы апартаменты паркинг";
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
                <li><a href="/social-network" class="crumbs-menu_active">Социальные сети</a></li>
            </ul>
        </div>
        <!--Crumbs end-->
    	
    	<!-- start service -->
    	<section id="service" class="serv-social">
    		<div class="container">
    			<div class="row">
    				<div class="col-md-12">
    					<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Социальные сети <span>о Москва-Сити</span></h1>
    					<h3 style="text-align: center;">Полезные сообщества и видеоканалы о жизни и недвижимости в Москва‑Сити</h3>
    				</div>
    				<div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
    					<p class="opistext opistextmarb">
                            Мы переводим наши онлайн‑активности в российские социальные сети. Скоро у Moscow City Towers появятся обновлённые официальные каналы во ВКонтакте и на RuTube с привычным контентом о башнях и рынке недвижимости, а от использования прежних площадок мы сознательно отказались.
                        </p>
                        <p>
                            Ниже представлены внешние проекты, не принадлежащие Moscow City Towers. Мы не отвечаем за публикуемый там контент, но считаем эти ресурсы полезными для ориентирования в ММДЦ «Москва‑Сити», выбора офисов, апартаментов и парковки.
                        </p>
                        <p>
                            За индивидуальным подбором объектов и консультацией по ставкам аренды и продаже офисов, апартаментов и парковочных мест вы всегда можете обратиться напрямую к специалистам Moscow City Towers через формы на сайте или онлайн‑чат.
                        </p>
    				</div>

                    <div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.9s">
                        <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">Сообщества ВКонтакте о<span> Москва-Сити</span></h2>
                        <div class="table-buidings">
                            <div class="table-wrapper">
                                <table class="buid">
                                    <thead>
                                        <tr>
                                            <th>№</th>
                                            <th>Название сообщества</th>
                                            <th>Описание</th>
                                            <th>Ссылка</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>ММДЦ «Москва‑Сити»</td>
                                            <td>Информационное сообщество делового центра: новости района, мероприятия, общая информация о комплексе.</td>
                                            <td><a href="https://vk.com/moscowcityofficial" target="_blank">vk.com/moscowcityofficial</a></td>
                                        </tr>
                                        <tr>
                                            <td>2.</td>
                                            <td>Москва‑Сити Official</td>
                                            <td>Публикации о жизни в башнях, инфраструктуре, событиях и возможностях для резидентов Москва‑Сити.</td>
                                            <td><a href="https://vk.com/citymoscowru" target="_blank">vk.com/citymoscowru</a></td>
                                        </tr>
                                        <tr>
                                            <td>3.</td>
                                            <td>Москва Сити (Moscow City)</td>
                                            <td>Сообщество о районе Москва‑Сити: фото, обсуждения, новости для гостей и жителей делового квартала.</td>
                                            <td><a href="https://vk.com/moscowcity_1" target="_blank">vk.com/moscowcity_1</a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="1.1s">
                        <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">Видео о<span> Москва-Сити</span> на RuTube</h2>
                        <div class="table-buidings">
                            <div class="table-wrapper">
                                <table class="buid">
                                    <thead>
                                        <tr>
                                            <th>№</th>
                                            <th>Канал</th>
                                            <th>Тематика</th>
                                            <th>Ссылка</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>Москва‑Сити Онлайн</td>
                                            <td>Видеоролики о башнях, инфраструктуре, недвижимости и событиях в деловом центре «Москва‑Сити».</td>
                                            <td><a href="https://rutube.ru/channel/26827491/" target="_blank">rutube.ru/channel/26827491</a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

    			</div>
    		</div>
    	</section>
    	<!-- end service -->    	    	
    	    	    	
        <!-- start about -->
		<section id="about">
			<div class="container">


<div class="row">
    <div class="col-md-12">
        <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">Полезная информация о<span> сообществах</span></h2>
    </div>

    <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="media">
            <div class="media-heading-wrapper">
                <div class="media-object pull-left">
                    <i class="fa fa-users"></i>
                </div>
                <h3 class="media-heading">Зачем подписываться</h3>
            </div>
            <div class="media-body">
                <p>Сообщества о Москва‑Сити помогают следить за новостями района, атмосферой башен и событиями для резидентов, не заходя каждый день на сайты и порталы недвижимости.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="0.9s">
        <div class="media">
            <div class="media-heading-wrapper">
                <div class="media-object pull-left">
                    <i class="fa fa-newspaper-o"></i>
                </div>
                <h3 class="media-heading">Что там публикуют</h3>
            </div>
            <div class="media-body">
                <p>В соцсетях о Москва‑Сити обычно публикуют новости ММДЦ, фото башен, анонсы мероприятий и обзоры офисов, апартаментов и паркинга с актуальными комментариями.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="media">
            <div class="media-heading-wrapper">
                <div class="media-object pull-left">
                    <i class="fa fa-comments"></i>
                </div>
                <h3 class="media-heading">Как использовать</h3>
            </div>
            <div class="media-body">
                <p>Подписавшись на сообщества, вы можете задавать вопросы, читать отзывы резидентов, смотреть реакции на новости и лучше понимать реальную жизнь и спрос в Москва‑Сити.</p>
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
