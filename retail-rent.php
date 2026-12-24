<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "RealEstateAgent",
      "@id": "https://moscow-city-towers.ru/retail-rent/#organization",
      "name": "Moscow City Towers — Ритейл аренда в Москва-Сити",
      "url": "https://moscow-city-towers.ru/retail-rent",
      "logo": "https://moscow-city-towers.ru/logo.png",
      "telephone": "+7 (495) 748-40-88",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Пресненская набережная, д. 12",
        "addressLocality": "Москва",
        "postalCode": "123112",
        "addressCountry": "RU"
      },
      "openingHoursSpecification": [
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
          "opens": "10:00",
          "closes": "18:00"
        }
      ],
      "priceRange": "50000RUB - 1140000RUB"
    },
    {
      "@type": "WebPage",
      "@id": "https://moscow-city-towers.ru/retail-rent/#webpage",
      "url": "https://moscow-city-towers.ru/retail-rent",
      "name": "Ритейл аренда в Москва-Сити без комиссии | Ставки от 50 000 руб/м²",
      "description": "Прямая ритейл аренда класса А+ в башнях Москва Сити. Подбор в день обращения, без комиссии, юридический аудит.",
      "breadcrumb": { "@id": "https://moscow-city-towers.ru/retail-rent/#breadcrumb" }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://moscow-city-towers.ru/retail-rent/#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@id": "https://moscow-city-towers.ru/",
            "name": "Главная"
          }
        },
        {
          "@type": "ListItem",
          "position": 2,
          "item": {
            "@id": "https://moscow-city-towers.ru/retail-rent",
            "name": "Ритейл аренда"
          }
        }
      ]
    },
    {
      "@type": "Service",
      "serviceType": "Аренда коммерческой недвижимости",
      "provider": { "@id": "https://moscow-city-towers.ru/retail-rent/#organization" },
      "areaServed": {
        "@type": "City",
        "name": "Москва"
      },
      "offers": {
        "@type": "AggregateOffer",
        "priceCurrency": "RUB",
        "lowPrice": "50000",
        "highPrice": "1140000",
        "offerCount": "7",
        "description": "Стоимость ритейл аренды за м² в год"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Какова стоимость ритейл аренды в Москва-Сити в год?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ставки аренды в ММДЦ Москва-Сити варьируются от 50 000 до 1 140 000 рублей за квадратный метр в год, в зависимости от башни и качества отделки."
          }
        },
        {
          "@type": "Question",
          "name": "Нужно ли платить комиссию при аренде ритейла?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Нет, Moscow City Towers работает напрямую с собственниками и управляющими компаниями. Ритейл аренда предоставляется без агентских комиссий и скрытых платежей."
          }
        }
      ]
    }
  ]
}
</script>

';
?>
<?php
    $title = "Ритейл аренда в Москва-Сити 2026: Без комиссии, ставки от 50 000 ₽ за кв.метр в год.";
    $description = "Снять ритейл в Москва-Сити без комиссии: актуальные предложения 2026 года. Ставки от 50 000 ₽. Подбор за 1 день, прямые договоры от собственников. Звоните ✆ +7 (495) 748-40-88!";
?>
<?php include 'components/head.php'; ?>

    <body id="top">
        <?php include 'components/yandexMetrika.php'; ?>

        <?php include 'components/preloader.php'; ?>

        <?php include 'components/header.php'; ?>

        <?php include 'components/navigation.php'; ?>

        <!--Crumbs start-->
        <div class="container">
            <ul class="crumbs-menu">
                <li><a href="/">МОСКВА-СИТИ</a></li>
                <li><a href="/retail-rent" class="crumbs-menu_active">Ритейл аренда в Москва Сити</a></li>
            </ul>
        </div>
        <!--Crumbs end-->

        <!-- start about -->
        <section id="portfoliomix" class="port-arenda">
            <div class="container">
<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Аренда</span> ритейла в Москва Сити</h1>
    <h6 class="text-center">Снять ритейл в Москва‑Сити от собственника без комиссии: от 50 000 ₽ за м² в год</h6>

                <div class="row">
                    <?php 
                    $filter_form='retail_arenda';
                    include 'components/filter_form.php'; ?>
                    <div id="portfolio-items" class="portfolio-items wow fadeInUpQuick">

  <div class="mixtit">
<?php include 'components/count-mix.php'; ?>
 </div>

<?php include 'components/RENT-RETAIL.php'; ?>

                    </div>
                </div>
            </div>
        </section>
        <!-- end about -->
        

        <!-- start about -->
<section id="about" class="arendfa">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Аренда</span> торговых помещений в Москва-Сити — напрямую от собственников</h1>
        <div class="seo-intro-text">
          <p>Moscow City Towers выступает в качестве профильного эксперта и независимого оператора по аренде торговой недвижимости и ритейл-площадей в ММДЦ «Москва-Сити», предоставляя арендаторам и инвесторам эксклюзивный доступ к актуальной базе вакантных лотов напрямую от собственников и управляющих компаний без агентских комиссий и скрытых переплат. В нашем портфеле сосредоточено более 200 верифицированных объектов класса А+ в знаковых небоскрёбах («Федерация», «ОКО», Mercury Tower, «Империя», IQ-квартал, «Город Столиц», Neva Towers) под retail-форматы: помещения на первых этажах, входные группы, галереи, атриумы, зоны под кафе и рестораны, шоурумы, банковские отделения, сервисные и фуд-ритейл-концепции. Ориентировочные ставки — от 50 000 до 250 000 руб./м² в год в зависимости от этажа, пешеходного трафика, витринности и зоны. Мы обеспечиваем оперативное формирование персонального шорт-листа объектов в день вашего обращения, детально анализируя параметры локации, пешеходные и офисные потоки, витринные характеристики, высоту потолков, электрическую мощность, возможность размещения вывески и требования к вентиляции. Также берем на себя полное юридическое сопровождение сделки, профессиональный аудит договоров аренды и согласование максимально выгодных условий по арендным каникулам и fit-out. Команда экспертов сопровождает клиента на всех этапах — от первичной презентации и технического аудита помещения до открытия и ввода объекта в эксплуатацию, гарантируя прозрачность условий и юридическую чистоту каждого лота.<br><br>
          <b>Для получения детализированного коммерческого предложения и бронирования времени просмотра свяжитесь с департаментом аренды по телефону +7 (495) 748-40-88 или через форму на сайте в рабочие часы (будни с 10:00 до 18:00).</b>
          </p>
        </div>
      </div>

      <div class="clear" style="margin-bottom:30px;"></div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-subway"></i>
        <h4><strong>Метро: Международная</strong></h4>
        <p>Москва-Сити в 2 минутах пешком от станции «Международная» (Филёвская линия). Также рядом — «Деловой центр» (Калининская, Рублёвское шоссе) и «Выставочная» (Филёвская), что обеспечивает высокий пешеходный и офисный трафик, включая сотрудников, туристов и посетителей Афимолл Сити.</p>
      </div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-road"></i>
        <h4><strong>Паркинг</strong></h4>
        <p>Для гостей и арендаторов доступны три парковки: наземная на территории Сити, подземная в Афимолл Сити и муниципальная вдоль Пресненской набережной. Количество мест ограничено, рекомендуется бронирование — особенно для ритейл-объектов с высоким клиентским потоком.</p>
      </div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-file-text-o"></i>
        <h4><strong>Налоговая</strong></h4>
        <p>Все объекты ММДЦ «Москва-Сити» находятся в юрисдикции ИФНС №3 по г. Москве. Это упрощает регистрацию юридических адресов и взаимодействие с налоговыми органами для компаний-арендаторов торговых помещений.</p>
      </div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-line-chart"></i>
        <h4><strong>Ставка аренды</strong></h4>
        <p>Средняя ставка аренды торговых помещений в Москва-Сити зависит от формата, этажа, зоны трафика и витринности. Точные условия предоставим расчётом под ваш запрос.</p>
      </div>
    </div>
  </div>
</section>
<!-- end about -->


        <?php include 'components/contacts.php'; ?>

        <?php include 'components/footer.php'; ?>

        <?php include 'components/jivosite.php'; ?>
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
        
        <?php if (isset($_GET['tower'])):?>
        <script>
$(document).ready(function(){
    
    $('.mix').each(function(){
        if ($(this).attr('data-mybash') != "<?php echo $_GET['tower']; ?>" && "<?php echo $_GET['tower']; ?>" != "") {
            $(this).remove();
        }
        if ($(this).attr('data-myorder') < <?php echo floatval(str_replace(' ', '', $_GET['squareOt'])); ?> || $(this).attr('data-myorder') > <?php echo floatval(str_replace(' ', '', $_GET['squareDo'])); ?>) {
            $(this).remove();
        }
        if ($(this).attr('data-myfloor') < <?php echo floatval(str_replace(' ', '', $_GET['floorOt'])); ?> || $(this).attr('data-myfloor') > <?php echo floatval(str_replace(' ', '', $_GET['floorDo'])); ?>) {
            $(this).remove();
        }
        if ($(this).attr('data-myprice2') < <?php echo floatval(str_replace(' ', '', $_GET['priceOt'])); ?> || $(this).attr('data-myprice2') > <?php echo floatval(str_replace(' ', '', $_GET['priceDo'])); ?>) {
            $(this).remove();
        }
    })
    if ($('.mix').length==$('.mix.d-none').length) {
        $('#portfolio-items').append('<div class="no-result"><h4>По вашему запросу не найдено предложений</h4><a class="btn btn-default btnplus" href="/">Изменить параметры поиска</a></div>');
    }
})
	</script>
    <?php else: ?>
        <script>
$(document).ready(function(){
$('.f-metr-filter').click();
$('.metr-filter[data-filter=".200-400"]').click();
})
	</script>
<?php endif; ?>

    </body>

</html>
