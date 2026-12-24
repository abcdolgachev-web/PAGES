<!DOCTYPE html>
<html lang="ru">

<?php
    $title = "Аренда сервисных офисов в Москва-Сити: готовые офисы под ключ от 20 до 200+ рабочих мест";
    $description = "Прямая аренда сервисных и готовых офисов в ММДЦ Москва-Сити 100 м² полезной площади. Башни Федерация, ОКО, IQ-Квартал, Империя, Neva. Юр. адрес, ОРЕХ включен, отделка и мебель. Без комиссии. Тел: +7 (495) 748-40-88";
    $keywords = "сервисный офис москва сити, аренда готового офиса с мебелью, офис под ключ ммдц, снять кабинет в башне федерация, аренда офисного блока москва сити";
?>

<?php
$head_content='
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "RealEstateAgent",
      "@id": "https://moscow-city-towers.ru/#organization",
      "name": "Moscow City Towers",
      "alternateName": "Департамент коммерческой недвижимости Москва-Сити",
      "url": "https://moscow-city-towers.ru/service-office",
      "telephone": "+7 (495) 748-40-88",
      "email": "rent@moscow-city-towers.ru",
      "priceRange": "₽₽₽",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Пресненская набережная",
        "addressLocality": "Москва",
        "addressRegion": "Москва",
        "postalCode": "123317",
        "addressCountry": "RU"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "55.7497",
        "longitude": "37.5343"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
        "opens": "09:00",
        "closes": "21:00"
      },
      "areaServed": {
        "@type": "Place",
        "name": "ММДЦ Москва-Сити"
      },
      "knowsAbout": ["сервисные офисы", "готовые офисы с мебелью", "аренда офиса под ключ", "юридический адрес москва сити", "кабинетно-коридорная система"]
    },
    {
      "@type": "Office",
      "@id": "https://moscow-city-towers.ru/service-office/#serviced-office",
      "name": "Сервисные и готовые офисы в Москва-Сити",
      "description": "Аренда изолированных сервисных и готовых офисных помещений от 20 рабочих мест до корпоративных блоков и целых этажей в башнях Федерация, ОКО, IQ-Квартал, Империя и Neva Towers. Прямой договор от собственника, юридический адрес, ОРЕХ включен, полная конфиденциальность.",
      "url": "https://moscow-city-towers.ru/service-office",
      "image": "https://moscow-city-towers.ru/images/ofisy/serviced-office/serviced-office (03).jpg",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Москва",
        "streetAddress": "Пресненская набережная, ММДЦ Москва-Сити",
        "addressCountry": "RU"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
        "opens": "00:00",
        "closes": "23:59"
      },
      "amenityFeature": [
        {
          "@type": "LocationFeatureSpecification",
          "name": "Интернет и связь",
          "value": "Выделенная линия, Wi-Fi и LAN до 1 Гбит/с"
        },
        {
          "@type": "LocationFeatureSpecification",
          "name": "Юридический адрес",
          "value": "Гарантийное письмо для регистрации ООО/ИП в ФНС"
        },
        {
          "@type": "LocationFeatureSpecification",
          "name": "Конфиденциальность",
          "value": "Изолированный контур, пропускная система 24/7, NDA"
        },
        {
          "@type": "LocationFeatureSpecification",
          "name": "Инфраструктура",
          "value": "Переговорные комнаты, рецепция, ежедневный клининг включен"
        }
      ],
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Тарифы на сервисные офисы",
        "itemListElement": [
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Малый сервисный офис (15–25 м², 2–4 рабочих места)"
            },
            "price": "190000",
            "priceCurrency": "RUB",
            "priceSpecification": {
              "@type": "UnitPriceSpecification",
              "price": "190000",
              "priceCurrency": "RUB",
              "unitText": "месяц"
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Корпоративный блок (100–500 м², 10–50 рабочих мест)"
            },
            "price": "380000",
            "priceCurrency": "RUB",
            "priceSpecification": {
              "@type": "UnitPriceSpecification",
              "price": "380000",
              "priceCurrency": "RUB",
              "unitText": "месяц"
            }
          }
        ]
      }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://moscow-city-towers.ru/service-office/#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Главная",
          "item": "https://moscow-city-towers.ru/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Сервисные офисы",
          "item": "https://moscow-city-towers.ru/service-office"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://moscow-city-towers.ru/service-office/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Нужен ли отдельный договор на интернет, уборку и коммунальные услуги?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Нет. Все операционные расходы (ОРЕХ) включены в единую ставку аренды. Вы платите фиксированную сумму, которая покрывает интернет, ежедневный клининг, эксплуатацию инженерных систем и пользование общими зонами."
          }
        },
        {
          "@type": "Question",
          "name": "Предоставляется ли юридический адрес при аренде готового офиса?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Да. При заключении договора на срок от 6 месяцев мы предоставляем гарантийное письмо и копию договора для регистрации ООО или ИП в ФНС. Услуга включена в тариф."
          }
        },
        {
          "@type": "Question",
          "name": "Какой минимальный срок договора аренды сервисного офиса?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Стандартный срок договора составляет 11 или 12 месяцев. Для отдельных лотов возможна краткосрочная аренда от 3 месяцев с фиксацией ставки. Условия обсуждаются индивидуально."
          }
        },
        {
          "@type": "Question",
          "name": "Можно ли брендировать входную группу или дверь офиса?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Да. Для резидентов, арендующих закрытые кабинеты или корпоративные блоки, допускается нанесение логотипа компании на дверь и навигацию этажа по согласованию с управляющей компанией башни."
          }
        }
      ]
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

<div class="container">
    <ul class="crumbs-menu">
        <li><a href="/" title="Недвижимость Москва-Сити">Главная</a></li>
        <li><a href="/service-office" class="crumbs-menu_active" title="Сервисные и готовые офисы в Москва-Сити">Сервисные офисы</a></li>
    </ul>
</div>

<section id="about">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s">
                    Аренда сервисных офисов в Москва-Сити <br> от 2 до 50 рабочих мест "под ключ"
                </h1>

                <div class="row" style="margin-bottom: 30px;">
                    <div class="col-md-12 wow fadeIn" data-wow-delay="0.4s">
                        <p class="opistext opistextmarb">
                            Прямая аренда готовых и сервисных офисов "под ключ" в ММДЦ «Москва-Сити». Работаем с собственниками и управляющими компаниями башен Федерация, ОКО, IQ-Квартал, Империя и Neva Towers. <b>Комиссия для арендатора — 0 ₽</b>. Заезд и начало работы возможны в день подписания договора.
                        </p>
                        <p class="opistext opistextmarb">
                            В наличии форматы: изолированные кабинеты от 15 м², офисные блоки кабинетно-коридорного типа на 20 человек и выделенные корпоративные блоки на 50, 100, 200 и более сотрудников. Помещения полностью укомплектованы эргономичной мебелью класса А, оргтехникой и выделенным каналом связи до 1 Гбит/с.
                        </p>
                        <p class="opistext">
                            Резиденты получают статусный адрес для регистрации бизнеса, многоуровневую пропускную систему 24/7 и доступ к премиальной инфраструктуре: конференц-залы, лаунж-зоны и резидентский паркинг со скидкой до 15%.
                        </p>
                    </div>
                </div>

                <!-- B2B ТАБЛИЦА ЦЕН -->
                <div class="col-md-12" style="margin-bottom: 40px;">
                    <h2>Актуальные форматы и ставки аренды сервисных офисов</h2>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" style="background: #fff;">
                            <thead style="background: #f4f4f4;">
                                <tr>
                                    <th>Формат</th>
                                    <th>Площадь / Вместимость</th>
                                    <th>Стоимость (от)</th>
                                    <th>Что включено</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><b>Малый сервисный офис</b> (кабинет)</td>
                                    <td>15–25 м² (2–4 чел.)</td>
                                    <td><b>от 190 000 ₽/мес</b></td>
                                    <td>Мебель, ОРЕХ, юр. адрес, 4 ч переговорной</td>
                                    <td><span class="label label-success">Есть в наличии</span></td>
                                </tr>
                                <tr>
                                    <td><b>Средний офис</b> (open space + кабинеты)</td>
                                    <td>40–80 м² (5–10 чел.)</td>
                                    <td><b>от 220 000 ₽/мес</b></td>
                                    <td>Брендирование двери, выделенная линия, клининг</td>
                                    <td><span class="label label-warning">Осталось 3 лота</span></td>
                                </tr>
                                <tr>
                                    <td><b>Корпоративный блок</b></td>
                                    <td>100–500 м² (10–50 чел.)</td>
                                    <td><b>от 380 000 ₽/мес</b></td>
                                    <td>Отдельный вход, серверная, рецепция, паркинг</td>
                                    <td><span class="label label-success">Есть в наличии</span></td>
                                </tr>
                                <tr>
                                    <td><b>Офис без отделки</b> (Shell & Core)</td>
                                    <td>от 100 м²</td>
                                    <td><b>от 95 000 ₽/м²/год</b></td>
                                    <td>Только периметр. Помощь в дизайне и ремонте</td>
                                    <td><span class="label label-info">Подбор за 24 ч</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="opistext" style="font-size: 13px; color: #666; margin-top: 10px;">
                        * Указаны минимальные ставки. ОРЕХ (эксплуатационные расходы) включены в стоимость. Работаем с НДС и УСН. Узнать подробнее: +7 (495) 748-40-88.
                    </p>
                </div>

                <!-- ГАЛЕРЕЯ -->
                <div class="col-md-12" id="carousel_coworking">
                    <h2>Интерьеры сервисных офисов в башнях Москва-Сити</h2>
                </div>
                <div class="col-md-6">
                    <div class="ofistext">
                        <ul class="ultext">
                          <li><p><i class="fa fa-map-marker"></i>ЛОКАЦИЯ: <span>ММДЦ Москва-Сити (Пресненская наб.)</span></p></li>
                          <li><p><i class="fa fa-th-large"></i>ФОРМАТ: <span>Изолированный сервисный блок</span></p></li>
                          <li><p><i class="fa fa-users"></i>ВМЕСТИМОСТЬ: <span>От 20 до 200+ рабочих мест</span></p></li>
                          <li><p><i class="fa fa-clock-o"></i>ДОСТУП: <span>Круглосуточно (24/7) по Face ID / карте</span></p></li>
                          <li><p><i class="fa fa-briefcase"></i>ДОГОВОР: <span>Прямой, от собственника / УК (6–12 мес.)</span></p></li>
                          <li><p><i class="fa fa-rub"></i>НАЛОГООБЛОЖЕНИЕ: <span>НДС / УСН (на выбор)</span></p></li>
                          <li><p><i class="fa fa-file-text-o"></i>ЮР. АДРЕС: <span>Предоставляется</span></p></li>
                          <li><p><i class="fa fa-car"></i>ПАРКИНГ: <span>Любое количество, платно</span></p></li>
                          <li><p><i class="fa fa-phone"></i>ТЕЛЕФОН: <span>+7 (495) 748-40-88</span></p></li>
                          <li><p><i class="fa fa-envelope"></i>ПОЧТА: <span><a href="mailto:rent@moscow-city-towers.ru">rent@moscow-city-towers.ru</a></span></p></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-6 active wow fadeIn animated" data-wow-offset="50" data-wow-delay="0.9s">
                    <div id="first-slider" class="">
                        <div id="carousel-example-generic" class="carousel slide carousel-fade">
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
                                <li data-target="#carousel-example-generic" data-slide-to="9"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="10"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="11"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="12"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="13"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="14"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="15"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="16"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="17"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="18"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="19"></li>
                                <li data-target="#carousel-example-generic" data-slide-to="20"></li>
                            </ol>

                            <div class="carousel-inner" role="listbox">
                                <a href="../../images/ofisy/serviced-office/serviced-office (01).jpg" class="item itemop slide1 active" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (01).jpg" alt="Ресепшн и зона ожидания в сервисном офисе башни Федерация Москва-Сити" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (02).jpg" class="item itemop slide2" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (02).jpg" alt="Готовый сервисный офис с мебелью и панорамными окнами в башне ОКО" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (03).jpg" class="item itemop slide3" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (03).jpg" alt="Изолированный сервисный кабинет на 4 человека с кабинетно-коридорной системой в Москва-Сити" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (04).jpg" class="item itemop slide4" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (04).jpg" alt="Open space зона готового офиса для команды из 10 человек, башня Империя" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (05).jpg" class="item itemop slide5" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (05).jpg" alt="Переговорная комната с видеоконференцсвязью в сервисном офисе Москва-Сити" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (06).jpg" class="item itemop slide6" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (06).jpg" alt="Премиальная отделка и меблировка сервисного офиса класса А в IQ-Квартал" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (07).jpg" class="item itemop slide7" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (07).jpg" alt="Корпоративный блок в офисной башне Москва-Сити для 15 сотрудников" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (08).jpg" class="item itemop slide8" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (08).jpg" alt="Аренда готового офиса с отделкой в башне Империя" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (09).jpg" class="item itemop slide9" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (09).jpg" alt="Видовой офис в Москва-Сити с панорамным остеклением" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (10).jpg" class="item itemop slide10" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (10).jpg" alt="Рабочие места в готовом офисе для команды 10 сотрудников Москва-Сити" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (11).jpg" class="item itemop slide11" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (11).jpg" alt="Сервисный офис в Москва-Сити для команды из 20 человек под ключ" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (12).jpg" class="item itemop slide12" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (12).jpg" alt="Аренда офиса в башне Федерация с возможностью выбора планировки" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (13).jpg" class="item itemop slide13" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (13).jpg" alt="Готовый офис в Москва-Сити для юридической или консалтинговой компании" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (14).jpg" class="item itemop slide14" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (14).jpg" alt="Рабочее пространство в сервисном офисе Москва-Сити для IT-команды" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (15).jpg" class="item itemop slide15" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (15).jpg" alt="Кабинет руководителя в готовом офисе Москва-Сити" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (16).jpg" class="item itemop slide16" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (16).jpg" alt="Зона кухни и отдыха для сотрудников в сервисном офисе Москва-Сити" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (17).jpg" class="item itemop slide17" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (17).jpg" alt="Офисное помещение на высоком этаже с видом на Москву-реку" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (18).jpg" class="item itemop slide18" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (18).jpg" alt="Небольшой офис в коворкинге Москва-Сити на высоком этаже" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (19).jpg" class="item itemop slide19" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (19).jpg" alt="Аренда корпоративного блока в Москва-Сити для команды до 50 человек" class="img-responsive">
                                </a>
                                <a href="../../images/ofisy/serviced-office/serviced-office (20).jpg" class="item itemop slide20" data-fancybox="gallery">
                                    <img src="../../images/ofisy/serviced-office/serviced-office (20).jpg" alt="Готовые офисы и сервисные пространства в Москва-Сити для действующего бизнеса" class="img-responsive">
                                </a>

                                <a href="../../images/Недвижимость-Москва-Сити.gif" class="item itemop slide21" data-fancybox="gallery">
                                    <img src="../../images/Недвижимость-Москва-Сити.gif" alt="Анимированный баннер: Аренда сервисных офисов в Москва-Сити от Moscow City Towers" class="img-responsive">
                                </a>
                            </div>
                            <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
                                <i class="fa fa-angle-left"></i><span class="sr-only">Previous</span>
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
                                <i class="fa fa-angle-right"></i><span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s" style="margin-top: 30px;">
                    <p class="opistext opistextmarb">
                        <b>Получить подборку из 3 вариантов под ваш бюджет:</b><br><br>
                        Свяжитесь с департаментом коммерческой недвижимости по телефону <b>+7 (495) 748-40-88</b>. Эксперт предоставит актуальную выгрузку свободных сервисных и готовых офисов по состоянию на <?php $m_list = array(1 => "январь","февраль","март","апрель","май","июнь","июль","август","сентябрь","октябрь","ноябрь","декабрь"); echo $m_list[date("n")] . " " . date("Y"); ?> года, организует показ в удобное время и согласует условия прямого договора.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="service">
    <div class="container">
        <div class="row what_open_retail">
            <div class="col-md-12">
                <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s">
                    Детализация форматов офисных помещений
                </h2>
            </div>

            <div class="col-md-4 wow fadeIn" data-wow-offset="50" data-wow-delay="0.6s">
                <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 15px;">Готовый офис с отделкой</h3>
                <p class="opistext">
                    Изолированное помещение с выполненным ремонтом (напольные покрытия, потолки, освещение). Оптимально для компаний, имеющих свою мебель и IT-инфраструктуру. Позволяет сократить срок заезда до 1–2 недель.
                </p>
            </div>

            <div class="col-md-4 wow fadeIn" data-wow-offset="50" data-wow-delay="0.8s">
                <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 15px;">Сервисный офис (под ключ)</h3>
                <p class="opistext">
                    Полностью укомплектованное пространство: мебель, оргтехника, телефония и интернет. Включает обслуживание рецепции, ежедневный клининг и доступ к переговорным комнатам. Идеально для быстрого старта или проектных команд.
                </p>
            </div>

            <div class="col-md-4 wow fadeIn" data-wow-offset="50" data-wow-delay="0.9s">
                <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 15px;">Корпоративный блок</h3>
                <p class="opistext">
                    Выделенная зона или этаж от 100 м² с возможностью кастомизации. Включает: брендирование входной группы, выделенную серверную, приоритетный клининг и строгую конфиденциальность (NDA) для крупных корпораций.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="trust-factors" style="padding: 60px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s" style="margin-bottom: 40px;">
                    Гарантии и условия для бизнеса
                </h2>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12 wow fadeInLeft" data-wow-offset="50" data-wow-delay="0.6s">
                <div class="media">
                    <div class="media-heading-wrapper">
                        <div class="media-object text-center"><i class="fa fa-file-text" style="font-size: 24px; color: #c9a365;"></i></div><br><br>
                        <h3 class="media-heading" style="font-size: 16px; font-weight: bold;">Юридический адрес</h3>
                    </div>
                    <div class="media-body">
                        <p style="font-size: 14px;">Предоставляется гарантийное письмо и договор аренды для регистрации ООО/ИП в ФНС без рисков.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="0.8s">
                <div class="media">
                    <div class="media-heading-wrapper">
                        <div class="media-object text-center"><i class="fa fa-shield" style="font-size: 24px; color: #c9a365;"></i></div><br><br>
                        <h3 class="media-heading" style="font-size: 16px; font-weight: bold;">Безопасность и NDA</h3>
                    </div>
                    <div class="media-body">
                        <p style="font-size: 14px;">Изолированный контур доступа (Face ID / карты), видеонаблюдение, охрана. Гарантия конфиденциальности.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12 wow fadeInUp" data-wow-offset="50" data-wow-delay="1.0s">
                <div class="media">
                    <div class="media-heading-wrapper">
                        <div class="media-object text-center"><i class="fa fa-calculator" style="font-size: 24px; color: #c9a365;"></i></div><br><br>
                        <h3 class="media-heading" style="font-size: 16px; font-weight: bold;">Прозрачные платежи</h3>
                    </div>
                    <div class="media-body">
                        <p style="font-size: 14px;">Работаем с НДС и УСН. В тариф включены ОРЕХ, интернет, клининг и коммунальные услуги. Скрытых комиссий нет.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12 wow fadeInRight" data-wow-offset="50" data-wow-delay="1.2s">
                <div class="media">
                    <div class="media-heading-wrapper">
                        <div class="media-object text-center"><i class="fa fa-car" style="font-size: 24px; color: #c9a365;"></i></div><br><br>
                        <h3 class="media-heading" style="font-size: 16px; font-weight: bold;">Паркинг</h3>
                    </div>
                    <div class="media-body">
                        <p style="font-size: 14px;">Резидентам предоставляется аренда закрепленного машиноместа в подземном паркинге башни от 25 000 ₽/мес.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<div style="background: #f4f4f4; padding: 30px; border-radius: 8px; text-align: center; margin: 40px 0;">
    <h3 style="margin-top: 0;">Нужен сервисный офис под конкретный бюджет?</h3>
    <p style="margin-bottom: 20px;">Оставьте заявку. Эксперт подберет 3 актуальных варианта сервисных и готовых офисов в нужной башне Москва-Сити и пришлет планировки и коммерческое предложение в течение 15 минут.</p>
    <a href="tel:+74957484088" class="btn btn-primary" style="background: #c9a365; color: #fff; padding: 15px 30px; text-decoration: none; font-weight: bold; border-radius: 4px; display: inline-block;">Получить подборку офисов</a>
    <p style="font-size: 13px; color: #666; margin-top: 15px;">или звоните напрямую: <b>+7 (495) 748-40-88</b></p>
</div>



<section id="faq-section" style="padding: 60px 0; background-color: #fff;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s" style="margin-bottom: 40px;">
                    Вопросы и ответы (FAQ)
                </h2>
            </div>

            <div class="col-md-10 col-md-offset-1">
                <div class="faq-item wow fadeIn" data-wow-delay="0.5s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Нужен ли отдельный договор на интернет, уборку и коммунальные услуги?</b>
                    </h4>
                    <p class="opistext">
                        Нет. Все операционные расходы (ОРЕХ) включены в единую ставку аренды. Вы платите фиксированную сумму, которая покрывает интернет, ежедневный клининг, эксплуатацию инженерных систем и пользование общими зонами.
                    </p>
                </div>

                <div class="faq-item wow fadeIn" data-wow-delay="0.6s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Предоставляется ли юридический адрес при аренде готового офиса?</b>
                    </h4>
                    <p class="opistext">
                        Да. При заключении договора на срок от 6 месяцев мы предоставляем гарантийное письмо и копию договора для регистрации ООО или ИП в ФНС. Услуга включена в тариф.
                    </p>
                </div>

                <div class="faq-item wow FadeIn" data-wow-delay="0.7s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Какой минимальный срок договора аренды сервисного офиса?</b>
                    </h4>
                    <p class="opistext">
                        Стандартный срок договора составляет 11 или 12 месяцев. Для отдельных лотов возможна краткосрочная аренда от 3 месяцев с фиксацией ставки. Условия обсуждаются индивидуально.
                    </p>
                </div>

                <div class="faq-item wow fadeIn" data-wow-delay="0.8s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Можно ли брендировать входную группу или дверь офиса?</b>
                    </h4>
                    <p class="opistext">
                        Да. Для резидентов, арендующих закрытые кабинеты или корпоративные блоки, допускается нанесение логотипа компании на дверь и навигацию этажа по согласованию с управляющей компанией башни.
                    </p>
                </div>

                <div class="text-center wow fadeIn" data-wow-delay="0.9s" style="margin-top: 40px;">
                    <p class="opistext">
                        Не нашли ответ на свой вопрос? <br>
                        Свяжитесь с экспертом по коммерческой недвижимости напрямую: <b>+7 (495) 748-40-88</b>
                    </p>
                    <a href="tel:+74957484088" class="btn btn-primary" style="margin-top: 15px; padding: 12px 30px; font-weight: bold;">Заказать звонок и получить КП</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include "components/contacts.php"; ?>
<?php include "components/footer.php"; ?>
<?php include "components/jivosite.php"; ?>

</body>
</html>