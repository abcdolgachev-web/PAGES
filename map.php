<!DOCTYPE html>
<html lang="ru">
<?php
    $title = "Карта Москва-Сити: схема башен и расположение зданий ММДЦ";
    $description = "Подробная карта Москва-Сити: расположение башен, схема зданий ММДЦ, удобные карты Google и Яндекс, 3D-обзор и информация о переходах, входах и парковках.";
    $keywords = "карта Москва Сити, схема башен Москва Сити, карта ММДЦ, расположение зданий Москва Сити, moscow city map";
    include 'components/head.php';
?>

<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content='<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://moscow-city-towers.ru/#organization",
      "name": "MOSCOW-CITY-TOWERS",
      "url": "https://moscow-city-towers.ru/",
      "telephone": "+7-495-748-40-88",
      "email": "info@moscow-city-towers.ru",
      "logo": "https://moscow-city-towers.ru/images/logo.png",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Москва",
        "addressCountry": "RU"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://moscow-city-towers.ru/map#webpage",
      "url": "https://moscow-city-towers.ru/map",
      "name": "Карта Москва-Сити: схема башен и расположение зданий ММДЦ",
      "description": "Подробная карта Москва-Сити: расположение башен, схема зданий ММДЦ, удобные карты Google и Яндекс, 3D-обзор и информация о переходах, входах и парковках.",
      "inLanguage": "ru-RU",
      "isPartOf": {
        "@id": "https://moscow-city-towers.ru/#website"
      },
      "publisher": {
        "@id": "https://moscow-city-towers.ru/#organization"
      }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://moscow-city-towers.ru/map#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "МОСКВА-СИТИ",
          "item": "https://moscow-city-towers.ru/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Контакты",
          "item": "https://moscow-city-towers.ru/kontakty"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Карта Москва-Сити",
          "item": "https://moscow-city-towers.ru/map"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://moscow-city-towers.ru/map#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "В какой части города находится Москва-Сити?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Москва-Сити расположен на Пресненской набережной в западной части центра Москвы, рядом с Третьим транспортным кольцом и крупными магистралями, что обеспечивает удобный доступ на автомобиле и общественном транспорте."
          }
        },
        {
          "@type": "Question",
          "name": "Как понять, где расположена нужная башня на карте?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Выберите карту Google или Яндекс на странице и введите название башни, например «Башня Федерация», «ОКО» или «Империя». Также можно воспользоваться схемой расположения зданий ниже, где показано взаимное расположение башен относительно набережной, ТРЦ «Афимолл Сити» и метро."
          }
        },
        {
          "@type": "Question",
          "name": "Где лучше парковаться, если офис или апартаменты в конкретной башне?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "На Яндекс.Картах удобно посмотреть ближайшие подземные и наземные парковки к выбранной башне. При подборе офиса или апартаментов специалисты MOSCOW-CITY-TOWERS подскажут оптимальные парковочные зоны и варианты аренды или покупки машиноместа в нужном корпусе."
          }
        },
        {
          "@type": "Question",
          "name": "Как связаны карты с разделом «Как добраться до Москва-Сити»?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Сначала на странице «Карта Москва-Сити» выберите нужную башню на онлайн-карте или схеме, а затем перейдите в раздел «Как добраться до Москва-Сити», чтобы подобрать маршрут на метро, МЦК, автомобиле или такси. В разделе подробно описаны варианты подъезда к основным башням и точки входа на территорию делового центра."
          }
        },
        {
          "@type": "Question",
          "name": "Можно ли подобрать офис или апартаменты в конкретной башне Москва-Сити?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Да, на сайте MOSCOW-CITY-TOWERS представлены актуальные предложения по аренде и продаже офисов, апартаментов, торговых помещений и парковочных мест в башнях Москва-Сити. Достаточно указать менеджеру интересующую башню, и вам подберут варианты с учетом площади, бюджета и требований к виду из окон."
          }
        },
        {
          "@type": "Question",
          "name": "Если сложно сориентироваться по карте, можно ли получить консультацию?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Если вам сложно разобраться в карте и схемах Москва-Сити, оставьте заявку через форму обратной связи или позвоните по телефону, указанному на сайте. Специалисты подробно объяснят, где находится нужная башня, как удобнее подъехать и какие объекты сейчас доступны в выбранном здании."
          }
        }
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://moscow-city-towers.ru/#website",
      "url": "https://moscow-city-towers.ru/",
      "name": "MOSCOW-CITY-TOWERS",
      "inLanguage": "ru-RU",
      "publisher": {
        "@id": "https://moscow-city-towers.ru/#organization"
      }
    }
  ]
}
</script>
';
?>

    <body id="top">
        <?php include 'components/yandexMetrika.php'; ?>

        <?php include 'components/preloader.php'; ?>

        <?php include 'components/header.php'; ?>

        <?php include 'components/navigation.php'; ?>

        <div class="container">
            <ul class="crumbs-menu">
                <li><a href="/">МОСКВА-СИТИ</a></li>
                <li><a href="/kontakty">Контакты</a></li>
                <li><a href="/map" class="crumbs-menu_active">Карта</a></li>
            </ul>
        </div>
        <!-- start contact -->
        <section id="contact">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                            Карта <span>Москва-Сити</span>
                        </h1>
                        <p style="text-align:center; max-width:840px; margin:0 auto 25px auto;">
                            На этой странице представлена карта Москва-Сити с привязкой к башням делового центра, пешеходным переходам, входам, парковкам и ТРЦ «Афимолл Сити». 
                            Используйте схемы и онлайн‑карты ниже, чтобы выбрать нужную башню и понять, как удобнее подъехать или дойти до здания.
                        </p>
                    </div>

                    <!-- Блок Google Maps -->
                    <div class="col-md-12">
                        <h3 style="text-align:center; margin-top:30px;">
                            <span style="color:#8bc1e0;">Москва-Сити</span> на картах Google
                        </h3>
                        <p style="text-align:center; max-width:760px; margin:0 auto 15px auto;">
                            Карта Google удобно подходит для построения автомобильного маршрута к выбранной башне Москва-Сити, оценки загруженности дорог и подбора оптимального пути 
                            с учётом пробок. Вы можете масштабировать карту, переключаться в режим «Спутник» и сразу проложить маршрут до делового центра от вашей точки.
                        </p>
                    </div>
                    <div class="col-md-12 yanmap">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d19590.527317936852!2d37.51995662519945!3d55.74852876336635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54bd959fae96f%3A0x313f8b34f220d7d3!2zMS3QuSDQmtGA0LDRgdC90L7Qs9Cy0LDRgNC00LXQudGB0LrQuNC5INC_0YAt0LQsIDIxLCDQnNC-0YHQutCy0LAsIDEyMzMxNw!5e0!3m2!1sru!2sru!4v1502377838694" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
                    </div>

                    <!-- Блок Яндекс.Карты -->
                    <div class="col-md-12">
                        <h3 style="text-align:center; margin-top:30px;">
                            <span style="color:#8bc1e0;">Москва-Сити</span> на картах Yandex
                        </h3>
                        <p style="text-align:center; max-width:760px; margin:0 auto 15px auto;">
                            Яндекс.Карты детально показывают дворовые проезды, подземные и наземные парковки, а также входы в башни Москва-Сити. 
                            Через этот сервис удобно ориентироваться при поездке на такси или личном автомобиле, выбирать точку высадки и находить ближайшие парковочные зоны.
                        </p>
                    </div>
                    <div class="col-md-12 yanmap">
                        <iframe src="https://yandex.ru/map-widget/v1/-/CBuEZZUP8D" width="100%" height="400" frameborder="0" allowfullscreen="true"></iframe>
                    </div>

                    
                    <!-- Блок Яндекс.Карты -->
                    <div class="col-md-12">
                        <h3 style="text-align:center; margin-top:30px;">
                            <span style="color:#8bc1e0;">Москва-Сити</span> на картах 2ГИС
                        </h3>
                        <p style="text-align:center; max-width:760px; margin:0 auto 15px auto;">
                            2ГИС детально показывают карты башен и этажей — легко найти нужный вход, офис или заведение внутри комплекса. Точные адреса, телефоны, часы работы и отзывы по всем компаниям в Москва-Сити.
                        </p>
                    </div>
                    <div class="col-md-12 yanmap">
                        <iframe id="map_532155378" frameborder="0" width="100%" height="400px" src="https://makemap.2gis.ru/widget?data=eJw1jsFuhDAMRP_FvUYrQsIG8gFb9ba3Sq32gIjbRgo4Cl6pW8S_10Drk-XxzLwFqAQsGJ6RRuQScQb_vgA_MoKHC_Z8LwgKcqGMhXd9gYESFdGfqrrVH7XoHDltDlkDzkOJmSNNx-HnZQr4DV5X_7Mq-DwKH1vcX9uV4sTyP5BAxannHca4U2NMV2nVNCdnW1O1N_HHAN7Z9aZg7POV5nj0LZB6Bn-8nnXdaSMGaxWkTd7DnKvPne2MM8YJHdEobI1kCjel9PqFmN72K5c7rr910Vj1" sandbox="allow-modals allow-forms allow-scripts allow-same-origin allow-popups allow-top-navigation-by-user-activation"></iframe>
                    </div>

                    <!-- 3D блок -->
<!--                    <div class="col-md-12">
                        <h3 style="text-align:center; margin-top:30px;">
                            <span style="color:#8bc1e0;">Москва-Сити</span> 3D
                        </h3>
                        <p style="text-align:center; max-width:760px; margin:0 auto 15px auto;">
                            Объёмное 3D‑представление Москва-Сити помогает понять, как расположены башни относительно набережной Москва‑реки, ТТК, моста «Багратион» и ТРЦ «Афимолл Сити». 
                            Такой формат особенно полезен, если вы выбираете офис или апартаменты и хотите оценить видовые характеристики и окружение здания.
                        </p>
                    </div>
                    <div class="yanmap">
                        <!~~ здесь при необходимости можно разместить 3D-схему или панораму ~~>
                        <!~~ <img src="images/map/1.jpg" width="100%" alt="Москва-Сити 3D"> ~~>
                    </div>-->

                    <!-- Схема расположения зданий -->
                    <div class="col-md-12">
                        <h3 style="text-align:center; margin-top:30px;">
                            <span style="color:#8bc1e0;">Москва-Сити</span> схема расположения зданий
                        </h3>
                        <p style="text-align:center; max-width:760px; margin:0 auto 15px auto;">
                            На схеме ниже показано взаимное расположение ключевых башен делового центра: «Федерация», «ОКО», «Империя», «Город Столиц», «Башня на Набережной» и других объектов ММДЦ. 
                            Схема помогает быстро сориентироваться, где находится нужная башня, как она привязана к набережной, ТРЦ «Афимолл Сити», метро «Деловой центр» и пешеходным переходам.
                        </p>
                    </div>
                    <div class="yanmap">
                        <img src="images/map/2.jpg" width="100%" alt="Схема расположения зданий Москва-Сити">
                    </div>

                    <!-- Инфо-блок и связка с маршрутами -->
                    <div class="col-md-12" style="margin-top:30px;">
                        <div style="max-width:860px; margin:0 auto;">
                            <h2 style="font-size:22px; text-align:center; margin-bottom:15px;">
                                Как пользоваться картой Москва-Сити
                            </h2>
                            <p style="text-align:justify;">
                                Выберите на карте или схеме нужную башню, а затем воспользуйтесь разделом 
                                <a href="/route">«Как добраться до Москва-Сити»</a>, чтобы подобрать оптимальный маршрут на автомобиле, метро, МЦК или такси. 
                                Мы подробно описали варианты подъезда к основным башням, парковочные зоны и пешеходные маршруты внутри комплекса.
                            </p>
                            <p style="text-align:justify;">
                                Если вы планируете аренду или покупку офиса, апартаментов или торговых помещений в Москва-Сити, сообщите нам, в какой башне вы рассматриваете объект. 
                                Мы подберём актуальные предложения и подскажем, как удобнее заезжать и ориентироваться на территории делового центра.
                            </p>
                        </div>
                    </div>

                    <!-- Лёгкий коммерческий CTA -->
                    <div class="col-md-12" style="margin-top:25px; margin-bottom:10px;">
                        <div style="max-width:860px; margin:0 auto; text-align:center; padding:15px 20px; border:1px solid #e0e0e0; border-radius:4px;">
                            <p style="margin-bottom:10px;">
                                Нужна помощь с выбором башни или маршрута в Москва-Сити?
                            </p>
                            <p style="margin-bottom:0;">
                                Оставьте заявку в форме ниже или свяжитесь с нами по телефону — мы бесплатно проконсультируем по расположению зданий, парковкам 
                                и подскажем, какие объекты сейчас доступны в интересующей вас башне.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>


                    <!-- FAQ по карте и расположению башен -->
                    <div class="col-md-12" style="margin-top:30px; margin-bottom:10px;">
                        <div style="max-width:900px; margin:0 auto;">
                            <h2 style="font-size:22px; text-align:center; margin-bottom:20px;">
                                Частые вопросы о карте Москва-Сити
                            </h2>

                            <h3 style="font-size:18px; margin-bottom:5px;">
                                В какой части города находится Москва-Сити?
                            </h3>
                            <p style="margin-bottom:15px; text-align:justify;">
                                Москва-Сити расположен на Пресненской набережной в западной части центра Москвы, рядом с Третьим транспортным кольцом и на пересечении нескольких крупных магистралей.
                                Такое расположение обеспечивает удобный доступ как на автомобиле, так и на общественном транспорте.
                            </p>

                            <h3 style="font-size:18px; margin-bottom:5px;">
                                Как понять, где расположена нужная башня на карте?
                            </h3>
                            <p style="margin-bottom:15px; text-align:justify;">
                                Откройте карту Google или Яндекс выше и введите название башни (например, «Башня Федерация», «ОКО», «Империя»).
                                На схеме ниже вы можете увидеть взаимное расположение башен относительно друг друга, набережной и ТРЦ «Афимолл Сити».
                            </p>

                            <h3 style="font-size:18px; margin-bottom:5px;">
                                Где лучше парковаться, если офис или апартаменты в конкретной башне?
                            </h3>
                            <p style="margin-bottom:15px; text-align:justify;">
                                На Яндекс.Картах удобно посмотреть ближайшие подземные и наземные парковки к выбранной башне.
                                Если вы планируете аренду офиса или апартаментов, мы подскажем оптимальные парковочные зоны и варианты аренды или покупки машиноместа в нужном корпусе.
                            </p>

                            <h3 style="font-size:18px; margin-bottom:5px;">
                                Как связаны карты с разделом «Как добраться до Москва-Сити»?
                            </h3>
                            <p style="margin-bottom:15px; text-align:justify;">
                                Сначала выберите башню на карте или схеме, а затем перейдите в раздел
                                <a href="/route">«Как добраться до Москва-Сити»</a>, чтобы подобрать маршрут на метро, МЦК, автомобиле или такси.
                                Там подробно описаны варианты подъезда к основным башням и точки входа на территорию делового центра.
                            </p>

                            <h3 style="font-size:18px; margin-bottom:5px;">
                                Можно ли подобрать офис или апартаменты в конкретной башне?
                            </h3>
                            <p style="margin-bottom:15px; text-align:justify;">
                                Да, на нашем сайте представлены актуальные предложения по аренде и продаже офисов, апартаментов, торговых помещений и парковочных мест в основных башнях Москва-Сити.
                                Укажите менеджеру, какую башню вы выбрали на карте, и мы подберём варианты с учётом ваших требований по площади, бюджету и виду из окон.
                            </p>

                            <h3 style="font-size:18px; margin-bottom:5px;">
                                Если сложно сориентироваться по карте, можно ли получить консультацию?
                            </h3>
                            <p style="margin-bottom:0; text-align:justify;">
                                Конечно. Если вам непросто разобраться в схемах и картах Москва-Сити, оставьте заявку в форме ниже или позвоните нам.
                                Мы объясним, где находится интересующая вас башня, как удобнее подъехать и какие объекты сейчас доступны в этом здании.
                            </p>
                        </div>
                    </div>



        <?php include 'components/contacts.php'; ?>

        <?php include 'components/footer.php'; ?>

        <?php include 'components/jivosite.php'; ?>

    </body>

</html>
