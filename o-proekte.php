<!DOCTYPE html>
<html lang="ru">
<?php
// в переменную $head_content вставляем уникальный контент для head страницы
$head_content = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "AboutPage",
  "@id": "https://moscow-city-towers.ru/o-proekte#aboutpage",
  "url": "https://moscow-city-towers.ru/o-proekte",
  "name": "О проекте Moscow-City-Towers — подбор недвижимости в Москва-Сити",
  "description": "Проект Moscow-City-Towers помогает компаниям и частным клиентам купить или арендовать офис, жильё и машиноместо в деловом районе Москва-Сити.",
  "isPartOf": {
    "@type": "WebSite",
    "@id": "https://moscow-city-towers.ru/#website"
  },
  "about": {
    "@type": "Organization",
    "@id": "https://moscow-city-towers.ru/#organization",
    "name": "Moscow-City-Towers.ru",
    "url": "https://moscow-city-towers.ru",
    "telephone": "+7-495-748-40-88",
    "email": "info@moscow-city-towers.ru"
  }
}
</script>
';
?>
<?php
    $title = "О проекте Moscow-City-Towers — подбор недвижимости в Москва-Сити";
    $description = "Проект Moscow-City-Towers помогает компаниям и частным клиентам купить или арендовать офис, апартаменты, квартиру и машиноместо в Москва-Сити. Подбор по башне и бюджету: +7 (495) 748-40-88.";
    $keywords = "о проекте Moscow-City-Towers, недвижимость Москва-Сити подбор, купить офис Москва-Сити, продажа апартаментов Москва-Сити, аренда офиса Москва-Сити, машиноместа Москва-Сити";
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
            <li><a href="/" title="Сайт ММДЦ Москва-Сити">Москва-Сити</a></li>
            <li><a href="/o-proekte" class="crumbs-menu_active">О проекте Moscow-City-Towers</a></li>
        </ul>
    </div>
    <!--Crumbs end-->

    <!-- start service -->
    <section id="service" class="serv-description">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>О проекте Moscow-City-Towers</span></h1>
                </div>
                <div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
                    <p class="opistext opistextmarb">Проект Moscow-City-Towers помогает компаниям, инвесторам и частным клиентам подбирать недвижимость в деловом районе «Москва-Сити»: покупать и арендовать офисы, апартаменты, квартиры, торговые помещения и машиноместа. Мы сопровождаем задачу клиента от первичного разбора требований и проверки актуальности лотов до организации просмотров в башнях и согласования условий сделки.</p>
                    <p>В «Москва-Сити» десятки уровней паркинга, разные управляющие компании и собственные правила доступа в каждом комплексе. Наша задача — сэкономить ваше время: сопоставить предложения в разных башнях, заранее уточнить коммерческие условия и показать варианты, которые действительно соответствуют вашему бюджету и сценарию использования. Для консультации позвоните по телефону +7 (495) 748-40-88.</p>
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
                    <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">Как мы помогаем выбрать объект в <span>Москва-Сити</span></h2>
                </div>

                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-building"></i>
                            </div>
                            <h3 class="media-heading">Специализация на Сити</h3>
                        </div>
                        <div class="media-body">
                            <p>Работаем профильно с объектами делового квартала «Москва-Сити». Помогаем объективно сравнить башни по расположению, транспортной логистике, классу инженерии, формату помещений и условиям для резидентов.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="0.9s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-suitcase"></i>
                            </div>
                            <h3 class="media-heading">Покупка объектов</h3>
                        </div>
                        <div class="media-body">
                            <p>Подбираем недвижимость для приобретения: <a href="/sale">офисы под бизнес или инвестиции</a>, <a href="/house/house-sale">апартаменты и квартиры</a>, а также <a href="/parking-sale">машиноместа</a>. Уточняем цену, статус документов и сопутствующие расходы.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-bed"></i>
                            </div>
                            <h3 class="media-heading">Долгосрочная аренда</h3>
                        </div>
                        <div class="media-body">
                            <p>Сопровождаем аренду <a href="/arenda">офисных блоков</a>, <a href="/house/house-rent-long">жилья на срок от 11 месяцев</a> и <a href="/parking">машиномест на длительный срок</a>. Подбираем варианты под график заезда и бюджет клиента.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-television"></i>
                            </div>
                            <h3 class="media-heading">Обработка запроса</h3>
                        </div>
                        <div class="media-body">
                            <p>Звонки по номеру +7 (495) 748-40-88 и заявки с сайта распределяются профильному брокеру по вашему направлению. Если вы выбрали конкретный лот в каталоге, укажите его параметры или страницу при обращении.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="0.9s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-user-circle"></i>
                            </div>
                            <h3 class="media-heading">Проверка наличия</h3>
                        </div>
                        <div class="media-body">
                            <p>Экспозиция в «Москва-Сити» меняется динамично, особенно в сегменте паркинга и востребованных офисных площадей. Перед организацией выезда мы проверяем доступность объекта и актуальность коммерческих условий.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-subway"></i>
                            </div>
                            <h3 class="media-heading">Организация показов</h3>
                        </div>
                        <div class="media-body">
                            <p>В башнях действует пропускной режим. Мы заранее согласуем время визита, заказываем пропуска и формируем удобный маршрут, чтобы за одну встречу вы могли посмотреть сразу несколько подходящих объектов.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-cubes"></i>
                            </div>
                            <h3 class="media-heading">Подбор офисов</h3>
                        </div>
                        <div class="media-body">
                            <p>При выборе офиса учитываем площадь, ставку или цену за метр, готовность отделки, планировку (кабинетная или open space), этаж, а также включение эксплуатационных расходов и НДС в стоимость предложения.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="0.9s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-university"></i>
                            </div>
                            <h3 class="media-heading">Подбор жилья</h3>
                        </div>
                        <div class="media-body">
                            <p>Для покупателей и долгосрочных арендаторов жилья сопоставляем башни по видовым характеристикам, этажности, комплектации интерьера, правовому статусу помещения (апартаменты или квартира) и условиям договора.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="media-heading">Подбор машиномест</h3>
                        </div>
                        <div class="media-body">
                            <p>Помогаем арендовать на срок от 11 месяцев или купить машиноместо с привязкой к нужной башне. Учитываем тип паркинга (подземный или многоуровневый), удобство въезда, маршрут до лифтов и габариты автомобиля.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-university"></i>
                            </div>
                            <h3 class="media-heading">Решения для бизнеса</h3>
                        </div>
                        <div class="media-body">
                            <p>Подбираем офисные пространства под численность команды и представительские задачи компании. При необходимости помогаем одновременно решить вопрос с долгосрочной арендой или покупкой парковочных мест.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="media-heading">Задачи инвесторов</h3>
                        </div>
                        <div class="media-body">
                            <p>Для клиентов, рассматривающих покупку офиса, апартаментов или машиноместа с целью сохранения капитала и сдачи в аренду, помогаем сравнить объекты по бюджету входа, расходам на содержание и спросу арендаторов.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="media-heading">Для жизни в Сити</h3>
                        </div>
                        <div class="media-body">
                            <p>Помогаем выбрать апартаменты или квартиру для собственного проживания: учитываем тишину этажа, ориентацию окон, доступ к паркингу и внутренним галереям, а также готовность объекта к быстрому заезду.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-university"></i>
                            </div>
                            <h3 class="media-heading">Все ключевые башни</h3>
                        </div>
                        <div class="media-body">
                            <p>Работаем с объектами в комплексах «Федерация», «ОКО», «Империя», «Меркурий», «Город Столиц», «Евразия», «Башня на Набережной», «IQ-квартал», Neva Towers, «Северная башня» и других зданиях района.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="media-heading">Логистика и доступ</h3>
                        </div>
                        <div class="media-body">
                            <p>Объясняем нюансы расположения каждой башни: выезды на ТТК и Пресненскую набережную, переходы к метро и МЦК, связь с ТРЦ «Афимолл Сити» и особенности загрузки лифтовых групп в часы пик.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="media-heading">Согласование сделки</h3>
                        </div>
                        <div class="media-body">
                            <p>Сопровождаем переговоры по условиям договора, срокам аренды или оплаты, порядку передачи помещения и комплекту документов, чтобы стороны вышли на сделку с понятными и прозрачными договорённостями.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-university"></i>
                            </div>
                            <h3 class="media-heading">Собственникам лотов</h3>
                        </div>
                        <div class="media-body">
                            <p>Сотрудничаем с владельцами офисов, апартаментов и машиномест в «Москва-Сити». Если вы планируете продать объект или сдать его в долгосрочную аренду, позвоните нам для обсуждения условий работы.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="media-heading">Аналитика и обзоры</h3>
                        </div>
                        <div class="media-body">
                            <p>Поддерживаем на сайте справочные материалы по башням, ориентиры по ценам и ответы на частые вопросы, чтобы вы могли заранее познакомиться со спецификой делового района перед звонком брокеру.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="0.6s">
                    <div class="media">
                        <div class="media-heading-wrapper">
                            <div class="media-object pull-left">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="media-heading">Что назвать при звонке</h3>
                        </div>
                        <div class="media-body">
                            <p>Для быстрого подбора сообщите по телефону +7 (495) 748-40-88 направление (офис, жильё или паркинг), тип сделки (покупка или аренда), предпочтительную башню, требуемую площадь или срок и ориентир бюджета.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <a class="forpdf" href="Презентация.pdf" target="_blank" rel="noopener">Открыть презентацию о «Москва-Сити»</a>
    </section>
    <!-- end about -->

<?php include 'components/contacts.php'; ?>

<?php include 'components/footer.php'; ?>

<?php include 'components/jivosite.php'; ?>

    <!-- Start slider script -->
    <script type="text/javascript">
    var $cont = document.querySelector('.cont');
    var $elsArr = [].slice.call(document.querySelectorAll('.el'));
    var $closeBtnsArr = [].slice.call(document.querySelectorAll('.el__close-btn'));

    if ($cont) {
        setTimeout(function() {
            $cont.classList.remove('s--inactive');
        }, 200);

        $elsArr.forEach(function($el) {
            $el.addEventListener('click', function() {
                if (this.classList.contains('s--active')) return;
                $cont.classList.add('s--el-active');
                this.classList.add('s--active');
            });
        });

        $closeBtnsArr.forEach(function($btn) {
            $btn.addEventListener('click', function(e) {
                e.stopPropagation();
                $cont.classList.remove('s--el-active');
                var $activeEl = document.querySelector('.el.s--active');
                if ($activeEl) {
                    $activeEl.classList.remove('s--active');
                }
            });
        });
    }
    </script>
    <!-- End slider script -->

</body>
</html>