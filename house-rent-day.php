<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='';
?>
<?php
    $title = "МОСКВА СИТИ - Аренда апартаментов посуточно";
    $description = "Посуточная аренда апартаментов в Москва-Сити. Выбирайте апартаменты или квартиру в Москва Сити, которую можно снять на сутки или несколько дней.";
    $keywords = "апартаменты посуточно москва сити, снять квартиру в москва сити на сутки, аренда апартаментов москва сити посуточно цена, посуточная аренда москва сити без посредников, снять апартаменты в башне федерация посуточно, апартаменты око на сутки, город столиц посуточно, апартаменты в москва сити для вечеринки, свидание в москва сити на сутки, апартаменты с джакузи москва сити посуточно, снять номер в москва сити на сутки, апартаменты для дня рождения москва сити, видовые апартаменты на сутки в сити, люкс апартаменты москва сити аренда на день";
include '../components/head.php';
?>
	<body id="top">
	
	<?php include '../components/yandexMetrika.php'; ?>
	<?php include '../components/preloader.php'; ?>
	<?php include '../components/header.php'; ?>
	<?php include '../components/navigation.php'; ?>

        	<!-- end servie -->
            <div class="container">
            <ul class="crumbs-menu">
                <li><a href="/">МОСКВА-СИТИ</a></li>
                <li><a href="/house">Жилые апартаменты</a></li>
                <li><a href="/house/house-rent-day" class="crumbs-menu_active" title="Апартаменты в Москва Сити с посуточной оплатой">Аренда апартаментов посуточно</a></li>
            </ul>
        </div>
        <!--Crumbs end-->

<?php if ($_GET['bash']=='gstm') { ?>
    <script>
$(window).on('load', function(){
$('.f-bash-filter').click();
$('.bash-filter[data-filter=".gstm"]').click();
})
	</script>
    <?php } else if ($_GET['bash']=='fed') { ?>

        <script>
$(window).on('load', function(){
$('.f-bash-filter').click();
$('.bash-filter[data-filter=".fed"]').click();
})
	</script>
    <?php } else if ($_GET['bash']=='mer') { ?>

<script>
$(window).on('load', function(){
$('.f-bash-filter').click();
$('.bash-filter[data-filter=".mer"]').click();
})
</script>
<?php } else if ($_GET['bash']=='oko') { ?>

<script>
$(window).on('load', function(){
$('.f-bash-filter').click();
$('.bash-filter[data-filter=".oko"]').click();
})
</script>
<?php } else { ?>

        <script>
$(window).on('load', function(){
$('.f-metr-filter').click();
$('.metr-filter[data-filter=".50-100"]').click();
})
	</script>
        <?php }  ?>
        <!-- start about -->
        <section id="portfoliomix" class="port-arenda">
            <div class="container">
                <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Аренда</span> апартаментов посуточно</h1>

                <div class="row">
                 <?php 
                 $filter_form='house_arenda';
                 include '../components/filter_form.php'; ?>
                
                    <div id="portfolio-items" class="portfolio-items wow fadeInUpQuick">

   <div class="mixtit">
<?php include '../components/count-mix.php'; ?>
 </div>


                          <!--      Башня Око     -->
  <div class="mix oko 50" 
                                        data-mybash="oko"
                                        data-myorder="40"  
                                        data-myfloor="10" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/oko/sutki/40-sutki" title="Снять апартаменты  40 м2 на сутки в Москва Сити" target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 40 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/40.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 40 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>10</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>40 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->

                        <!--      Башня Око     -->
  <div class="mix oko 50-100" 
                                        data-mybash="oko"
                                        data-myorder="50"  
                                        data-myfloor="16" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/oko/sutki/50-sutki" title="Снять апартаменты  50 м2 на сутки в Москва Сити"  target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 50 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/50.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 50 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>16</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>50 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->

                          <!--      Башня Око     -->
  <div class="mix oko 50-100" 
                                        data-mybash="oko"
                                        data-myorder="50"  
                                        data-myfloor="16" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/oko/sutki/50_2-sutki" title="Снять апартаменты 50 м2 на сутки в Москва Сити"  target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 50 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/50_2.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 50 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>16</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>50 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->

  <!--      Башня Федерация     -->
  <div class="mix fed 50-100" 
                                        data-mybash="fed"
                                        data-myorder="76"  
                                        data-myfloor="54" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/fed/sutki/76-sutki" title="Снять апартаменты 76 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 76 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/76.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 76 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>54</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>76 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->
                        
<!--      Башня Око     -->
<div class="mix oko 50-100" 
                                        data-mybash="oko"
                                        data-myorder="70"  
                                        data-myfloor="16" 
                                        data-myprice2="17600">
                            <figure>
                                <a href="/house/oko/sutki/70-sutki" title="Снять апартаменты 70 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 70 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/70.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 70 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>17 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>16</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>70 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->


                           <!--      Башня Город Столиц Москва             -->
                           <div class="mix gstm 50-100" 
                                        data-mybash="gstm"
                                        data-myorder="78"  
                                        data-myfloor="30" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/capital/sutki/78-sutki" title="Снять апартаменты 78 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 78 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/78.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 78 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>30</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>78 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->

                        <!--      Башня Око     -->
  <div class="mix oko 50-100" 
                                        data-mybash="oko"
                                        data-myorder="80"  
                                        data-myfloor="10" 
                                        data-myprice2="30500">
                            <figure>
                                <a href="/house/oko/sutki/80-sutki" title="Снять апартаменты 80 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 80 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/80.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 80 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>30 500 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>10</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>80 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->

                          <!--      Башня Федерация     -->
  <div class="mix fed 50-100" 
                                        data-mybash="fed"
                                        data-myorder="80"  
                                        data-myfloor="54" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/fed/sutki/80-sutki" title="Снять апартаменты 80 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 80 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/80.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 80 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>54</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>80 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->

                        <!--      Башня Око     -->
<div class="mix oko 50-100" 
                                        data-mybash="oko"
                                        data-myorder="85"  
                                        data-myfloor="15" 
                                        data-myprice2="21200">
                            <figure>
                                <a href="/house/oko/sutki/85-sutki" title="Снять апартаменты 85 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 85 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/85.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 85 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>21 200 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>15</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>85 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->

                                                   <!--      Башня Город Столиц Москва             -->
                                                   <div class="mix gstm 50-100" 
                                        data-mybash="gstm"
                                        data-myorder="90"  
                                        data-myfloor="48" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/capital/sutki/90-sutki" title="Снять апартаменты 90 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 90 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/90.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 90 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>48</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>90 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->

                        <!--      Башня Око     -->
<div class="mix oko 50-100" 
                                        data-mybash="oko"
                                        data-myorder="95"  
                                        data-myfloor="17" 
                                        data-myprice2="25700">
                            <figure>
                                <a href="/house/oko/sutki/95-sutki" title="Снять апартаменты 95 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 95 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/95.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 95 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>25 700 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>17</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>95 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->

                         <!--      Башня Меркурий    -->
                         <div class="mix mer 50-100" 
                                        data-mybash="mer"
                                        data-myorder="98"  
                                        data-myfloor="58" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/mercury/sutki/98-sutki" title="Снять апартаменты 98 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 98 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/98.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 98 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>58</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>98 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                                                   <!--      Башня Город Столиц Москва             -->
                                                   <div class="mix gstm 50-100" 
                                        data-mybash="gstm"
                                        data-myorder="100"  
                                        data-myfloor="53" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/capital/sutki/100-sutki" title="Снять апартаменты 100 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 100 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/100.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 100 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>53</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>100 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->


                         <!--      Башня Меркурий    -->
                         <div class="mix mer 50-100" 
                                        data-mybash="mer"
                                        data-myorder="100"  
                                        data-myfloor="43" 
                                        data-myprice2="15000">
                            <figure>
                                <a href="/house/mercury/sutki/100-sutki" title="Снять апартаменты 100 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 100 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/100.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 100 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>15 000 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>43</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>100 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                         <!--      Башня Меркурий    -->
                         <div class="mix mer 50-100" 
                                        data-mybash="mer"
                                        data-myorder="100"  
                                        data-myfloor="54" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/mercury/sutki/100_2-sutki" title="Снять апартаменты 100 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 100 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/100_2.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 100 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>54</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>100 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                         <!--      Башня Меркурий    -->
                         <div class="mix mer 100-200" 
                                        data-mybash="mer"
                                        data-myorder="101"  
                                        data-myfloor="43" 
                                        data-myprice2="15000">
                            <figure>
                                <a href="/house/mercury/sutki/101-sutki" title="Снять апартаменты 101 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 101 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/101.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 101 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>15 000 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>43</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>101 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                         <!--      Башня Меркурий    -->
                         <div class="mix mer 100-200" 
                                        data-mybash="mer"
                                        data-myorder="108"  
                                        data-myfloor="43" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/mercury/sutki/108-sutki" title="Снять апартаменты 108 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 108 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/108.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 108 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>43</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>108 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                          <!--      Башня Око     -->
<div class="mix oko 100-200" 
                                        data-mybash="oko"
                                        data-myorder="110"  
                                        data-myfloor="16" 
                                        data-myprice2="41200">
                            <figure>
                                <a href="/house/oko/sutki/110-sutki" title="Снять апартаменты 110 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 110 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/oko/110.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 110 кв.м в башне Око" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>41 200 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>16</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>110 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Око</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, 21с1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Око    -->

                                          <!--      Башня Меркурий    -->
                                          <div class="mix mer 100-200" 
                                        data-mybash="mer"
                                        data-myorder="110"  
                                        data-myfloor="47" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/mercury/sutki/110-sutki" title="Снять апартаменты 110 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 110 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/110.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 110 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>47</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>110 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                         <!--      Башня Меркурий    -->
                         <div class="mix mer 100-200" 
                                        data-mybash="mer"
                                        data-myorder="112"  
                                        data-myfloor="46" 
                                        data-myprice2="15000">
                            <figure>
                                <a href="/house/mercury/sutki/112-sutki" title="Снять апартаменты 112 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 112 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/112.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 112 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>15 000 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>46</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>112 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                                                                           <!--      Башня Город Столиц Москва             -->
                                                                           <div class="mix gstm 100-200" 
                                        data-mybash="gstm"
                                        data-myorder="115"  
                                        data-myfloor="64" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/capital/sutki/115-sutki" title="Снять апартаменты 115 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 115 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/115.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 115 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>64</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>115 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->

                          <!--      Башня Федерация     -->
                          <div class="mix fed 100-200" 
                                        data-mybash="fed"
                                        data-myorder="130"  
                                        data-myfloor="56" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/fed/sutki/130-sutki" title="Снять апартаменты 130 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 130 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/130.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 130 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>56</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>130 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->

                                                  <!--      Башня Федерация     -->
                                                  <div class="mix fed 100-200" 
                                        data-mybash="fed"
                                        data-myorder="139"  
                                        data-myfloor="56" 
                                        data-myprice2="13600">
                            <figure>
                                <a href="/house/fed/sutki/139-sutki" title="Снять апартаменты 139 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 139 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/139.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 139 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>от 13 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>56</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>139 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->


                                                                         <!--      Башня Федерация     -->
                                                                         <div class="mix fed 100-200" 
                                        data-mybash="fed"
                                        data-myorder="169"  
                                        data-myfloor="56" 
                                        data-myprice2="21600">
                            <figure>
                                <a href="/house/fed/sutki/169-sutki" title="Снять апартаменты 169 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 169 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/169.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 169 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>21 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>56</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>169 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->

         <!--      Башня Город Столиц Москва             -->
                     <div class="mix gstm 100-200" 
                                        data-mybash="gstm"
                                        data-myorder="185"  
                                        data-myfloor="25" 
                                        data-myprice2="15000">
                            <figure>
                                <a href="/house/capital/sutki/185-sutki" title="Снять апартаменты 185 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 185 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/185.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 185 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>15 000 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>25</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>185 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->

                         <!--      Башня Город Столиц Москва             -->
                         <div class="mix gstm 100-200" 
                                        data-mybash="gstm"
                                        data-myorder="200"  
                                        data-myfloor="32" 
                                        data-myprice2="15000">
                            <figure>
                                <a href="/house/capital/sutki/200-sutki" title="Снять апартаменты 200 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 200 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/200.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 200 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>15 000 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>32</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>200 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->

                        <!--      Башня Город Столиц Москва             -->
                        <div class="mix gstm 200-400" 
                                        data-mybash="gstm"
                                        data-myorder="210"  
                                        data-myfloor="48" 
                                        data-myprice2="16600">
                            <figure>
                                <a href="/house/capital/sutki/210-sutki" title="Снять апартаменты 210 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 210 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/210.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 210 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>16 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>48</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>210 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->

                        <!--      Башня Город Столиц Москва             -->
                        <div class="mix gstm 200-400" 
                                        data-mybash="gstm"
                                        data-myorder="220"  
                                        data-myfloor="23" 
                                        data-myprice2="20000">
                            <figure>
                                <a href="/house/capital/sutki/220-sutki" title="Снять апартаменты 220 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 220 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/220.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 220 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>20 000 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>23</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>220 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->


                         <!--      Башня Меркурий    -->
                         <div class="mix mer 200-400" 
                                        data-mybash="mer"
                                        data-myorder="220"  
                                        data-myfloor="47" 
                                        data-myprice2="20000">
                            <figure>
                                <a href="/house/mercury/sutki/220-sutki" title="Снять апартаменты 220 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 220 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/220.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 220 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>20 000 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>47</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>220 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->

                          <!--      Башня Город Столиц Москва             -->
                          <div class="mix gstm 200-400" 
                                        data-mybash="gstm"
                                        data-myorder="226"  
                                        data-myfloor="24" 
                                        data-myprice2="22900">
                            <figure>
                                <a href="/house/capital/sutki/226-sutki" title="Снять апартаменты 226 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 226 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/city-capital/226.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 226 кв.м в башне Город Столиц Москва" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>22 900 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>24</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>226 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Город Столиц</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">Пресненская набережная, д.8, cтр.1</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Город Столиц Москва    -->

                             <!--      Башня Федерация     -->
                             <div class="mix fed 200-400" 
                                        data-mybash="fed"
                                        data-myorder="300"  
                                        data-myfloor="55" 
                                        data-myprice2="36600">
                            <figure>
                                <a href="/house/fed/sutki/300-sutki" title="Снять апартаменты 300 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 300 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/300.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 300 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>36 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>55</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>300 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->

                             <!--      Башня Федерация     -->
                             <div class="mix fed 200-400" 
                                        data-mybash="fed"
                                        data-myorder="344"  
                                        data-myfloor="55" 
                                        data-myprice2="33300">
                            <figure>
                                <a href="/house/fed/sutki/344-sutki" title="Снять апартаменты 344 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 344 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/344.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 344 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>33 300 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>55</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>344 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->

                         <!--      Башня Федерация     -->
                         <div class="mix fed 400-700" 
                                        data-mybash="fed"
                                        data-myorder="530"  
                                        data-myfloor="54" 
                                        data-myprice2="40800">
                            <figure>
                                <a href="/house/fed/sutki/530-sutki" title="Снять апартаменты 530 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 530 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/fed/530.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 530 кв.м в башне Федерация" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>40 800 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>54</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>530 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Федерация</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 12</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                            <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Федерация    -->

                        <!--      Башня Меркурий    -->
                        <div class="mix mer 400-700" 
                                        data-mybash="mer"
                                        data-myorder="540"  
                                        data-myfloor="60" 
                                        data-myprice2="102600">
                            <figure>
                                <a href="/house/mercury/sutki/540-sutki" title="Снять апартаменты 540 м2 на сутки в Москва Сити"   target="_blank">
                                    <div class="custblock">

                                    <div class="type_rent">Аренда апартаментов 540 м<sup>2</sup></div>
                                    <img src="/images/real-estate/apartments-rent-daily/preview/mercury/540.jpg" alt="Аренда апартаментов в Москва Сити - Помещение 540 кв.м в башне Меркурий" >
                                    <div class="row">
                                        <div class="col-md-4">
                                        <b>102 600 ₽</b>
                                        <p>Аренда в сутки</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>60</b>
                                        <p>Этаж</p>
                                        </div>
                                        <div class="col-md-4">
                                        <b>540 м²</b>
                                        <p>Площадь</p>
                                        </div>

                                        <div class="col-md-12">
                                        <i class="fa fa-building"></i> <b>Меркурий</b><br><svg viewBox="0 0 16 16" height="15" width="15" aria-hidden="true" focusable="false" fill="#a9b7c0" class="StyledIconBase-sc-bdy9j4 hOAQto"><path d="M8 0a5 5 0 0 0-5 5c0 5 5 11 5 11s5-6 5-11a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"></path></svg><b class="fs80">1-й Красногвардейский проезд, д. 15</b>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <ul class="after-des-room">
                                        <li>с отделкой и мебелью</li>
                                        </ul>
                                    </div>

                                        <hr>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <!--    /  Башня Меркурий    -->



<!--    /  Башня Меркурий    -->


<!-- Без выбранных фильтров -->
<div class="col-md-12 mix_opis mix start_text">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Москва Сити на сутки <br> Номера, квартиры и апартаменты в башнях Сити</h1>
        <p class="opistext textjust">
        Посуточная аренда апартаментов в Москва-Сити без наценок и посредников: выберите формат, который вам ближе — апартаменты, квартиры или гостиничные номера с панорамными видами и высоким уровнем сервиса. В этом разделе вы можете снять жилье в Москва-Сити на сутки или несколько дней для командировки, визита в столицу, вечеринки или романтического вечера, а менеджеры бронирования подберут варианты под ваш запрос, вышлют актуальные фото, подробное описание, прайс на посуточное проживание и перечень включенных услуг. Забронировать проживание или записаться на просмотр апартаментов можно по телефону: +7 (495) 748-40-88 — работаем напрямую с собственниками, что гарантирует самые выгодные цены при сохранении высоких стандартов Москва-Сити.
        </p>
</div>

<!-- Башня око -->
<div class="col-md-12 mix_opis mix oko">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Посуточная аренда апартаментов <br> Башня <span>ОКО</span></h1>
        <p class="opistext textjust">
        За сутки в апартаментах башни ОКО в Москва-Сити вы успеете не только отдохнуть, но и провести яркое событие: деловую встречу, день рождения, приватную вечеринку или романтическое свидание с панорамными видами города. В шаговой доступности — ресторан авторской кухни SIX FLOOR и смотровая площадка на высоте 354 метров, куда можно подняться с компанией, продолжив вечер незабываемым видом мегаполиса. Гостям доступны услуги консьержа, организация кейтеринга, минибар и дополнительные опции размещения, которые подбираются под ваш сценарий проживания. Все детали по форматам мероприятий, доступным пакетам услуг и свободным апартаментам вы можете уточнить у менеджеров посуточной аренды по телефону: +7 (495) 748-40-88.
        </p>
</div>

<!-- Башня Меркурий -->
<div class="col-md-12 mix_opis mix mer">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Посуточная аренда в Москва Сити <br>Башня <span>Меркурий Тауэр</span></h1>
    <p class="opistext textjust">
    Элитные апартаменты «LX Mercury» в небоскребе «Меркурий Тауэр» в Москва-Сити — идеальный вариант для бизнес-командировок и статусных поездок: вы живете в самом центре деловой активности столицы, в ЦАО, с прямым доступом ко всей инфраструктуре Сити. В башне Меркурий расположены премиальная площадка MERCURY SPACE и арт-пространство @ILONA-K ARTSPACE, а сами апартаменты подходят как для работы, так и для насыщенного отдыха. Выбирайте одну из самых ярких башен Москва-Сити, чтобы снять апартаменты на сутки, совместить деловой график с комфортным проживанием и ярко провести время.

    </p>
</div>

<!-- Башня Федерация -->
<div class="col-md-12 mix_opis mix fed">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Посуточная аренда апартаментов<br> в Башне <span>Федерация</span></h1>
    <p class="opistext textjust">
    Посуточно предлагаем видовые апартаменты в Москва-Сити в башне «Федерация» — легендарном небоскребе и самом высоком здании Москвы, где лучше всего чувствуется настоящая атмосфера Сити. Апартаменты расположены на высоких этажах с 20 по 80, с панорамными окнами и впечатляющими видами, а вы сами выбираете, с какой высоты смотреть на Москву. Аренда на сутки в башне «Федерация Восток» отлично подходит для вечеринки с друзьями, яркого торжества или романтического свидания. В каждом апартаменте есть гостиная, объединенная с кухней, отдельная спальня, просторная ванная, Smart TV и все необходимые опции для комфортного мероприятия, а подробности по доступным форматам и датам можно уточнить у менеджеров посуточной аренды по телефону: +7 (495) 748-40-88.

    </p>
</div>

<!-- Башня Город Столиц -->
<div class="col-md-12 mix_opis mix gstm">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Квартира или апартаменты на сутки<br> в ЖК <span>Город Столиц</span></h1>
    <p class="opistext textjust">
    Планируете снять апартаменты в Москва-Сити на сутки и выбираете башню для проживания? Стильный многофункциональный комплекс «Город Столиц» предлагает видовые квартиры и апартаменты посуточно на этажах с 22 по 59, с панорамными окнами на набережную и водную гладь с одной стороны и на центр Москва-Сити со всеми его башнями с другой. Это идеальное место, чтобы в полной мере наслаждаться обзорными видами и архитектурой Сити, а актуальную информацию о доступных вариантах и бронировании на сутки или несколько дней можно уточнить в службе размещения по телефону: +7 (495) 748-40-88.
    </p>
</div>



<!-- МЕТРАЖ ДО 50-->
<div class="col-md-12 mix_opis mix 50">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Аренда апартаментов в Москва Сити<br>квартиры и апартаменты 20-50 м<sup>2</sup> на сутки</h1>
    <p class="opistext textjust">
    Планируете снять небольшие апартаменты в Москва-Сити на сутки и ищете оптимальный формат размещения? Мы предлагаем компактные, уютные апартаменты площадью до 50 м² с посуточной арендой на 1 или несколько дней, которые идеально подходят для романтического свидания, камерной вечеринки или приватного отдыха в башнях Москва-Сити. Актуальную информацию по доступным вариантам, башням и датам можно уточнить в отделе размещения по телефону: +7 (495) 748-40-88.
    </p>
</div>

<!-- МЕТРАЖ 50-100 -->
<div class="col-md-12 mix_opis mix 50-100">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Аренда апартаментов в Москва Сити<br>квартиры и апартаменты 50-100 м<sup>2</sup> на сутки</h1>
    <p class="opistext textjust">
Планируете снять апартаменты в Москва-Сити на сутки и выбираете башню для проживания? Обратите внимание на уютные видовые апартаменты площадью 50–100 м², которые доступны в посуточную аренду на 1 или несколько дней и отлично подходят для вечеринок, частных мероприятий и комфортного отдыха с панорамными видами на Сити. Актуальные варианты, свободные даты и башни, в которых представлены такие форматы, вы можете уточнить в отделе размещения по телефону: +7 (495) 748-40-88.
    </p>
</div>

<!-- МЕТРАЖ 100-200-->
<div class="col-md-12 mix_opis mix 100-200">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Аренда апартаментов в Москва Сити<br>квартиры и апартаменты 100-200 м<sup>2</sup> на сутки</h1>
    <p class="opistext textjust">
    Планируете арендовать просторные апартаменты в Москва Сити на сутки? Еще не выбрали башню для проживания? Мы предлагаем вашему вниманию небольшие апартаменты площадью 100 - 200 квадратных метров, которые можно арендовать посуточно. Это может быть аренда апартаментов в Москва Сити на сутки. При необходимости посуточную аренду апартаментов можно продлить до нескольких дней. Уточнить информацию о наличии предложений небольших апартаментов в Москва Сити с посуточным проживанием вы можете в отделе размещения по телефону: +7 (495) 748-40-88.
    </p>
</div>

<!-- МЕТРАЖ 200-400 -->
<div class="col-md-12 mix_opis mix 200-400">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Аренда апартаментов в Москва Сити<br>квартиры и апартаменты 200-400 м<sup>2</sup> на сутки</h1>
    <p class="opistext textjust">
    Планируете снять большие апартаменты в Москва-Сити на сутки и выбираете башню для проживания? Обратите внимание на видовые апартаменты площадью 200–400 м², которые доступны в посуточную аренду с возможностью продления еще на несколько дней — это удобный формат для масштабных мероприятий, праздников и размещения большой компании в самом центре Сити. Актуальные предложения по апартаментам этой категории, башням и свободным датам вы можете уточнить в отделе размещения по телефону: +7 (495) 748-40-88.
    </p>
</div>

<!-- МЕТРАЖ 400-700 -->
<div class="col-md-12 mix_opis mix 400-700">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">Аренда апартаментов в Москва Сити<br>квартиры и апартаменты 400 м<sup>2</sup> на сутки</h1>
    <p class="opistext textjust">
    Планируете снять самые вместительные апартаменты в Москва-Сити на сутки и выбираете башню для проживания? Обратите внимание на видовые апартаменты площадью до 700 м², которые доступны в посуточную аренду с возможностью продления еще на несколько дней — это формат для масштабных мероприятий, статусных приемов и проживания большой компании в самом центре деловой жизни столицы. Актуальные предложения по апартаментам этой категории, башням и свободным датам вы можете уточнить в отделе размещения по телефону: +7 (495) 748-40-88.
    </p>
</div>








                        </div>


                </div>
            </div>
        </section>
        <!-- end about -->
        

        <!-- start about -->
        <section id="about" class="arendfa">
            <div class="container">
                <div class="row">


<div class="col-md-3 col-sm-6 icn">
    <i class="fa fa-building"></i>
    <h4><strong>Выбор<br> башни</strong></h4>
    <p>ОКО, Федерация, Меркурий, Город Столиц и другие башни Москва-Сити — подберем апартаменты на сутки в нужном комплексе под вашу задачу: отдых, вечеринка, командировка.</p>
</div>

<div class="col-md-3 col-sm-6 icn">
    <i class="fa fa-eye"></i>
    <h4><strong>Панорамные<br> виды</strong></h4>
    <p>Посуточная аренда апартаментов с видами на Москва-реку, центр города и башни Москва-Сити на этажах с 20 по 80 и выше — выбирайте, с какой высоты смотреть на Москву.</p>
</div>

<div class="col-md-3 col-sm-6 icn">
    <i class="fa fa-bed"></i>
    <h4><strong>Форматы<br> размещения</strong></h4>
    <p>Небольшие студии от 20–50 м², комфортные апартаменты 50–100 м², просторные варианты 100–400+ м² — решения для романтических вечеров, мероприятий и отдыха большой компанией.</p>
</div>

<div class="col-md-3 col-sm-6 icn">
    <i class="fa fa-phone"></i>
    <h4><strong>Бронирование <br>без наценок</strong></h4>
    <p>Посуточная аренда напрямую от собственников, без комиссий и переплат. Забронируйте апартаменты или запишитесь на просмотр по телефону: +7 (495) 748-40-88.</p>
</div>




                </div>
            </div>
        </section>
        <!-- end about -->


                        <?php include '../components/contacts.php'; ?>

<?php include '../components/footer.php'; ?>

<?php include '../components/jivosite.php'; ?>
<script type="text/javascript">
var fActive = '';

function filterColor(color){
 if(fActive != color){
 $('.upr-button').filter('.'+color).show();
 $('.upr-button').filter(':not(.'+color+')').hide();
 fActive = color;
 }
}

$('.f-bash-filter').click(function(){ filterColor('bash-filter'); });
$('.f-metr-filter').click(function(){ filterColor('metr-filter'); });
$('.f-otd-filter').click(function(){ filterColor('otd-filter'); });

$('.f-all').click(function(){
 $('.upr-button').show();
 fActive = 'all';
});
</script>       

    </body>

</html>
