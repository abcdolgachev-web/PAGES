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
      "@id": "https://moscow-city-towers.ru/arenda/#organization",
      "name": "Moscow City Towers — Аренда офисов в Москва-Сити",
      "url": "https://moscow-city-towers.ru/arenda",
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
      "priceRange": "35000RUB - 180000RUB"
    },
    {
      "@type": "WebPage",
      "@id": "https://moscow-city-towers.ru/arenda/#webpage",
      "url": "https://moscow-city-towers.ru/arenda",
      "name": "Аренда офиса в Москва-Сити без комиссии | Ставки от 35 000 руб/м²",
      "description": "Прямая аренда офисов класса А+ в башнях Федерация, Око, Меркурий, Neva Towers. Более 200 лотов от собственников. Подбор в день обращения, без комиссии, юридический аудит.",
      "breadcrumb": { "@id": "https://moscow-city-towers.ru/arenda/#breadcrumb" }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://moscow-city-towers.ru/arenda/#breadcrumb",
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
            "@id": "https://moscow-city-towers.ru/arenda",
            "name": "Аренда офисов"
          }
        }
      ]
    },
    {
      "@type": "Service",
      "serviceType": "Аренда коммерческой недвижимости",
      "provider": { "@id": "https://moscow-city-towers.ru/arenda/#organization" },
      "areaServed": {
        "@type": "City",
        "name": "Москва"
      },
      "offers": {
        "@type": "AggregateOffer",
        "priceCurrency": "RUB",
        "lowPrice": "35000",
        "highPrice": "180000",
        "offerCount": "200",
        "description": "Стоимость аренды офисов за м² в год"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Какова стоимость аренды офиса в Москва-Сити в год?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ставки аренды в ММДЦ Москва-Сити варьируются от 35 000 до 180 000 рублей за квадратный метр в год, в зависимости от башни, этажа и качества отделки."
          }
        },
        {
          "@type": "Question",
          "name": "Нужно ли платить комиссию при аренде офиса?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Нет, Moscow City Towers работает напрямую с собственниками и управляющими компаниями. Аренда офисов предоставляется без агентских комиссий и скрытых платежей."
          }
        },
        {
          "@type": "Question",
          "name": "В каких башнях Москва-Сити можно снять офис?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Мы предлагаем офисы в башнях: Федерация, ОКО, Меркурий (Mercury Tower), Империя, IQ-квартал, Город Столиц и Neva Towers."
          }
        },
        {
          "@type": "Question",
          "name": "Что такое арендные каникулы?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Арендные каникулы — это период (обычно от 1 до 6 месяцев), в течение которого арендатор не платит арендную ставку, используя это время для обустройства или переезда в офис."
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
    $title = "Аренда офисов в Москва-Сити 2026: Без комиссии, ставки от 35 000 ₽ за кв.метр в год.";
    $description = "Снять офис в Москва-Сити без комиссии: актуальные предложения 2026 года в башнях Федерация, Око, Меркурий и др. Ставки от 35 000 ₽. Подбор за 1 день, прямые договоры от собственников. Звоните ✆ +7 (495) 748-40-88!";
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
                <li><a href="/arenda-ofisov_prodazha-ofisov">Аренда и продажа офисов в Москва-Сити</a></li>
                <li><a href="/arenda" class="crumbs-menu_active">Аренда офисов в Москва Сити</a></li>
            </ul>
        </div>
        <!--Crumbs end-->

        <!-- start about -->
        <section id="portfoliomix" class="port-arenda">
            <div class="container">
<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Аренда</span> офисов в Москва Сити</h1>
    <h6 class="text-center">Снять офис в Москва‑Сити от собственника без комиссии: офисные помещения от 35 000 ₽ за м² в год</h6>

                <div class="row">
                    <?php 
                    $filter_form='office_arenda';
                    include 'components/filter_form.php'; ?>
                   
                    <div id="portfolio-items" class="portfolio-items wow fadeInUpQuick">

  <div class="mixtit">
<?php include 'components/count-mix.php'; ?>
 </div>

<?php include 'components/RENT-OFFICES.php'; ?>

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
<h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Аренда</span> офисов в Москва-Сити — напрямую от собственников</h1>
        <div class="seo-intro-text">
          <p>Moscow City Towers выступает в качестве профильного эксперта и независимого оператора по аренде офисной недвижимости в ММДЦ «Москва-Сити», предоставляя арендаторам и инвесторам эксклюзивный доступ к актуальной базе вакантных лотов напрямую от собственников и управляющих компаний без агентских комиссий и скрытых переплат. В нашем портфеле сосредоточено более 200 верифицированных объектов класса А+ в знаковых небоскребах («Федерация», «ОКО», Mercury Tower, «Империя», IQ-квартал, «Город Столиц», Neva Towers) по рыночным ставкам от 35 000 до 180 000 руб./м² в год. Мы обеспечиваем оперативное формирование персонального шорт-листа объектов в день вашего обращения, детально анализируя параметры этажности, коэффициента общих площадей (loss factor) и видовых характеристик, а также берем на себя полное юридическое сопровождение сделки, профессиональный аудит договоров аренды и согласование максимально выгодных условий по арендным каникулам. Команда экспертов сопровождает клиента на всех этапах — от первичной презентации и технического аудита помещений до ввода офиса в эксплуатацию, гарантируя прозрачность условий и юридическую чистоту каждого лота.<br><br>
          <b>Для получения детализированного коммерческого предложения и бронирования времени просмотра свяжитесь с департаментом аренды по телефону +7 (495) 748-40-88 или через форму на сайте в рабочие часы (будни с 10:00 до 18:00).</b>
          </p>
        </div>
      </div>

      <div class="clear" style="margin-bottom:30px;"></div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-subway"></i>
        <h4><strong>Метро: Международная</strong></h4>
        <p>Москва-Сити в 2 минутах пешком от станции «Международная» (Филёвская линия). Также рядом — «Деловой центр» (Калининская, Рублёвское шоссе) и «Выставочная» (Филёвская), что обеспечивает быстрый доступ из любого района Москвы.</p>
      </div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-road"></i>
        <h4><strong>Паркинг</strong></h4>
        <p>Для гостей и арендаторов доступны три парковки: наземная на территории Сити, подземная в Афимолл Сити и муниципальная вдоль Пресненской набережной. Количество мест ограничено, рекомендуется бронирование.</p>
      </div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-file-text-o"></i>
        <h4><strong>Налоговая</strong></h4>
        <p>Все объекты ММДЦ «Москва-Сити» находятся в юрисдикции ИФНС №3 по г. Москве. Это упрощает регистрацию юридических адресов и взаимодействие с налоговыми органами для компаний-арендаторов.</p>
      </div>

      <div class="col-md-3 col-sm-6 icn">
        <i class="fa fa-line-chart"></i>
        <h4><strong>Ставка аренды</strong></h4>
        <p>Средняя ставка аренды офисов в Москва Сити ~ 72 328 ₽/м² в год, без учёта НДС и эксплуатационных расходов. Точные условия зависят от этажа, площади и отделки — предоставим расчёт под ваш запрос.</p>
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
