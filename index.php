<!DOCTYPE html>
<html lang="ru">
<?php
    // Автоматический упреждающий расчёт года для SEO:
    // В декабре роботы заранее получают следующий год для индексации сниппетов к январю
    $seo_year = (date('n') == 12) ? (date('Y') + 1) : date('Y');

    $title = "Недвижимость в Москва‑Сити: офисы, апартаменты, паркинг | Продажа и аренда " . $seo_year;
    $description = "Продажа и аренда офисов, апартаментов, торговых площадей и машиномест в Москва-Сити от собственников. Актуальные предложения " . $seo_year . " года. Тел.: ✆ +7 (495) 748-40-88";
    $keywords = "москва сити недвижимость,
  купить апартаменты москва сити,
  аренда офиса москва сити,
  паркинг москва сити купить,
  продажа квартир москва сити,
  апартаменты в башнях москва сити,
  офисы класса а москва сити,
  машиноместо в москва сити цена,
  торговые помещения москва сити аренда,
  апартаменты с видом москва сити,
  аренда офиса под ключ москва сити,
  купить апартаменты в башне федерация,
  паркинг в башне око москва сити стоимость,
  офис с панорамными окнами москва сити,
  апартаменты для инвестиций москва сити,
  недвижимость москва сити от собственника,
  прямая аренда офисов москва сити без комиссии,
  актуальные цены на апартаменты москва сити " . $seo_year;
?>
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='
<meta property="og:title" content="Недвижимость в Москва‑Сити: офисы, апартаменты, паркинг | ' . $seo_year . '">
<meta property="og:description" content="Прямые продажи и аренда от собственников в ММДЦ «Москва-Сити». Звоните: +7 (495) 748-40-88">
<meta property="og:keywords" content="недвижимость москва сити, апартаменты, офисы, паркинг">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Как арендовать офис в Москва-Сити через Moscow-City-Towers.ru?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "На главной странице выберите тип недвижимости «Офисы», укажите площадь и этаж в форме подбора и нажмите «Показать предложения». Вы также можете перейти в раздел «Аренда офисов» или «Продажа офисов» и уточнить детали по телефону +7 (495) 748-40-88."
      }
    },
    {
      "@type": "Question",
      "name": "Какие площади офисов доступны в небоскрёбах Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "На сайте представлены офисы от 16 м2 до 7000 м2 в башнях Империя, Око, Федерация, Меркурий, Нева, Башня на Набережной, IQ-Квартал и других. Есть как компактные блоки, так и крупные площадки с возможностью объединения."
      }
    },
    {
      "@type": "Question",
      "name": "Можно ли арендовать офис в Москва-Сити напрямую от собственника?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, на сайте есть прямые предложения аренды офисов от собственников и управляющих компаний башен Москва-Сити, а также варианты субаренды. Оставьте заявку через форму или позвоните по телефону +7 (495) 748-40-88, чтобы получить список доступных блоков."
      }
    },
    {
      "@type": "Question",
      "name": "Представлены ли на сайте офисы с отделкой и мебелью в формате коворкинга?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в разделе «Сервисные офисы» и коворкинги представлены готовые офисы с отделкой, мебелью и оборудованными рабочими местами. Это удобный формат для малого и среднего бизнеса, а также для временных проектных команд."
      }
    },
    {
      "@type": "Question",
      "name": "Можно ли купить офис в башнях Москва-Сити, а не только арендовать?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в разделе «Продажа офисов» представлены офисные помещения в башнях Империя, Око, Федерация, Меркурий, Нева, Город Столиц и других комплексах. Доступны варианты с отделкой и в состоянии бетона, а также готовый арендный бизнес."
      }
    },
    {
      "@type": "Question",
      "name": "Есть ли на сайте предложения готового арендного бизнеса в Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, раздел «Продажа готового бизнеса» включает помещения с действующими арендаторами в башнях Москва-Сити. Такой формат позволяет приобрести объект с уже сформированным арендным потоком."
      }
    },
    {
      "@type": "Question",
      "name": "Сдаёте ли вы апартаменты в Москва-Сити посуточно?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в разделе «Апартаменты посуточно» представлены апартаменты в башнях Москва-Сити с посуточной арендой. Вы можете подобрать вариант по площади, башне и бюджету и забронировать по телефону или через форму на сайте."
      }
    },
    {
      "@type": "Question",
      "name": "Можно ли снять апартаменты в Москва-Сити на месяц или длительный срок?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, на сайте есть отдельные разделы для помесячной аренды апартаментов и долгосрочного проживания. В разделе «Аренда апартаментов» вы найдёте варианты для аренды на месяц и на длительный срок с удобной инфраструктурой Москва-Сити."
      }
    },
    {
      "@type": "Question",
      "name": "Есть ли возможность купить квартиру или апартаменты в небоскрёбах Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в разделе «Продажа квартир и апартаментов» представлены объекты в башнях Око, Империя, Федерация, Меркурий, Нева, Город Столиц, IQ-Квартал и других комплексах. На сайте доступны как видовые апартаменты, так и более компактные лоты."
      }
    },
    {
      "@type": "Question",
      "name": "Работаете ли вы с торговыми помещениями и ритейл-площадями в Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в разделе «Торговые помещения» собраны предложения по аренде и продаже ритейл-площадей в башнях и галереях Москва-Сити. Можно подобрать помещение под магазин, шоурум, услуги или ресторан с учётом потока посетителей."
      }
    },
    {
      "@type": "Question",
      "name": "Есть ли в Москва-Сити подземный паркинг и машиноместа на продажу и в аренду?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, раздел «Паркинг» включает машиноместа в подземных паркингах башен Москва-Сити, доступные для аренды и покупки. На сайте представлены варианты для резидентов и инвесторов, а также гостевая парковка на территории комплекса."
      }
    },
    {
      "@type": "Question",
      "name": "Как организована гостевая парковка в Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Гостевая парковка в Москва-Сити представлена платными парковочными зонами на территории и в подземных паркингах. На сайте есть раздел «Гостевая парковка», где можно ознакомиться с основными вариантами и условиями размещения автомобиля."
      }
    },
    {
      "@type": "Question",
      "name": "Можно ли подобрать предложения в конкретной башне Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, на сайте есть отдельные подборки по башням: Империя, Око, Меркурий, Федерация, Нева, Башня на Набережной, IQ-Квартал, Город Столиц и другие. Вы можете перейти по нужной ссылке в блоках навигации и сразу увидеть объекты в выбранной башне."
      }
    },
    {
      "@type": "Question",
      "name": "Насколько актуальны предложения, размещённые на Moscow-City-Towers.ru?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Предложения регулярно обновляются, на главной странице отображаются варианты на актуальную дату. Чтобы уточнить доступность конкретного объекта, оставьте заявку или позвоните по телефону +7 (495) 748-40-88."
      }
    },
    {
      "@type": "Question",
      "name": "Как быстро я получу подбор офисов или апартаментов под свой запрос?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "После обращения через форму на сайте или по телефону +7 (495) 748-40-88 менеджер уточнит ваши параметры и предложит подходящие варианты, как правило, в день обращения. Для оперативного подбора подготовьте желаемую площадь, бюджет и башни, которые вас интересуют."
      }
    },
    {
      "@type": "Question",
      "name": "Можно ли посмотреть объекты в Москва-Сити вживую?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, после предварительного подбора менеджер согласует с вами удобное время и организует показы выбранных офисов, апартаментов, торговых помещений или машиномест. Экскурсия по нескольким объектам возможна в один день."
      }
    },
    {
      "@type": "Question",
      "name": "Помогаете ли вы на этапе переговоров и заключения договора?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, специалисты помогают согласовать условия сделки с собственником, подготовить и проверить договор аренды или купли-продажи. Мы сопровождаем клиента до подписания документов и фактического заезда или передачи помещения."
      }
    },
    {
      "@type": "Question",
      "name": "Как добраться до Москва-Сити на метро?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "До Москва-Сити удобнее всего добраться на метро до станций «Деловой центр», «Международная» или «Выставочная». Выходы из метро ведут непосредственно к башням и торговому центру Афимолл Сити."
      }
    },
    {
      "@type": "Question",
      "name": "Как доехать до Москва-Сити на автомобиле?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "На автомобиле до Москва-Сити можно добраться по Краснопресненской набережной, Третьему транспортному кольцу и Кутузовскому проспекту. Для навигатора удобно указать «Москва-Сити» или конкретную башню, после чего следовать указателям на паркинг."
      }
    },
    {
      "@type": "Question",
      "name": "Есть ли гостевая парковка в Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в Москва-Сити есть гостевая парковка: подземные и наземные паркинги с почасовой и посуточной оплатой. Основные въезды на парковку расположены со стороны Пресненской набережной и Третьего транспортного кольца."
      }
    },
    {
      "@type": "Question",
      "name": "Можно ли заранее забронировать парковочное место в Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Для длительной аренды и покупки машиномест вы можете оставить заявку в разделе «Паркинг» или позвонить по телефону +7 (495) 748-40-88. Для разовой гостевой парковки бронирование обычно не требуется, въезд осуществляется при наличии свободных мест."
      }
    },
    {
      "@type": "Question",
      "name": "Какие есть варианты паркинга для резидентов Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Для резидентов доступны машиноместа в подземных паркингах башен с помесячной арендой и возможностью покупки. Вы можете подобрать машиноместо рядом с офисом или апартаментами через раздел «Паркинг» на сайте."
      }
    },
    {
      "@type": "Question",
      "name": "Есть ли в Москва-Сити смотровые площадки и экскурсии?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в Москва-Сити работают смотровые площадки с панорамным видом на город и организуются экскурсии по небоскрёбам. Подробную информацию о смотровых площадках и экскурсиях можно посмотреть в разделе «Смотровые площадки и экскурсии»."
      }
    },
    {
      "@type": "Question",
      "name": "Какие рестораны есть в Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "В Москва-Сити представлены рестораны с панорамным видом, бизнес-ланчами и кухнями разных стран мира. В разделе «Рестораны» на сайте собраны основные заведения, которые находятся в башнях и в торговом центре Афимолл Сити."
      }
    },
    {
      "@type": "Question",
      "name": "Есть ли гостиницы и отели в Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в Москва-Сити работают несколько отелей и апарт-отелей, удобно расположенных рядом с офисами и торговым центром. Вы можете ознакомиться с основными вариантами в разделе «Гостиницы» на сайте."
      }
    },
    {
      "@type": "Question",
      "name": "Где посмотреть карту Москва-Сити и расположение башен?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Актуальная схема башен и расположение зданий Москва-Сити доступны в разделе «Карта Москва-Сити». На карте отмечены башни, входы, паркинги и основные объекты инфраструктуры."
      }
    },
    {
      "@type": "Question",
      "name": "Как найти нужную башню в Москва-Сити, если я еду впервые?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Рекомендуется заранее посмотреть схему в разделе «Карта Москва-Сити» и сохранить маршрут в навигатор. По прибытии ориентируйтесь по названиям башен на фасадах и указателям внутри комплекса, а при необходимости воспользуйтесь информационными стойками в Афимолл Сити."
      }
    },
    {
      "@type": "Question",
      "name": "Есть ли в Москва-Сити площадки для мероприятий и конференций?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, в Москва-Сити есть конференц-залы, event-площадки и залы для деловых мероприятий. Основные площадки собраны в разделах «Конференц залы» и «Площадки для мероприятий» на сайте."
      }
    },
    {
      "@type": "Question",
      "name": "Какая инфраструктура доступна резидентам и гостям Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Резиденты и гости Москва-Сити пользуются развитой инфраструктурой: офисы, апартаменты, торговый центр, рестораны, фитнес-клубы, банки, смотровые площадки и гостиницы. Краткий обзор инфраструктуры приведён в разделе «Инфраструктура»."
      }
    },
    {
      "@type": "Question",
      "name": "Можно ли совместить деловую поездку с проживанием в апартаментах Москва-Сити?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, вы можете снять апартаменты на срок от суток до нескольких месяцев и работать в офисах или коворкинге в тех же башнях. Это удобно для деловых поездок, командировок и длительных проектов в Москве."
      }
    }
  ]
}
</script>
';
?>
<?php include 'components/head.php'; ?>    
  <body id="top">
<?php include 'components/yandexMetrika.php'; ?>    
    
<?php include 'components/preloader.php'; ?>
<?php include 'components/header.php'; ?>
<?php include 'components/navigation.php'; ?>
      <!-- start home -->
<section id="home-slider">
  <div id="first-slider" class="">
    <div id="carousel-example-generic" class="carousel slide carousel-fade">
      <!-- Indicators -->
      <ol class="carousel-indicators">
        <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
        <li data-target="#carousel-example-generic" data-slide-to="1"></li>
        <li data-target="#carousel-example-generic" data-slide-to="2"></li>
        <li data-target="#carousel-example-generic" data-slide-to="3"></li>
        <li data-target="#carousel-example-generic" data-slide-to="4"></li>
        <li data-target="#carousel-example-generic" data-slide-to="5"></li>
        <li data-target="#carousel-example-generic" data-slide-to="6"></li>
        <li data-target="#carousel-example-generic" data-slide-to="7"></li>
        <li data-target="#carousel-example-generic" data-slide-to="8"></li>
      </ol>
      <div class="carousel-inner" role="listbox">
        <!-- ПРОДАЖА ОФИСОВ -->
        <div class="item itemop active">
          <div class="carousel-background">
            <img src="/images/hero/office-sale.jpg" alt="Купить офис в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>ПРОДАЖА ОФИСОВ В МОСКВА-СИТИ</h2>
              <h4>
                Купить офис в Москва-Сити. Прямые продажи офисов с отделкой и без, с открытой, кабинетной и смешанной планировкой в башнях Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр, Башня 2000 и других зданиях ММДЦ.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">купить офис в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/sale" class="btn-get-started scrollto" title="Купить офис в Москва-Сити">подобрать офис для приобретения</a>
            </div>
          </div>
        </div>
        <!-- АРЕНДА ОФИСОВ -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/office-rent.jpg" alt="Снять офис в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>АРЕНДА ОФИСОВ В МОСКВА-СИТИ</h2>
              <h4>
                Снять офис в Москва-Сити. Сдаём офисы в башнях Федерация, ОКО, Империя, Башня на Набережной, IQ-Квартал, Меркурий Сити Тауэр, Башня 2000, iCity и других зданиях ММДЦ. Помещения с отделкой и без, разных форматных планировок.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">снять офис в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/arenda" class="btn-get-started scrollto" title="Снять офис в Москва-Сити">подобрать офис в аренду</a>
            </div>
          </div>
        </div>
        <!-- ПРОДАЖА КВАРТИР / АПАРТАМЕНТОВ -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/flat-sale.jpg" alt="Купить квартиру в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>ПРОДАЖА КВАРТИР И АПАРТАМЕНТОВ</h2>
              <h4>
                Купить квартиру или апартаменты в Москва-Сити. Первичный и вторичный рынок в башнях Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр, Город Столиц, Neva Towers и других комплексах. Варианты с отделкой и без, разные метражи и виды.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">купить квартиру в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/house/house-sale" class="btn-get-started scrollto" title="Купить квартиру в Москва-Сити">подобрать квартиру для покупки</a>
            </div>
          </div>
        </div>
        <!-- АРЕНДА АПАРТАМЕНТОВ -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/flat-rent.jpg" alt="Снять апартаменты в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>АРЕНДА АПАРТАМЕНТОВ В МОСКВА-СИТИ</h2>
              <h4>
                Снять апартаменты в Москва-Сити. Долгосрочная прямая аренда от собственников в башнях Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр, Город Столиц, Neva Towers и других зданиях. Подберём метраж, этаж и вид под ваши задачи.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">снять апартаменты в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/house/house-rent-long" class="btn-get-started scrollto" title="Снять апартаменты в Москва-Сити">подобрать апартаменты в аренду</a>
            </div>
          </div>
        </div>
        <!-- ПРОДАЖА МАШИНОМЕСТ -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/parking-sale.jpg" alt="Купить машиноместо в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>ПРОДАЖА МАШИНОМЕСТ В МОСКВА-СИТИ</h2>
              <h4>
                Купить машиноместо в Москва-Сити. Машиноместа на подземных этажах башен Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр, Башня 2000 и других зданий ММДЦ, а также в многоярусном крытом паркинге.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">купить машиноместо в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/parking-sale" class="btn-get-started scrollto" title="Купить машиноместо в Москва-Сити">приобрести машиноместо</a>
            </div>
          </div>
        </div>
        <!-- АРЕНДА МАШИНОМЕСТ -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/parking-rent.jpg" alt="Снять машиноместо в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>АРЕНДА МАШИНОМЕСТ В МОСКВА-СИТИ</h2>
              <h4>
                Снять машиноместо в Москва-Сити. Длительная аренда машиномест на подземных уровнях башен Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр, Башня 2000 и других зданий, а также в многоярусном крытом паркинге.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">снять машиноместо в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/parking" class="btn-get-started scrollto" title="Арендовать машиноместо в Москва-Сити">арендовать машиноместо</a>
            </div>
          </div>
        </div>
        <!-- ПРОДАЖА РИТЕЙЛА -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/retail-sale.jpg" alt="Купить торговое помещение в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>ПРОДАЖА РИТЕЙЛА В МОСКВА-СИТИ</h2>
              <h4>
                Купить торговое помещение в Москва-Сити. Ритейл в башнях Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр, Город Столиц, в Афимолл (центральное ядро) и переходах Москва-Сити. Трафик и статусная локация для вашего бизнеса.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">купить ритейл в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/torgovye-pomesheniya" class="btn-get-started scrollto" title="Купить торговое помещение в Москва-Сити">купить торговое помещение</a>
            </div>
          </div>
        </div>
        <!-- АРЕНДА РИТЕЙЛА -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/retail-rent.jpg" alt="Снять торговое помещение в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>АРЕНДА РИТЕЙЛА В МОСКВА-СИТИ</h2>
              <h4>
                Снять торговое помещение в Москва-Сити. Сдаём ритейл в башнях Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр, Город Столиц, в Афимолл (центральное ядро) и переходах. Подберём площадь и формат под ваш трафик и бюджет.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">снять ритейл в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/torgovye-pomesheniya" class="btn-get-started scrollto" title="Снять торговое помещение в Москва-Сити">арендовать торговую площадь</a>
            </div>
          </div>
        </div>
        <!-- ПРОДАЖА ГОТОВОГО АРЕНДНОГО БИЗНЕСА (ГАБ) -->
        <div class="item itemop">
          <div class="carousel-background">
            <img src="/images/hero/business-sale.jpg" alt="Купить готовый арендный бизнес в Москва-Сити">
          </div>
          <div class="carousel-container">
            <div class="carousel-content">
              <h2>ПРОДАЖА ГОТОВОГО АРЕНДНОГО БИЗНЕСА</h2>
              <h4>
                Купить готовый арендный бизнес (ГАБ) в Москва-Сити. Помещения с действующими арендаторами и стабильным денежным потоком в башнях Федерация, ОКО, Империя, IQ-Квартал, Меркурий Сити Тауэр и других ключевых комплексах Москва-Сити.
              </h4>
              <h3><a href="tel:+74957484088" class="btn-phone ah3">купить готовый бизнес в сити<br> ✆ +7 (495) 748-40-88</a></h3>
              <a href="/arendny-business" class="btn-get-started scrollto" title="Купить арендный бизнес в Москва-Сити">купить арендный бизнес</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
      <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
      <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
    </a>
  </div>
</section>
      <!-- end home -->
<!-- start portfolio -->
        <section id="portfolio">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="wow fadeIn title-filter" data-wow-offset="50" data-wow-delay="0.3s" title="Официальный сайт Москва Сити &#10004; Moscow City Towers">Недвижимость в <span>Москва‑Сити</span> — офисы, апартаменты, паркинг</h1>
                    </div>
            </div>
    <div class="row">
<?php 
$filter_form='office_arenda';
include 'components/filter_form.php'; ?>
    </div>
        
<div class="row">
    <!-- OFFICES -->
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.1s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/arenda-ofisa.jpg" class="img-responsive" alt="Аренда офиса в Москва-Сити от собственника">
            <div class="portfolio-overlay">
                <h4>Снять офис в Москва‑Сити в длительную аренду</h4>
                <p>Офисы площадью от 7 м² до 14 000 м² в прямую аренду от собственников на срок от 11 месяцев по ставке от 49 900 руб/м²/год. Планируете снять офис в Москва‑Сити? Посмотрите каталог, изучите аналитический обзор по ставкам или позвоните нам: <a href="tel:+74957484088" class="phone-calltracking" style="color: inherit; text-decoration: underline;">+7 (495) 748‑40‑88</a>.</p>
                <a href="/arenda" target="_blank" rel="noopener" class="btn btn-default" title="Каталог: офисы в аренду в Москва‑Сити">КАТАЛОГ «АРЕНДА ОФИСОВ»</a>
                <a href="/reviews/office-rate" target="_blank" rel="noopener" class="btn btn-default" title="Ставки аренды офисов в Москва‑Сити">АНАЛИТИКА ПО СТАВКАМ НА ОФИСЫ</a>
            </div>
            <div class="mstext mstext2">
                <h4>АРЕНДА ОФИСОВ <br>от 49 900 руб/м²/год</h4>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.2s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/prodazha-ofisa.jpg" class="img-responsive" alt="Продажа офисов в небоскрёбах Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Купить офис в Москва‑Сити в собственность</h4>
                <p>Офисы площадью от 30 м² до 3 000 м² для инвестиций или размещения собственного бизнеса по цене от 649 000 руб/м². Планируете купить офис в Москва‑Сити? Откройте каталог, ознакомьтесь с аналитикой по ценам или позвоните нам: <a href="tel:+74957484088" class="phone-calltracking" style="color: inherit; text-decoration: underline;">+7 (495) 748‑40‑88</a>.</p>
                <a href="/sale" target="_blank" rel="noopener" class="btn btn-default" title="Каталог: офисы на продажу в Москва‑Сити">КАТАЛОГ «ПРОДАЖА ОФИСОВ»</a>
                <a href="/reviews/office-price" target="_blank" rel="noopener" class="btn btn-default" title="Цены продажи офисов в Москва‑Сити">АНАЛИТИКА ПО ЦЕНАМ НА ОФИСЫ</a>
            </div>
            <div class="mstext mstext2">
                <h4>ПРОДАЖА ОФИСОВ <br>от 649 000 руб/м²</h4>
            </div>
        </div>
    </div>
    <!-- /OFFICES -->
    <!-- FLATS LONG RENT -->
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.4s">
        <div class="portfolio-thumb custofzdan">
            <img src="images/real-estate/arenda-apartamentov.jpg" class="img-responsive" alt="Длительная аренда апартаментов в башнях Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Снять апартаменты в Москва‑Сити в длительную аренду</h4>
                <p>Апартаменты в аренду от собственников. Долгосрочная аренда жилья в Москва‑Сити с подбором вариантов под бюджет и срок проживания.</p>
                <a href="/house/house-rent-long" target="_blank" rel="noopener" class="btn btn-default" title="Каталог: длительная аренда апартаментов в Москва‑Сити">КАТАЛОГ «АРЕНДА АПАРТАМЕНТОВ»</a>
                <a href="/reviews/apartments-rate" target="_blank" rel="noopener" class="btn btn-default" title="Ставки аренды апартаментов в Москва‑Сити">АНАЛИТИКА ПО СТАВКАМ НА ЖИЛЬЕ</a>
            </div>
            <div class="mstext mstext2">
                <h4>АРЕНДА АПАРТАМЕНТОВ <br>от 200 000 руб/мес</h4>
            </div>
        </div>
    </div>
    <!-- FLATS SALE -->
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.5s">
        <div class="portfolio-thumb custofzdan">
            <img src="images/real-estate/prodazha-apartamentov.jpg" class="img-responsive" alt="Продажа квартир и апартаментов в небоскрёбах Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Купить квартиру в Москва‑Сити</h4>
                <p>Квартиры и апартаменты в небоскрёбах ММДЦ. Первичная и вторичная продажа жилой недвижимости в Москва‑Сити.</p>
                <a href="/house/house-sale" target="_blank" rel="noopener" class="btn btn-default" title="Каталог: продажа жилой недвижимости в Москва‑Сити">КАТАЛОГ «ПРОДАЖА ЖИЛЬЯ»</a>
                <a href="/reviews/apartments-price" target="_blank" rel="noopener" class="btn btn-default" title="Цены на квартиры и апартаменты в Москва‑Сити">АНАЛИТИКА ПО ЦЕНАМ НА ЖИЛЬЕ</a>
            </div>
            <div class="mstext mstext2">
                <h4>ПРОДАЖА КВАРТИР <br>от 499 000 руб/м²</h4>
            </div>
        </div>
    </div>
    <!-- /FLATS -->
    <!-- MONTHLY FLATS -->
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/apartments-monthly.jpg" class="img-responsive" alt="Снять апартаменты в Москва‑Сити на месяц">
            <div class="portfolio-overlay">
                <h4>Арендовать апартаменты помесячно</h4>
                <p>Аренда апартаментов с помесячной оплатой. Все удобства для проживания, гибкие условия по сроку договора.</p>
                <a href="/house/house-rent-month" target="_blank" rel="noopener" class="btn btn-default" title="Аренда апартаментов в Москва‑Сити с ежемесячной оплатой">СНЯТЬ АПАРТАМЕНТЫ НА МЕСЯЦ</a>
            </div>
            <div class="mstext">
                <h4>Апартаменты <br>на месяц</h4>
            </div>
        </div>
    </div>
    <!-- /MONTHLY FLATS -->
    <!-- DAILY FLATS -->
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/apartments-daily.jpg" class="img-responsive" alt="Апартаменты в Москва‑Сити на сутки">
            <div class="portfolio-overlay">
                <h4>Апартаменты посуточно</h4>
                <p>Аренда квартиры в Москва‑Сити с посуточной оплатой. Снять апартаменты на сутки или несколько дней.</p>
                <a href="/house/house-rent-day" target="_blank" rel="noopener" class="btn btn-default" title="Аренда апартаментов в Москва‑Сити посуточно">СНЯТЬ АПАРТАМЕНТЫ ПОСУТОЧНО</a>
            </div>
            <div class="mstext mstext2">
                <h4>Апартаменты <br>на сутки</h4>
            </div>
        </div>
    </div>
    <!-- /DAILY FLATS -->
    <!-- COWORKING -->
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/coworking.jpg" class="img-responsive" alt="Аренда сервисных офисов с отделкой и оборудованными рабочими местами в небоскрёбах Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Сервисные офисы в Москва‑Сити</h4>
                <p>Готовые офисные блоки с меблировкой, IT‑инфраструктурой и оборудованными рабочими местами для средних и крупных компаний. Быстрый въезд и формат all‑inclusive.</p>
                <a href="/service-office" class="btn btn-default" title="Сервисные офисы в Москва‑Сити">АРЕНДОВАТЬ СЕРВИСНЫЙ ОФИС</a>
            </div>
            <div class="mstext mstext2">
                <h4>СЕРВИСНЫЕ ОФИСЫ <br>ДЛЯ КРУПНЫХ КОМПАНИЙ</h4>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/coworking.jpg" class="img-responsive" alt="Аренда рабочих мест и небольших офисов в коворкинге в небоскрёбах Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Коворкинги в Москва‑Сити</h4>
                <p>Рабочие места, гибкие столы и небольшие кабинеты в коворкингах Москва‑Сити для фрилансеров, малого бизнеса и проектных команд.</p>
                <a href="/coworking" class="btn btn-default" title="Коворкинги и рабочие места в Москва‑Сити">СНЯТЬ РАБОЧИЕ МЕСТА В КОВОРКИНГЕ</a>
            </div>
            <div class="mstext mstext2">
                <h4>КОВОРКИНГ <br>ДЛЯ МАЛОГО БИЗНЕСА</h4>
            </div>
        </div>
    </div>
    <!-- /COWORKING -->
    <!-- RETAIL & GAB -->
    <div class="col-md-3 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/retail.jpg" class="img-responsive" alt="Продажа готового арендного бизнеса (ГАБ) в торговых помещениях Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Продажа ГАБ</h4>
                <p>Готовый арендный бизнес в торговых помещениях Москва‑Сити: действующие договоры аренды, стабильный денежный поток и понятная доходность.</p>
                <a href="/arendny-business" target="_blank" rel="noopener" class="btn btn-default" title="Объекты готового арендного бизнеса в Москва‑Сити">ОБЪЕКТЫ ГАБ</a>
                <a href="reviews/gab-analytics" target="_blank" rel="noopener" class="btn btn-default" title="Доходность и ставки по готовому арендному бизнесу в Москва‑Сити">ОБЗОРЫ ГАБ</a>
            </div>
            <div class="mstext mstext2">
                <h4>ПРОДАЖА<br>АРЕНДНОГО БИЗНЕСА</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/streetretail-sale.jpg" class="img-responsive" alt="Аренда и продажа торговых помещений в небоскрёбах Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Торговые площади</h4>
                <p>Торговые помещения в башнях и галереях Москва‑Сити: аренда и продажа коммерческих площадей под магазины, услуги и рестораны.</p>
                <a href="/torgovye-pomesheniya" target="_blank" rel="noopener" class="btn btn-default" title="Каталог торговых помещений в Москва‑Сити">ТОРГОВЫЕ ПЛОЩАДИ</a>
                <a href="reviews/retail-price.php" target="_blank" rel="noopener" class="btn btn-default" title="Ставки аренды и цены продажи торговых площадей в Москва‑Сити">СТАВКИ И ЦЕНЫ</a>
            </div>
            <div class="mstext mstext2">
                <h4>ТОРГОВЫЕ <br>ПЛОЩАДИ</h4>
            </div>
        </div>
    </div>
    <!-- /RETAIL & GAB -->
    <!-- PARKING -->
    <div class="col-md-3 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/real-estate/parking-long.jpg" class="img-responsive" alt="Длительная аренда машиномест в подземном паркинге Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Длительная аренда паркинга</h4>
                <p>Машиноместа в башнях и центральном ядре Москва‑Сити. Долгосрочные договоры с помесячной оплатой для резидентов и гостей комплекса.</p>
                <a href="/parking" target="_blank" rel="noopener" class="btn btn-default" title="Аренда машиномест в Москва‑Сити">АРЕНДА МАШИНОМЕСТ</a>
            </div>
            <div class="mstext mstext2">
                <h4>ДЛИТЕЛЬНАЯ АРЕНДА<br>ПАРКИНГА</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="portfolio-thumb custofzdan">
            <img src="/images/parking-sale-mmdc.jpg" class="img-responsive" alt="Продажа машиномест в подземном паркинге Москва‑Сити">
            <div class="portfolio-overlay">
                <h4>Продажа машиномест</h4>
                <p>Машиноместа в собственность в паркингах башен и центрального ядра Москва‑Сити для личного пользования или инвестиций.</p>
                <a href="/parking-sale" target="_blank" rel="noopener" class="btn btn-default" title="Продажа машиномест в Москва‑Сити">ПРОДАЖА МАШИНОМЕСТ</a>
            </div>
            <div class="mstext mstext2">
                <h4>ПРОДАЖА<br>МАШИНОМЕСТ</h4>
            </div>
        </div>
    </div>
    <!-- /PARKING -->
</div>
                </div>
            </div>
        </section>
        <!-- end portfolio -->
        
<!-- start about -->
<section id="about">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">
          Недвижимость в Москва‑Сити: офисы, апартаменты и паркинг
        </h2>
      </div>
      <!-- ОФИСЫ -->
      <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="media">
          <div class="media-heading-wrapper">
            <div class="media-object pull-left">
              <i class="fa fa-building"></i>
            </div>
            <h3 class="media-heading" title="ОФИСЫ — продажа и аренда офисов в Москва‑Сити">ОФИСЫ</h3>
          </div>
          <div class="media-body">
            <p>
              В каталоге — готовые к въезду офисы любой площади: от компактных видовых кабинетов около 30 м² до крупных блоков. Предлагаем помещения без отделки, с отделкой и полностью меблированные офисы с сервисами.
            </p>
          </div>
        </div>
      </div>
      <!-- КВАРТИРЫ / АПАРТАМЕНТЫ -->
      <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="0.9s">
        <div class="media">
          <div class="media-heading-wrapper">
            <div class="media-object pull-left">
              <i class="fa fa-home"></i>
            </div>
            <h3 class="media-heading" title="КВАРТИРЫ — продажа и аренда квартир и апартаментов в Москва‑Сити">КВАРТИРЫ</h3>
          </div>
          <div class="media-body">
            <p>
              Покупка квартир и апартаментов в небоскрёбах Москва‑Сити, долгосрочная аренда и видовые апартаменты для мероприятий. Организуем личный просмотр, чтобы оценить виды, планировки и выбрать вариант под жизнь, работу или событие.
            </p>
          </div>
        </div>
      </div>
      <!-- ПАРКИНГ -->
      <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
        <div class="media">
          <div class="media-heading-wrapper">
            <div class="media-object pull-left">
              <i class="fa fa-car"></i>
            </div>
            <h3 class="media-heading" title="ПАРКИНГ — продажа и аренда машиномест в Москва‑Сити">ПАРКИНГ</h3>
          </div>
          <div class="media-body">
            <p>
              Продажа и аренда машиномест в подземных паркингах башен Москва‑Сити и в центральном ядре, а также закреплённые места на наземной парковке. Доступны долгосрочные договоры с помесячной оплатой для резидентов и гостей комплекса.
            </p>
          </div>
        </div>
      </div>
    </div>
 <br><br>
    <!-- Как мы работаем -->
    <div class="row">
      <div class="col-md-12">
        <h3 class="media-heading text-center" title="Как мы работаем в Москва‑Сити">КАК МЫ РАБОТАЕМ</h3>
                <h4 class="media-heading text-center">Экспертный подход к недвижимости Москва‑Сити: каждая деталь имеет значение</h4>
        <p class="about-help wow fadeIn" data-wow-offset="50" data-wow-delay="1.1s">
          Мы помогаем компаниям, частным инвесторам и собственникам недвижимости в Москва‑Сити подобрать офис, апартаменты, ритейл или паркинг и безопасно провести сделку. Для арендаторов все услуги мы оказываем на безвозмездной основе. Собственникам офисов, торговых помещений, жилья и машиномест мы помогаем сдать или продать их коммерческую недвижимость. Обращайтесь в Moscow City Towers со своими задачами — мы работаем в Москва‑Сити с 2013 года и прекрасно знаем рынок и башни. Чтобы получить интересующую вас информацию, звоните по телефону: <a href="tel:+74957484088" class="phone-calltracking">+7 (495) 748‑40‑88</a> или пишите на электронную почту: <a href="mailto:info@moscow-city-towers.ru">info@moscow-city-towers.ru</a>. Мы работаем в будние дни с 10:00 до 19:00, однако принять ваше обращение сможем в любое время.
        </p>
      </div>
    </div>
  </div>
</section>
<!-- end about -->
<!-- ===== FAQ ===== -->
<div class="b-block b-block--faq" id="faq-realty">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2>FAQ по недвижимости в Москва-Сити — ответы эксперта</h2>
        <p class="text-center">
          Актуально на <?php echo ceil(date('n') / 3); ?>-й квартал <?php echo date('Y'); ?> года. Основано на реальных сделках и мониторинге рынка.</p>
      </div>
      <div class="col-md-12 faq-list">
        <!-- ===== ПРОДАЖА ОФИСОВ ===== -->
        <details class="faq-item" open>
          <summary class="faq-item__title">
            <i class="fa fa-building" aria-hidden="true"></i>
            Какой офис в Москва-Сити лучше покупать под собственный бизнес?
          </summary>
          <div class="faq-item__content">
            <p>Для размещения собственного бизнеса в ММДЦ «Москва‑Сити» рационально в первую очередь смотреть готовые офисы с актуальной отделкой в башнях Империя, ОКО, Федерация, iCITY и Город Столиц. Это самые узнаваемые и ликвидные офисные локации кластера, где стабильно формируется спрос и регулярно проходят сделки. Готовый блок позволяет запустить операционную деятельность без длительного fit‑out и согласований, сохраняет представительский уровень адреса и упрощает последующую перепродажу актива.</p>
            <p>Дополнительное преимущество — инвестиционная устойчивость такого офиса. При переезде компании лот в сильной башне, как правило, проще сдать в аренду или продать, чем объект в менее востребованной локации. При этом ликвидность зависит от конкретных параметров: качества отделки, этажа, планировки, вида, состояния здания и корректной рыночной цены. Поэтому офис в Москва‑Сити стоит рассматривать не только как рабочее пространство, но и как актив с понятным потенциалом перепозиционирования.</p>
            <p>Если важнее индивидуальная конфигурация пространства и есть бюджет на fit‑out, имеет смысл рассматривать редкие лоты формата shell &amp; core. В этом случае вы получаете «чистый контур» и настраиваете планировку, инженерные решения и дизайн под модель бизнеса. Такой формат выбирают, когда офис должен работать под процессы компании, а не под типовое решение.</p>
            <p>При фокусе на имидже и работе с премиальными клиентами приоритет получают видовые офисы в башне «Федерация», включая SKY‑офисы, а также топовые блоки на верхних этажах других башен делового центра. Здесь важны не только метраж и отделка, но и высота этажа, панорама, статус адреса и впечатление, которое офис производит на клиентов и партнёров. В практическом смысле такой выбор оправдан, если компания готова рассматривать пространство как элемент бренда. Shell &amp; core даёт максимум свободы настройки, а видовые лоты в сильных башнях усиливают представительскую функцию и поддерживают долгосрочную привлекательность актива.</p>
            <p>Ориентируйтесь на цену покупки от 590 000 ₽/м² — в текущих условиях найти качественный офис заметно дешевле сложно. Дополнительно закладывайте эксплуатационные расходы от 7 300 ₽/м² в год: это напрямую влияет на совокупную стоимость владения и финансовую модель бизнеса.</p>
            <p>При выборе офиса в Москва‑Сити важно сопоставлять не только цену и метраж, но и локацию башни, транспортную доступность для сотрудников и клиентов, тип планировки — открытую, кабинетную или смешанную — а также этаж и видовые характеристики. Значима и инфраструктура здания: паркинг, сервисы управляющей компании, общественные зоны, ресторанные и сервисные блоки.</p>
            <p>За внешним лоском нередко скрываются эксплуатационные недостатки: долгое ожидание лифта, недостаточная внутренняя инфраструктура, завышенный коридорный коэффициент, неудачные настройки климатических систем. Офис стоит оценивать не по визуальной презентации, а по удобству ежедневного использования. Консультанты Moscow City Towers помогают заранее выявить такие нюансы и подобрать офис без скрытых проблем — с учётом задач бизнеса, потоков сотрудников и требований к комфорту.</p>
            <p>При покупке помещения под собственный бизнес имеет смысл заранее оценивать ликвидность актива и потенциальную скорость выхода. На неё напрямую влияют качество отделки, этаж, конкретная башня, дефицит аналогичных лотов и цена сделки.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-search-plus" aria-hidden="true"></i>
            На что смотреть при покупке офиса в Москва-Сити, кроме цены за м²?
          </summary>
          <div class="faq-item__content">
            <p>При покупке офиса в «Москва‑Сити» важно оценивать не только цену за м², но и совокупные эксплуатационные и юридические параметры объекта.</p>
            <ul>
              <li>Эксплуатационные расходы (ОРЕХ): ориентир от 7 300 ₽/м²/год.</li>
              <li>Минимальная площадь лотов: от 16 м².</li>
              <li>Тип отделки: готовый офис либо shell &amp; core под fit‑out.</li>
              <li>Видовые характеристики и этаж: напрямую влияют на престиж и цену; панорама может давать заметную надбавку к стоимости.</li>
              <li>Инфраструктура башни: паркинг, конференц‑залы, сервисы, общественные пространства.</li>
              <li>Инженерные параметры: вентиляция, кондиционирование, нагрузка на электросети.</li>
              <li>Юридические условия: прямой договор с собственником, возможность использования эскроу, применяемый режим налогообложения (УСН / НДС).</li>
              <li>Ликвидность: потенциал роста стоимости и спрос на перепродажу именно в данной башне.</li>
            </ul>
          </div>
        </details>
        <!-- АРЕНДА ОФИСОВ -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-money" aria-hidden="true"></i>
            Сколько стоит аренда офиса в Москва-Сити — реальные ставки?
          </summary>
          <div class="faq-item__content">
            <p>Актуальные ставки аренды офисов в Москва‑Сити зависят от башни, класса здания, состояния отделки, этажа и видовых характеристик.</p>
            <table style="width:100%; border-collapse: collapse; margin: 10px 0; font-size: 14px;">
              <tr style="background: #1a1a2e; color: #fff;">
                <th style="padding: 8px 12px; text-align: left;">Башня</th>
                <th style="padding: 8px 12px; text-align: left;">Средняя ставка, ₽/м²/год</th>
                <th style="padding: 8px 12px; text-align: left;">Комментарий экспертов MCT</th>
              </tr>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px 12px;">IQ‑Квартал</td>
                <td style="padding: 8px 12px;">от 65 000</td>
                <td style="padding: 8px 12px;">Доступный вход, бизнес‑класс</td>
              </tr>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px 12px;">Башня 2000 / Северная башня</td>
                <td style="padding: 8px 12px;">от 65 000</td>
                <td style="padding: 8px 12px;">Рациональное решение для малого бизнеса</td>
              </tr>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px 12px;">ОКО</td>
                <td style="padding: 8px 12px;">от 75 000</td>
                <td style="padding: 8px 12px;">Баланс качества и ставки</td>
              </tr>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px 12px;">Империя / Меркурий</td>
                <td style="padding: 8px 12px;">от 80 000</td>
                <td style="padding: 8px 12px;">Стабильные бизнес‑центры с устоявшимся спросом</td>
              </tr>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px 12px;">Башня Федерация</td>
                <td style="padding: 8px 12px;">от 80 000</td>
                <td style="padding: 8px 12px;">Премиальный уровень и сильные видовые характеристики</td>
              </tr>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px 12px;">Neva Towers</td>
                <td style="padding: 8px 12px;">от 90 000</td>
                <td style="padding: 8px 12px;">Новые башни с современными инженерными системами</td>
              </tr>
              <tr>
                <td style="padding: 8px 12px;">Город Столиц</td>
                <td style="padding: 8px 12px;">от 85 000</td>
                <td style="padding: 8px 12px;">Клубный формат и статусная локация</td>
              </tr>
            </table>
            <p style="margin-top: 8px; font-size: 13px; color: #666;">
              <em>Ориентир по рынку — 80 000–90 000 ₽/м²/год. Эксплуатационные расходы — 3 700–7 300 ₽/м²/год. Ставки указаны без НДС и без ОРЕХ.</em> При расчёте бюджета важно учитывать не только базовую ставку, но и фактическую стоимость владения: отделку, парковку, эксплуатацию, этаж и ликвидность конкретной башни.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-line-chart" aria-hidden="true"></i>
            От чего зависит ставка аренды офисов в небоскрёбах Москва-Сити?
          </summary>
          <div class="faq-item__content">
            <p>Ставка аренды в «Москва‑Сити» формируется несколькими ключевыми факторами. В первую очередь учитываются башня, этаж и видовые характеристики: престижная локация и панорама дают премию, хотя часть арендаторов сознательно выбирает нижние этажи ради удобства и предсказуемой ежедневной логистики.</p>
            <p>Существенно влияет формат помещения. Готовый офис с качественной, свежей отделкой обычно дороже, чем shell &amp; core без ремонта; при этом даже в готовом лоте ставка зависит от уровня и состояния отделки. Важна и планировка: открытое пространство, как правило, проще адаптировать под задачи бизнеса и дешевле в подготовке, чем кабинетная схема. Дополнительно учитываются инженерные параметры — нагрузка на электросети, вентиляция, кондиционирование — и инфраструктура башни: паркинг, конференц‑залы, сервисы, общественные зоны.</p>
            <p>На уровне рынка решающим остаётся баланс спроса и предложения. Дефицит качественных лотов поддерживает ставки, а выход на рынок крупных блоков без отделки может сдерживать их рост. Многое зависит и от конкретного собственника: кто‑то готов гибко работать со ставкой ради быстрой сделки, кто‑то предпочитает ждать своего арендатора. Арендная ставка почти всегда предмет переговоров, тогда как эксплуатационные расходы пересматриваются значительно хуже. Отдельно важно проверять, что включено в заявленную цену: ОРЕХ, НДС и коммунальные платежи часто считаются отдельно и заметно меняют итоговый бюджет.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-group" aria-hidden="true"></i>
            Можно ли подобрать офис в Сити под небольшую команду или стартап?
          </summary>
          <div class="faq-item__content">
            <p>Да, в «Москва‑Сити» можно подобрать офис под небольшую команду или стартап. Для 2–4 человек подходят мини‑офисы площадью 12–16 м² либо рабочие места в коворкингах в башнях «Федерация», «ОКО», «Империя» и других бизнес‑центрах кластера.</p>
            <p>Для команды 10–15 человек обычно рассматривают лоты площадью 50–100 м² с переговорной зоной и базовой инфраструктурой для ежедневной работы. При расчёте бюджета на классический офис учитывайте, что в ставку могут не входить эксплуатационные расходы и парковка: ориентир по ОРЕХ — 3 700–7 300 ₽/м²/год, машиноместо — от 18 000 ₽/мес. В коворкинге, напротив, ежемесячный платёж по договору, как правило, уже включает основные расходы арендатора.</p>
            <p>Если важны гибкость, быстрый запуск и снижение административной нагрузки, коворкинг или сервисный офис часто оказываются практичнее классической аренды.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-handshake-o" aria-hidden="true"></i>
            Как арендовать офис в Москва-Сити напрямую от собственника?
          </summary>
          <div class="faq-item__content">
            <p>Moscow City Towers работает по прямым договорам аренды от собственников и управляющих компаний. Это исключает посредников, субаренду и скрытые комиссии: услуги для арендатора остаются бесплатными, а вознаграждение агентства оплачивает арендодатель.</p>
            <p>Такой формат удобен, когда важны прозрачные условия, быстрый выход на сделку и работа с объектом без лишних согласований. Договор аренды на срок от 1 года подлежит государственной регистрации в установленном порядке.</p>
          </div>
        </details>
        <!-- СЕРВИСНЫЕ ОФИСЫ И КОВОРКИНГ -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-briefcase" aria-hidden="true"></i>
            Что такое сервисный офис в Москва-Сити и когда он выгоднее классической аренды?
          </summary>
          <div class="faq-item__content">
            <p>Сервисный офис в «Москва‑Сити» — это готовый к работе приватный блок с мебелью, техникой и набором услуг под управлением оператора: клининг, интернет, ресепшен, переговорные, административная поддержка.</p>
            <p>Такой формат выгоднее классической аренды, когда нужен быстрый старт, гибкая численность команды, минимальные вложения в отделку и оборудование, а также прозрачный единый платёж без сложной административной нагрузки.</p>
            <ul>
              <li>Быстрый запуск: заезд возможен за 1–3 дня вместо нескольких месяцев на ремонт и запуск.</li>
              <li>Гибкая численность: можно масштабировать количество рабочих мест под текущие задачи.</li>
              <li>Экономия CAPEX: не требуются вложения в отделку, мебель и технику.</li>
              <li>Краткосрочные проекты: удобно для задач с ограниченным сроком.</li>
              <li>Единый платёж: фиксируемые расходы без скрытых затрат по инфраструктуре.</li>
            </ul>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-coffee" aria-hidden="true"></i>
            В каких случаях лучше выбрать коворкинг в Сити вместо отдельного офиса?
          </summary>
          <div class="faq-item__content">
            <p>Коворкинг в «Москва‑Сити» выгоднее отдельного офиса, когда команде нужна гибкость без долгосрочных обязательств. Такой формат подходит фрилансерам, стартапам и небольшим растущим командам, которым важно быстро выйти на локацию и не тратить бюджет на запуск пространства.</p>
            <p>В тариф обычно входят мебель, техника, интернет, переговорные и клининг, поэтому расходы проще прогнозировать, а запуск — ускоряется. Это удобно для краткосрочных проектов, тестирования новой команды или работы с переменной численностью.</p>
            <p>Отдельный офис выигрывает, когда критичны приватность, стабильная крупная команда и полная адаптация пространства под процессы бизнеса. В таком случае коворкинг часто рассматривают как временное или переходное решение.</p>
          </div>
        </details>
        <!-- ПРОДАЖА ЖИЛЬЯ -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-home" aria-hidden="true"></i>
            Чем покупка апартаментов в Москва-Сити отличается от покупки обычной квартиры?
          </summary>
          <div class="faq-item__content">
            <p>Ключевое отличие — в юридическом статусе. Квартира относится к жилому фонду, а апартаменты в «Москва‑Сити» в большинстве случаев оформлены как коммерческий объект. Это влияет на регистрацию, налоги, коммунальные платежи и доступ к государственным льготам.</p>
            <ul>
              <li>Регистрация: в апартаментах, как правило, доступна только временная регистрация; постоянная регистрация ограничена.</li>
              <li>Налог на имущество: ставка по апартаментам обычно выше, чем по квартирам, и рассчитывается от кадастровой стоимости.</li>
              <li>Коммунальные платежи: чаще применяются коммерческие тарифы, выше, чем в стандартном жилом фонде.</li>
              <li>Льготы: имущественный вычет, материнский капитал и льготные ипотечные программы, как правило, недоступны.</li>
              <li>Инфраструктура: к апартаментным комплексам предъявляются иные требования, чем к классическим жилым домам.</li>
            </ul>
            <p>Апартаменты в Москва‑Сити выбирают за локацию, статус адреса, видовые характеристики и более низкий порог входа по сравнению с сопоставимыми квартирами в том же классе.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-credit-card" aria-hidden="true"></i>
            С каким бюджетом имеет смысл выходить на покупку апартаментов в башнях Сити?
          </summary>
          <div class="faq-item__content">
            <p>Бюджет на покупку апартаментов в «Москва‑Сити» зависит от формата лота и башни. Более доступный вход дают студии и компактные апартаменты в башнях IQ‑Квартал, ОКО и Neva Towers.</p>
            <ul>
              <li>Студия или небольшие апартаменты площадью 30–45 м² — ориентировочно от 30 до 50 млн ₽.</li>
              <li>Видовой или семейный лот в башне «Федерация» и сопоставимых проектах — от 70 до 100 млн ₽.</li>
            </ul>
            <p>В общую модель расходов имеет смысл сразу закладывать эксплуатационные платежи, налог на имущество, коммунальные платежи по коммерческим тарифам и стоимость машиноместа, если автомобиль используется ежедневно.</p>
          </div>
        </details>
        <!-- АРЕНДА ЖИЛЬЯ -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
            Для кого подходит долгосрочная аренда апартаментов в Москва-Сити?
          </summary>
          <div class="faq-item__content">
            <p>Долгосрочная аренда апартаментов в «Москва‑Сити» подходит тем, кому важны статус адреса, экономия времени и доступ к инфраструктуре делового кластера. Такой формат выбирают как для постоянного проживания, так и как инструмент поддержки рабочего графика в центре города.</p>
            <ul>
              <li>Топ‑менеджеры и специалисты из IT, консалтинга, финансового и корпоративного сектора, работающие в деловом центре.</li>
              <li>Командировочные с регулярными проектами в Москве.</li>
              <li>Экспаты, живущие и работающие в России по контракту.</li>
              <li>Региональные предприниматели с частыми визитами в столицу.</li>
              <li>Семьи, для которых важны фитнес, рестораны, сервисы и безопасность кластера.</li>
              <li>Потенциальные покупатели, которые хотят протестировать жизнь в Сити перед сделкой.</li>
            </ul>
            <p>При выборе башни обращают внимание не только на планировку и вид, но и на приватность, интенсивность потоков и окружение. Для более спокойного сценария часто выбирают Neva Towers, тогда как башни с активным офисным трафиком дают меньше приватности.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-calculator" aria-hidden="true"></i>
            Как формируется ставка на длительную аренду апартаментов в Москва-Сити?
          </summary>
          <div class="faq-item__content">
            <p>Ставка на длительную аренду апартаментов в «Москва‑Сити» зависит от расположения внутри кластера, этажа, вида, площади, планировки, состояния отделки и уровня инфраструктуры конкретной башни.</p>
            <ul>
              <li>Локация: башня «Федерация» обычно дороже, чем ОКО или Neva Towers, за счёт статуса и панорам.</li>
              <li>Этаж и вид: верхние этажи с панорамой ценятся выше.</li>
              <li>Площадь и планировка: чем больше метраж и сложнее планировочное решение, тем выше ставка в абсолютном выражении.</li>
              <li>Инфраструктура: консьерж‑сервис, фитнес, SPA, детские зоны, охраняемый паркинг.</li>
              <li>Состояние: свежий ремонт и встроенная техника поддерживают более высокий уровень ставки.</li>
              <li>Рынок: при дефиците качественных лотов ставки растут, при выходе новых проектов — корректируются.</li>
            </ul>
            <p>При сравнении предложений важно отдельно проверять, что входит в базовую ставку: часть коммунальных платежей может быть включена, а может считаться отдельно.</p>
          </div>
        </details>
        <!-- МАШИНОМЕСТА -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-car" aria-hidden="true"></i>
            Сколько стоят машиноместа в Москва-Сити — аренда и продажа?
          </summary>
          <div class="faq-item__content">
            <p>Стоимость машиномест в «Москва‑Сити» зависит от башни, типа паркинга и спроса в конкретном объекте. На практике аренда обычно начинается от 18 000 ₽/мес и может доходить до 28 000 ₽/мес и выше в наиболее востребованных башнях.</p>
            <ul>
              <li>IQ‑Квартал — от 18 000 ₽/мес.</li>
              <li>Федерация — от 25 000 ₽/мес.</li>
              <li>Neva Towers — от 28 000 ₽/мес.</li>
            </ul>
            <p>Эксплуатационные расходы в большинстве случаев уже входят в ставку аренды, но это стоит уточнять по каждому конкретному паркингу. Дополнительно имеет смысл обращать внимание на формат (подземный или надземный), закреплённое место, доступ 24/7, систему видеонаблюдения и наличие зарядок для электромобилей.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-clock-o" aria-hidden="true"></i>
            Когда имеет смысл брать долгосрочную аренду паркинга в Сити?
          </summary>
          <div class="faq-item__content">
            <p>Долгосрочная аренда паркинга в «Москва‑Сити» оправдана, если вы регулярно пользуетесь автомобилем и планируете оставаться в кластере длительное время. Закреплённое место экономит время и снимает вопрос ежедневного поиска парковки в перегруженной локации.</p>
            <ul>
              <li>Резидентам и арендаторам офисов в башнях, которые работают в Сити несколько лет.</li>
              <li>Компаниям, которым нужны места для сотрудников и регулярных визитов клиентов.</li>
              <li>Тем, кто не готов к покупке, но хочет зафиксировать ставку на срок договора.</li>
            </ul>
            <p>Перед подписанием договора важно проверить удобство конкретного места, расстояние до лифтов и выходов, наличие охраны и видеонаблюдения, включены ли коммунальные платежи и как прописана индексация. В разных башнях условия и уровень сервиса заметно различаются, поэтому сравнивать стоит не только цену, но и набор услуг.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
            Для кого покупка машиноместа в Москва-Сити выгоднее аренды?
          </summary>
          <div class="faq-item__content">
            <p>Покупка машиноместа в «Москва‑Сити» чаще всего выгоднее аренды для собственников и долгосрочных арендаторов апартаментов или офисов. В этом случае фиксируется место, снижаются риски ежедневного поиска парковки и появляется контролируемый актив на длительном горизонте.</p>
            <ul>
              <li>Собственникам недвижимости, которые планируют регулярно пользоваться объектом.</li>
              <li>Долгосрочным арендаторам офисов и апартаментов, которым важно закреплённое и безопасное место.</li>
              <li>Инвесторам, рассматривающим машиноместо как актив с потенциалом последующей сдачи в аренду.</li>
            </ul>
            <p>Покупка требует существенной начальной суммы и дополнительных расходов на содержание и налог. Если вы в кластере временно или не уверены в сроке использования, аренда остаётся более гибким и предсказуемым вариантом.</p>
          </div>
        </details>
        <!-- ТОРГОВЫЕ ПОМЕЩЕНИЯ -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-shopping-bag" aria-hidden="true"></i>
            Какие торговые помещения в Сити покупают под ритейл и шоурумы?
          </summary>
          <div class="faq-item__content">
            <p>Под ритейл и шоурумы в «Москва‑Сити» чаще всего покупают помещения с витринным остеклением, устойчивым потоком и понятной логистикой для клиентов. Конкретный формат зависит от модели бизнеса — от импульсных продаж до премиальной витрины бренда.</p>
            <ul>
              <li>Street‑retail на первых этажах с витринами — для высокой проходимости и максимальной видимости с пешеходного потока.</li>
              <li>Площади в торговых галереях, включая «Афимолл Сити», — когда важен общий трафик торгового центра.</li>
              <li>Помещения внутри башен, включая минус‑первые этажи и переходные зоны, — под премиальные шоурумы и закрытые форматы.</li>
              <li>Крупные лоты от 500 м² — под флагманские магазины и комбинированные форматы.</li>
            </ul>
            <p>Ключевые критерии выбора — локация, характер трафика, электрическая мощность, вентиляция, высота потолков и возможность размещения наружной рекламы. Для ритейла в Сити важна не только площадь, но и то, как помещение работает на бренд и обеспечивает устойчивый поток клиентов.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-cutlery" aria-hidden="true"></i>
            Как выбрать помещение в Москва-Сити под ресторан или премиальный магазин?
          </summary>
          <div class="faq-item__content">
            <p>При выборе помещения под ресторан или премиальный магазин в Москва‑Сити важно оценивать три блока параметров: технические характеристики, трафик и юридические условия сделки.</p>
            <p>Для ресторана критичны высокие потолки, достаточная электрическая мощность для кухни и продуманная система вентиляции с вытяжкой. Для магазина приоритетны витринное остекление, отдельный вход с улицы или сильная позиция в торговой галерее.</p>
            <p>По трафику ресторану нужен устойчивый офисный поток в часы обеда и ужина, а ритейлу — стабильный пешеходный поток в переходах и торговых зонах, включая «Афимолл Сити». Перед сделкой стоит проверить, соответствует ли вид разрешённого использования планируемой деятельности, нет ли обременений и как в договоре зафиксированы срок, индексация и штрафные условия.</p>
          </div>
        </details>
        <!-- ГОТОВЫЙ АРЕНДНЫЙ БИЗНЕС -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-pie-chart" aria-hidden="true"></i>
            Что даёт покупка готового арендного бизнеса (ГАБ) в небоскрёбах Москва-Сити?
          </summary>
          <div class="faq-item__content">
            <p>Покупка готового арендного бизнеса в небоскрёбах «Москва‑Сити» даёт инвестору уже работающий актив с действующим арендным потоком. Доход начинается сразу после сделки, без паузы на поиск арендатора и запуск объекта.</p>
            <ul>
              <li>Мгновенный доход: арендные платежи начинают поступать сразу после перехода права собственности.</li>
              <li>Долгосрочные договоры: в состав сделки часто входят контракты на несколько лет с надёжными компаниями.</li>
              <li>Предсказуемость: фиксированные ставки, индексация, депозиты, штрафы за досрочный выход.</li>
              <li>Ликвидность: статусная локация поддерживает интерес к объекту и его перепродаже.</li>
              <li>Пассивный формат: часть лотов предлагается с профессиональным управлением.</li>
            </ul>
            <p>Перед покупкой важно проверить юридическую чистоту договоров, историю объекта и платёжную дисциплину арендатора. Для инвестора это не просто площадь, а готовая модель дохода, в которой ключевую роль играют качество арендатора и условия контракта.</p>
          </div>
        </details>
        <!-- СОПУТСТВУЮЩИЕ УСЛУГИ -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-wrench" aria-hidden="true"></i>
            Вы помогаете с ремонтом и отделкой офисов в Москва-Сити?
          </summary>
          <div class="faq-item__content">
            <p>Да, мы сопровождаем подготовку офисов к заезду в любой башне «Москва‑Сити». Формат работ зависит от задачи — от базовой подготовки до проекта под ключ.</p>
            <ul>
              <li>Ремонт и отделка офисов — от косметического уровня до премиального, по согласованному проекту.</li>
              <li>Клининг офисов — регулярная уборка с использованием профессионального оборудования.</li>
              <li>Брендирование помещений — навигация, логотипы, элементы фирменного стиля.</li>
              <li>Меблирование офисов — подбор и расстановка мебели под планировку.</li>
              <li>Дизайн‑проект — индивидуальная концепция офиса под задачи компании.</li>
            </ul>
            <p>Если офис арендуется через Moscow City Towers, отделку можно сразу встроить в сценарий запуска и сократить срок выхода на работу. Это снижает количество подрядчиков и упрощает управление проектом.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-file-text-o" aria-hidden="true"></i>
            Какие налоги и операционные расходы при аренде или покупке офиса в Москва-Сити?
          </summary>
          <div class="faq-item__content">
            <p>При аренде офиса в «Москва‑Сити» бюджет обычно складывается из арендной ставки, эксплуатационных расходов и коммунальных платежей. Для офисов ОРЕХ часто находится в диапазоне 3 700–7 300 ₽/м² в год, а НДС в большинстве случаев начисляется сверх ставки, если арендодатель работает на общей системе налогообложения.</p>
            <p>При покупке офиса основные регулярные расходы — налог на имущество и содержание объекта. Для апартаментов, если покупка оформляется на физическое лицо, налоговая нагрузка и режим могут отличаться, поэтому параметры стоит уточнять по каждому объекту.</p>
            <ul>
              <li>Аренда: арендная ставка + ОРЕХ + коммунальные платежи.</li>
              <li>НДС: как правило, 20% сверх ставки при ОСНО.</li>
              <li>Покупка: налог на имущество и расходы на содержание.</li>
              <li>Апартаменты: налоговый режим зависит от статуса объекта и статуса собственника.</li>
            </ul>
            <p>Перед сделкой важно уточнять, что входит в заявленную ставку: ОРЕХ, НДС и коммунальные платежи часто вынесены отдельно, и итоговый бюджет может заметно отличаться от базовой цифры.</p>
          </div>
        </details>
        <!-- ДОВЕРИЕ / WHO WE ARE -->
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-diamond" aria-hidden="true"></i>
            Чем Moscow City Towers отличается от классического агентства недвижимости?
          </summary>
          <div class="faq-item__content">
            <p>Moscow City Towers — специализированный брокер по ММДЦ «Москва‑Сити», а не универсальное агентство. Фокус — офисы, апартаменты, торговые помещения, машиноместа и готовый арендный бизнес исключительно в башнях Сити.</p>
            <p>Узкая специализация даёт глубокую экспертизу по локации, управляющим компаниям, фактическим ставкам и особенностям каждого здания. Это позволяет работать не по среднерыночным оценкам, а по реальным условиям конкретных объектов и быстрее подбирать решения под задачи клиента.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-shield" aria-hidden="true"></i>
            Как вы снижаете риски при покупке или аренде недвижимости в Сити?
          </summary>
          <div class="faq-item__content">
            <p>Мы выстраиваем многоуровневую проверку объекта: юридическую экспертизу, анализ собственника или девелопера, сверку рыночных условий и структурирование расчётов.</p>
            <ul>
              <li>Юридическая проверка: история объекта, обременения, ограничения, правоустанавливающие документы.</li>
              <li>Проверка собственника или девелопера: репутация, финансовая устойчивость, наличие судебных споров.</li>
              <li>Анализ рынка: сопоставление заявленных ставок с фактическими сделками в башне.</li>
              <li>Структурирование сделки: использование эскроу, безопасные расчёты, выбор корректного режима налогообложения.</li>
              <li>Сопровождение: от переговоров до регистрации прав или подписания договора аренды.</li>
            </ul>
            <p>Для покупателя юридическое сопровождение предоставляется без дополнительной оплаты. Такой подход снижает риск ошибок на этапах выбора объекта, согласования условий и оформления документов.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-star" aria-hidden="true"></i>
            С какими клиентами вы работаете и какие результаты можете показать?
          </summary>
          <div class="faq-item__content">
            <p>Наши клиенты — частные инвесторы, покупатели для себя, экспаты и компании, приобретающие или арендующие объекты в ключевых башнях Москва‑Сити. Мы работаем с офисами, апартаментами, торговыми помещениями, машиноместами и готовым арендным бизнесом.</p>
            <p>По запросу предоставляем кейсы с конкретными параметрами: тип объекта, бюджет, срок сделки, достигнутый финансовый результат или экономия. Консультируем на русском и английском языках.</p>
          </div>
        </details>
        <details class="faq-item">
          <summary class="faq-item__title">
            <i class="fa fa-star" aria-hidden="true"></i>
            СПЕЦИАЛЬНОЕ ПРЕДЛОЖЕНИЕ ПРОДАЖА ПОСЛЕДНЕГО ОФИСА В iCITY
          </summary>
          <div class="faq-item__content">
            <p>По данным на текущий момент, в продаже представлено офисное помещение в башне iCity, площадью 1789 м² на 15 этаже, по адресу: Москва, улица Ермакова Роща, 1.</p>
          </div>
        </details>
      </div>
    </div>
  </div>
</div>
<!-- ===== /FAQ ===== -->
      <!-- start service -->
      <section id="service">
        <div class="container">
          <div class="row unset_row">
            <div class="col-md-12">
              <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s"><span>Аренда</span> офисов - специальные предложения в <span>МОСКВА-СИТИ</span></h2>
            </div>
          <div class="col-md-6 wow fadeIn srvccust" data-wow-offset="50" data-wow-delay="0.6s">
              <div id="first-slider" class="special-arend-slider">
                            <div id="carousel-example-generic1" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic1" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic1" data-slide-to="1" class=""></li>
                                    <li data-target="#carousel-example-generic1" data-slide-to="2" class=""></li>
                                    <li data-target="#carousel-example-generic1" data-slide-to="3" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                    <img src="../../images/ofisy/rent/federation-east/0179-1.jpg" alt="Офис в аренду 179 кв.м в Башне Федерация" class="item itemop slide1 active">
                                    <img src="../../images/ofisy/rent/federation-east/0179-2.jpg" alt="Офис в аренду 179 кв.м в Башне Федерация" class="item itemop slide2">
                                    <img src="../../images/ofisy/rent/federation-east/0179-3.jpg" alt="Офис в аренду 179 кв.м в Башне Федерация" class="item itemop slide3">
                                    <img src="../../images/Недвижимость-Москва-Сити.gif" alt="Офис в аренду 179 кв.м в БЦ Башня Федерация" class="item itemop slide4">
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
                        <a href="/rent/fed-vostok/ofis179" target="_blank" rel="noopener" class="nolinkdeco">
              <h3 class="text-center">Аренда офиса 179 м<sup>2</sup></h3>
                        <h4 class="betterchoise"> 80 000 рублей / м<sup>2</sup> / год</h4>
                        <h5 class="betterchoise"> Помещение с выполненной отделкой </h5>
                        <h6 class="betterchoise"> Бизнес-центр "Башня Федерация Восток" - 17 этаж</h6>
                        </a>
                        <p>Два блока 99,7 м2 + 79 м2, объединенные проходом. 4 кабинета, 2 open space. Эксплуатационные расходы включены, УСН, два депозита, коммунальные расходы оплачиваются отдельно. Помещение предлагается со стандартной офисной отделкой. Отличные виды с высоты 17-го этажа. <a href="/rent/fed-vostok/ofis179" target="_blank" rel="noopener">Подробнее на странице помещения</a> или по телефону: <br>  <a href="tel:+74957484088" class="tel-number phone-calltracking">✆ +7 (495) 748-40-88</a></p>
            </div>
                <div class="col-md-6 wow fadeIn srvccust" data-wow-offset="50" data-wow-delay="0.6s">
                <div id="first-slider" class="special-arend-slider">
                            <div id="carousel-example-generic3" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic3" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic3" data-slide-to="1" class=""></li>
                                    <li data-target="#carousel-example-generic3" data-slide-to="2" class=""></li>
                                    <li data-target="#carousel-example-generic3" data-slide-to="3" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                    <img src="../../images/ofisy/rent/iq-quarter/0083-1.jpg" alt="Офис в аренду 83 кв.м в БЦ IQ квартал" class="item itemop slide1 active">
                                    <img src="../../images/ofisy/rent/iq-quarter/0083-2.jpg" alt="Офис в аренду 83 кв.м в БЦ IQ квартал" class="item itemop slide2">
                                    <img src="../../images/ofisy/rent/iq-quarter/0083-3.jpg" alt="Офис в аренду 83 кв.м в БЦ IQ квартал" class="item itemop slide3">
                                    <img src="../../images/Недвижимость-Москва-Сити.gif" alt="Офис в аренду 1950 кв.м в БЦ Башня Федерация (Восток)" class="item itemop slide4">
                                </div>
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic3" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic3" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>
                        </div>
                <a href="/rent/iq/ofis83" target="_blank" rel="noopener" class="nolinkdeco">
                        <h3 class="text-center">Аренда офиса 83 м<sup>2</sup></h3>
                        <h4 class="betterchoise"> 89 628 рублей / м<sup>2</sup> / год</h4>
                        <h5 class="betterchoise"> Помещение с выполненной отделкой </h5>
                        <h6 class="betterchoise"> Бизнес-центр "IQ-квартал" - 17 этаж</h6>
                        </a>
                        <p>Завораживающие виды с 17-го этажа. Возможен вариант сдачи офиса с мебелью и без. Высококачественная офисная отделка внутри помещения, предлагаемого в аренду и в местах общего пользования. Долгосрочный прямой договор аренды. <a href="/rent/iq/ofis83" target="_blank" rel="noopener">Подробнее на странице помещения</a> или по телефону:  <br>  <a href="tel:+74957484088" class="tel-number phone-calltracking">✆ +7 (495) 748-40-88</a></p>
                    </div>
<div class=" col-md-8 for_btnplus" align="center">
<a data-scroll href="/arenda" class="btn btn-default wow fadeInUp btnplus" data-wow-offset="50" data-wow-delay="0.6s" title="Каталог вакантных офисных помещений в Москва-Сити в прямую аренду от собственников">АРЕНДА ОФИСОВ в Москва-Сити — Каталог актуальных предложений</a>
</div>
          </div>
        </div>
      </section>
      <!-- end servie -->
<hr>
        <!-- start service -->
        <section id="service">
            <div class="container">
                <div class="row unset_row">
                    <div class="col-md-12">
                    <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s"><span>Продажа</span> офисов - специальные предложения в <span>МОСКВА-СИТИ</span></h2>
                    </div>
                <div class="col-md-4 wow fadeIn srvccust" data-wow-offset="50" data-wow-delay="0.6s">
                <div id="first-slider" class="special-arend-slider">
                            <div id="carousel-example-generic4" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic4" data-slide-to="0" class="active"></li>
                                    <li data-target="#carousel-example-generic4" data-slide-to="1" class=""></li>
                                    <li data-target="#carousel-example-generic4" data-slide-to="2" class=""></li>
                                    <li data-target="#carousel-example-generic4" data-slide-to="3" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                    <img src="../../images/ofisimg/sale/City-of-Capitals-Moscow/185-1.jpg" alt="Офис на продажу 185 кв.м в МФК Город Столиц Москва" class="item itemop slide1 active">
                                    <img src="../../images/ofisimg/sale/City-of-Capitals-Moscow/185-2.jpg" alt="Офис на продажу 185 кв.м в МФК Город Столиц Москва" class="item itemop slide2">
                                    <img src="../../images/ofisimg/sale/City-of-Capitals-Moscow/185-3.jpg" alt="Офис на продажу 185 кв.м в МФК Город Столиц Москва" class="item itemop slide3">
                                    <img src="../../images/Недвижимость-Москва-Сити.gif" alt="Офис на продажу 185 кв.м в МФК Город Столиц Москва" class="item itemop slide4">
                                </div>
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic4" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic4" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>
                        </div>
                        <a href="/sale/City-of-Capitals-Moscow/ofis185" target="_blank" rel="noopener" class="nolinkdeco">
                        <h3 class="text-center">185 м<sup>2</sup></h3>
                        <h4 class="betterchoise"> 558 990 рублей / м<sup>2</sup></h4>
                        <h5 class="betterchoise"> Помещение с отделкой </h5>
                        <h6 class="betterchoise"> Бизнес-центр "Город Столиц" - 23 этаж</h6>
                        </a>
                        <p>Продается офисное помещение от собственника в бизнес-центре "Город Столиц" на территории Москва-Сити. В помещении произведены ремонтные работы - смешанная планировка, отделка класса "А". Состояние "готово к въезду". Можете приобрести данный офис уже сейчас. <a href="/sale/City-of-Capitals-Moscow/ofis185" target="_blank" rel="noopener">Подробнее на странице помещения</a> или по телефону: <br>  <a href="tel:+74957484088" class="tel-number phone-calltracking">✆ +7 (495) 748-40-88</a></p>
                    </div>
                <div class="col-md-4 wow fadeIn srvccust" data-wow-offset="50" data-wow-delay="0.6s">
                <div id="first-slider" class="special-arend-slider">
                            <div id="carousel-example-generic5" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic5" data-slide-to="0" class=""></li>
                                    <li data-target="#carousel-example-generic5" data-slide-to="1" class="active"></li>
                                    <li data-target="#carousel-example-generic5" data-slide-to="2" class=""></li>
                                    <li data-target="#carousel-example-generic5" data-slide-to="3" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                    <img src="../../images/ofisimg/sale/fed-vostok/599-1.jpg" alt="Продажа офиса 599 кв.м в БЦ  Башня Федерация (Восток)" class="item itemop slide1">
                                    <img src="../../images/ofisimg/sale/fed-vostok/599-2.jpg" alt="Продажа офиса 599 кв.м в БЦ  Башня Федерация (Восток)" class="item itemop slide2 active">
                                    <img src="../../images/ofisimg/sale/fed-vostok/599-3.jpg" alt="Продажа офиса 599 кв.м в БЦ  Башня Федерация (Восток)" class="item itemop slide3">
                                    <img src="../../images/Недвижимость-Москва-Сити.gif" alt="Продажа офиса в Москва Сити 599 м2 в БЦ Башня Федерация (Восток)" class="item itemop slide4">
                                </div>
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic5" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic5" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>
                        </div>
                        <a href="/sale/fed-vostok/ofis599" target="_blank" rel="noopener" class="nolinkdeco">
                        <h3 class="text-center">599 м<sup>2</sup></h3>
                        <h4 class="betterchoise"> 430 000 рублей / м<sup>2</sup></h4>
                        <h5 class="betterchoise"> Помещение с выполненной отделкой </h5>
                        <h6 class="betterchoise"> Бизнес-центр "Федерация Восток" - 18 этаж</h6>
                        </a>
                        <p>Готовый к въезду офис на 18-м этаже БЦ "Федерация Восток" в ММДЦ Москва-Сити, здание с самым высоким атриумом в европе. Панорамные лифты. В отделке помещения использованы качественные материалы. Продается за выездом арендатора (зарубежная компания) по специальной цене 430 тысяч рублей за квадратный метр. <a href="/sale/fed-vostok/ofis599" target="_blank" rel="noopener">Подробнее на странице помещения</a> или по телефону:<br>  <a href="tel:+74957484088" class="tel-number phone-calltracking">✆ +7 (495) 748-40-88</a></p>
                    </div>
                <div class="col-md-4 wow fadeIn srvccust" data-wow-offset="50" data-wow-delay="0.6s">
                <div id="first-slider" class="special-arend-slider">
                            <div id="carousel-example-generic6" class="carousel slide carousel-fade">
                                <!-- Indicators -->
                                <ol class="carousel-indicators">
                                    <li data-target="#carousel-example-generic6" data-slide-to="0" class=""></li>
                                    <li data-target="#carousel-example-generic6" data-slide-to="1" class="active"></li>
                                    <li data-target="#carousel-example-generic6" data-slide-to="2" class=""></li>
                                    <li data-target="#carousel-example-generic6" data-slide-to="3" class=""></li>
                                </ol>
                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                    <img src="../../images/ofisimg/sale/Empire/2960-1.jpg" alt="Офис на продажу 2960 кв.м в БЦ Империя" class="item itemop slide1">
                                    <img src="../../images/ofisimg/sale/Empire/2960-2.jpg" alt="Офис на продажу 2960 кв.м в БЦ Империя" class="item itemop slide2 active">
                                    <img src="../../images/ofisimg/sale/Empire/2960-3.jpg" alt="Офис на продажу 2960 кв.м в БЦ Империя" class="item itemop slide3">
                                    <img src="../../images/Недвижимость-Москва-Сити.gif" alt="Продажа офиса в Москва Сити 2960 м2 в БЦ Империя" class="item itemop slide4"> 
                                </div>
                            </div>
                            <!-- End Wrapper for slides--><a class="left carousel-control" href="#carousel-example-generic6" role="button" data-slide="prev">
                                    <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                                </a>
                            <a class="right carousel-control" href="#carousel-example-generic6" role="button" data-slide="next">
                                    <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                                </a>
                        </div>
                        <a href="/sale/Empire/ofis2960" target="_blank" rel="noopener" class="nolinkdeco">
                        <h3 class="text-center">2960 м<sup>2</sup></h3>
                        <h4 class="betterchoise"> 430 000 рублей / м<sup>2</sup></h4>
                        <h5 class="betterchoise"> Помещение с офисной отделкой </h5>
                        <h6 class="betterchoise"> Бизнес-центр "Империя Тауэр" - 18 этаж</h6>
                        </a>
                        <p>Продажа помещения в 2960 кв.м на 18-м этаже бизнес-центра "Империя Тауэр". Специальная цена, в качестве премии за приобретение помещения крупной площади. Вы можете купить данный офис в Москва-Сити в лизинг или кредит с помощью банков партнеров. Информация предоставляется по запросу. <a href="/sale/Empire/ofis2960" target="_blank" rel="noopener">Подробнее на странице помещения</a> или по телефону:<br>  <a href="tel:+74957484088" class="tel-number phone-calltracking">✆ +7 (495) 748-40-88</a></p>
                    </div>
<div class=" col-md-8 for_btnplus" align="center">
<a data-scroll href="/sale" class="btn btn-default wow fadeInUp btnplus" data-wow-offset="50" data-wow-delay="0.6s" title="Каталог вакантных офисных помещений в Москва-Сити на продажу от собственников">ПРОДАЖА ОФИСОВ в Москва-Сити — Каталог актуальных предложений</a>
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