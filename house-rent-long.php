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
      "@type": "Organization",
      "@id": "https://moscow-city-towers.ru/#organization",
      "name": "Портал Moscow City Towers — Аренда и продажа недвижимости",
      "url": "https://moscow-city-towers.ru/house/house-rent-long",
      "telephone": "+7 (495) 748-40-88",
      "logo": "https://moscow-city-towers.ru/images/logo.png",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Москва",
        "streetAddress": "Пресненская набережная, д. 12",
        "addressRegion": "Москва",
        "postalCode": "123317",
        "addressCountry": "RU"
      }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://moscow-city-towers.ru/house/house-rent-long/#breadcrumb",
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
          "name": "Жилые апартаменты",
          "item": "https://moscow-city-towers.ru/house"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Аренда на длительный срок",
          "item": "https://moscow-city-towers.ru/house/house-rent-long"
        }
      ]
    },
    {
      "@type": "RealEstateListing",
      "name": "Аренда элитных квартир и апартаментов в Москва-Сити на длительный срок",
      "description": "Более 100 актуальных предложений по аренде жилья в башнях ОКО, Федерация, Меркурий и Город Столиц. Площади от 40 до 700 м². Прямая аренда от собственников без комиссии.",
      "url": "https://moscow-city-towers.ru/house/house-rent-long",
      "numberOfItems": 100,
      "offers": {
        "@type": "AggregateOffer",
        "lowPrice": "180000",
        "highPrice": "3080000",
        "priceCurrency": "RUB",
        "offerCount": "100",
        "availability": "https://schema.org/InStock"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Можно ли снять квартиру в Москва-Сити без комиссии?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Да, на портале Moscow City Towers большинство предложений по аренде квартир и апартаментов представлены напрямую от собственников, что позволяет заключить договор без оплаты комиссии риелтору."
          }
        },
        {
          "@type": "Question",
          "name": "Какова минимальная цена аренды жилья в Сити на месяц?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Стоимость аренды компактных апартаментов (до 50 м²) начинается от 180 000 рублей в месяц. Видовые лоты в башнях ОКО и Федерация стоят от 250 000 до 600 000 рублей в месяц."
          }
        },
        {
          "@type": "Question",
          "name": "Включена ли стоимость парковки в арендную плату?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Как правило, машиноместо в подземном паркинге арендуется отдельно. Стоимость аренды парковочного места в башнях Москва-Сити варьируется от 25 000 до 50 000 рублей в месяц."
          }
        },
        {
          "@type": "Question",
          "name": "Возможно ли проживание в апартаментах с домашними животными?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Условия проживания с животными зависят от конкретного собственника. В Сити много dog-friendly лотов, однако при заезде может потребоваться повышенный страховой депозит."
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
$title = "Снять квартиру в Москва-Сити: аренда апартаментов на длительный срок от собственника";
    $description = "🏙️ Хотите снять квартиру в Москва-Сити? В каталоге более 100 элитных апартаментов для длительного проживания. Цены от 180 000 ₽/мес. Без комиссии. Видовые варианты в башнях ОКО, Федерация и др. Звоните: ✆ +7 (495) 748-40-88!";
    $keywords = "аренда апартаментов москва сити на длительный срок, снять апартаменты в сити долгосрочно, жилье в москва сити аренда, апартаменты от собственника сити";
?>


<?php include '../components/head.php'; ?>

    <body id="top">
    
    <?php include '../components/yandexMetrika.php'; ?>
    <?php include '../components/preloader.php'; ?>
    <?php include '../components/header.php'; ?>
    <?php include '../components/navigation.php'; ?>

        <div class="container">
            <ul class="crumbs-menu">
                <li><a href="/">МОСКВА-СИТИ</a></li>
                <li><a href="/house">Квартиры и апартаменты</a></li>
<li><a href="/house/house-rent-long" class="crumbs-menu_active" title="Долгосрочная аренда квартир и апартаментов в Москва-Сити">Аренда квартир и апартаментов на длительный срок</a></li>
            </ul>
        </div>

        <section id="portfoliomix" class="port-arenda">
            <div class="container">
<?php
   $m_list = array(1 => 'январь', 'февраль', 'март', 'апрель', 'май', 'июнь', 'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь');
?>

    <h1 class="gltexth1" data-wow-offset="50" data-wow-delay="0.3s"><span>Аренда</span> квартир и апартаментов в Москва-Сити</h1>
                <h6 class="text-center" style="font-size: 16px; color: #666; margin-bottom: 30px;">
    Снять элитную квартиру / апартаменты в Москва-Сити на длительный срок: более 100 актуальных лотов от собственников в аренду от 200 000 ₽ в месяц без комиссии. База на <?php echo $m_list[date("n")].' '.date("Y"); ?> года.</h6>
                <div class="row">
              <?php 
              $filter_form='house_arenda';
              include '../components/filter_form.php'; ?>

                    <div id="portfolio-items" class="portfolio-items wow fadeInUpQuick">

 <div class="mixtit">
<?php include '../components/count-mix.php'; ?>
</div>

             <?php include '../components/RENT-APARTMENTS.php'; ?>  


<!-- Башня ОКО -->
<div class="col-md-12 mix_opis mix oko">
        <h2 class="gltexth1">Снять квартиру или апартаменты в башне Око</h2>
        <p class="opistext textjust">
        Если вы планируете снять квартиру или апартаменты в Москва-Сити на длительный срок, башня ОКО станет идеальным выбором для комфортного проживания в деловом центре столицы. Здесь доступны стильные видовые апартаменты с высоким уровнем сервиса, которые подойдут как для постоянного проживания, так и для длительных командировок. Аренда жилья в ОКО — это возможность пользоваться развитой инфраструктурой: фитнес-клубом Encore, ресторанами авторской кухни и премиальным консьерж-сервисом 24/7. Многие резиденты выбирают квартиры в башне ОКО за сочетание приватности, панорамных видов и близости ко всем ключевым объектам делового центра. Уточнить стоимость и доступные варианты можно по телефону +7 (495) 748-40-88.
        </p>
</div>

<!-- Башня Меркурий -->
<div class="col-md-12 mix_opis mix mer">
        <h2 class="gltexth1">Аренда квартир и апартаментов в Меркурий Тауэр</h2>
    <p class="opistext textjust">
    Элитные квартиры и апартаменты в аренду на длительный срок в «Меркурий Тауэр» — отличный выбор для тех, кто ищет престижную локацию в ЦАО Москвы с максимальным комфортом. Снять квартиру в Mercury Tower означает находиться в центре деловой жизни столицы, где сосредоточены ключевые бизнес-площадки, рестораны и вся современная инфраструктура комплекса. Долгосрочная аренда жилья в «Меркурий Тауэр» позволяет пользоваться всеми преимуществами Москва-Сити, включая площадку MERCURY SPACE и арт-пространство @ILONA-K ARTSPACE. Это одна из самых узнаваемых башен Сити, проживание в которой подчеркивает статус резидента. Уточните условия размещения по телефону +7 (495) 748-40-88.
    </p>
</div>

<!-- Башня Федерация -->
<div class="col-md-12 mix_opis mix fed">
        <h2 class="gltexth1">Элитные квартиры и апартаменты в Башне Федерация</h2>
    <p class="opistext textjust">
   Предлагаем элитные квартиры (апартаменты) в легендарной башне «Федерация» — самом высоком небоскребе делового центра Москвы. Если вы хотите снять квартиру в Москва-Сити с лучшими панорамными видами, башня «Федерация Восток» предложит видовые лоты на этажах с 20 по 80. Планировки включают просторную гостиную, совмещенную с кухней, мастер-спальни и гардеробные зоны. Все квартиры и апартаменты оснащены Smart TV, климат-контролем и премиальной бытовой техникой для максимального комфорта при длительном проживании. Уточнить актуальные условия аренды и наличие свободных лотов можно у наших менеджеров: +7 (495) 748-40-88.
    </p>
</div>

<!-- Башня Город Столиц -->
<div class="col-md-12 mix_opis mix gstm">
        <h2 class="gltexth1">Аренда квартир на длительный срок в Городе Столиц</h2>
    <p class="opistext textjust">
    МФК «Город Столиц» — лидер по запросам на аренду квартир в Сити. Благодаря классическим планировкам и близости к набережной, проживание здесь максимально приближено к формату привычного жилого комплекса премиум-класса. Снять квартиру или апартаменты в «Городе Столиц» — это возможность жить в современном небоскребе с великолепными панорамными видами на водную гладь и деловой центр. К услугам резидентов развитая инфраструктура: фитнес-центр, рестораны с видом на реку и прямой доступ к ТРЦ «Афимолл Сити». В аренду на длительный срок здесь предлагаются квартиры и апартаменты на этажах с 22 по 59. Уточнить актуальную информацию можно в службе размещения по телефону +7 (495) 748-40-88.
    </p>
</div>


                    </div>
                </div>
            </div>
        </section>

<!-- Описания по башням (SEO-оптимизированы под запрос "Квартиры") -->


<!-- БЛОК: УСЛОВИЯ АРЕНДЫ -->
<section class="rent-conditions-section" style="margin: 60px 0; padding: 40px 20px; background: #f8f9fa;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
        
        <h2 style="font-size: 32px; margin-bottom: 30px; text-align: center; color: #1a1a1a;">
            Условия аренды апартаментов в Москва-Сити на длительный срок
        </h2>
        
        <!-- Таблица условий -->
        <h3 style="font-size: 24px; margin: 40px 0 20px; color: #333;">Основные условия</h3>
        <table class="conditions-table" style="width: 100%; border-collapse: collapse; margin: 20px 0; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <tbody>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; width: 35%; font-weight: 600; color: #333; vertical-align: top;">
                        Минимальный срок аренды
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        11 месяцев (возможна долгосрочная аренда от 1 года)
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Депозит (залог)
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        1 месяц аренды (возвращается при выезде без повреждений)
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Предоплата
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        Первый месяц аренды + депозит при заселении
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Комиссия агентства
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        <strong style="color: #28a745; font-size: 18px;">0 ₽</strong> — прямая аренда от собственников
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Коммунальные платежи
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        Электричество и вода — по счётчикам, консьерж-сервис включён
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Интернет и ТВ
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        Оплачивает арендатор (~500–2 000 ₽/мес.)
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Паркинг
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        От 15 000 ₽/мес. (оплачивается отдельно при необходимости)
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Мебель и техника
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        Полная меблировка и бытовая техника во всех квартирах
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Документы от арендатора
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        Паспорт РФ или иностранный документ + миграционная карта
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #e0e0e0;">
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Временная регистрация
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        Возможна (обсуждается с собственником)
                    </td>
                </tr>
                <tr>
                    <td style="padding: 15px 20px; font-weight: 600; color: #333; vertical-align: top;">
                        Домашние животные
                    </td>
                    <td style="padding: 15px 20px; color: #555; vertical-align: top;">
                        Обсуждается индивидуально
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- FAQ по условиям -->
        <h3 style="font-size: 24px; margin: 50px 0 20px; color: #333;">Часто задаваемые вопросы об условиях аренды</h3>
        
        <div class="faq-item" style="margin-bottom: 25px; padding: 20px; background: #fff; border-left: 4px solid #0066cc; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
            <h4 style="font-size: 18px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                Можно ли арендовать квартиру на срок менее 11 месяцев?
            </h4>
            <p style="margin: 0; line-height: 1.6; color: #555;">
                Для краткосрочной аренды (от нескольких дней до 6 месяцев) рекомендуем посмотреть <a href="/house/house-rent-short" style="color: #0066cc; text-decoration: none;">апартаменты на короткий срок</a>. Долгосрочная аренда от 11 месяцев даёт более выгодную цену и стабильные условия.
            </p>
        </div>

        <div class="faq-item" style="margin-bottom: 25px; padding: 20px; background: #fff; border-left: 4px solid #0066cc; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
            <h4 style="font-size: 18px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                Возвращается ли депозит при выезде?
            </h4>
            <p style="margin: 0; line-height: 1.6; color: #555;">
                Да, депозит возвращается в полном объёме при соблюдении условий договора и отсутствии повреждений имущества. Возврат происходит в течение 5–10 дней после окончания договора и передачи квартиры.
            </p>
        </div>

        <div class="faq-item" style="margin-bottom: 25px; padding: 20px; background: #fff; border-left: 4px solid #0066cc; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
            <h4 style="font-size: 18px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                Нужна ли регистрация для аренды квартиры в Москва-Сити?
            </h4>
            <p style="margin: 0; line-height: 1.6; color: #555;">
                Регистрация не является обязательным условием для аренды, но может быть оформлена временная регистрация по адресу апартаментов. Это обсуждается индивидуально с собственником.
            </p>
        </div>

        <div class="faq-item" style="margin-bottom: 25px; padding: 20px; background: #fff; border-left: 4px solid #0066cc; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
            <h4 style="font-size: 18px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                Что входит в коммунальные платежи?
            </h4>
            <p style="margin: 0; line-height: 1.6; color: #555;">
                Консьерж-сервис 24/7, вывоз мусора и обслуживание общих зон входят в стоимость аренды. Электричество и вода оплачиваются отдельно по счётчикам. Интернет, ТВ и паркинг — по желанию арендатора.
            </p>
        </div>

        <p style="margin: 30px 0; padding: 20px; background: #ffffff; border-left: 4px solid #8bbbd6; line-height: 1.6; color: #333;">
            📞 <strong>Остались вопросы?</strong> Звоните <a href="tel:+74957484088" style="color: #0066cc; text-decoration: none; font-weight: 600;">+7 (495) 748-40-88</a> — наши специалисты подробно расскажут об условиях аренды конкретных квартир.
        </p>

    </div>
</section>

<!-- БЛОК: КАК АРЕНДОВАТЬ (ПРОЦЕСС) -->
<section class="rent-process-section" style="margin: 60px 0; padding: 40px 20px; background: #fff;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
        
        <h2 style="font-size: 32px; margin-bottom: 30px; text-align: center; color: #1a1a1a;">
            Как арендовать квартиру в Москва-Сити: пошаговая инструкция
        </h2>

        <div class="steps-container" style="margin: 40px 0;">
            
            <!-- Шаг 1 -->
            <div class="step-item" style="display: flex; gap: 20px; margin-bottom: 30px; padding: 25px; background: #f8f9fa; border-radius: 8px;">
                <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background: #0066cc; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                    1
                </div>
                <div class="step-content">
                    <h3 style="font-size: 20px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                        Подбор квартиры
                    </h3>
                    <p style="margin: 0; line-height: 1.6; color: #555;">
                        Позвоните нам по телефону <a href="tel:+74957484088" style="color: #0066cc; text-decoration: none; font-weight: 600;">+7 (495) 748-40-88</a> или оставьте заявку на сайте. Расскажите о ваших требованиях: количество комнат, бюджет, предпочтения по башне. Мы подберём подходящие варианты из актуальной базы.
                    </p>
                </div>
            </div>

            <!-- Шаг 2 -->
            <div class="step-item" style="display: flex; gap: 20px; margin-bottom: 30px; padding: 25px; background: #f8f9fa; border-radius: 8px;">
                <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background: #0066cc; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                    2
                </div>
                <div class="step-content">
                    <h3 style="font-size: 20px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                        Просмотр апартаментов
                    </h3>
                    <p style="margin: 0; line-height: 1.6; color: #555;">
                        Организуем показ квартир в удобное для вас время. Вы можете посмотреть несколько вариантов за один визит. Ответим на все вопросы об условиях, инфраструктуре и особенностях проживания.
                    </p>
                </div>
            </div>

            <!-- Шаг 3 -->
            <div class="step-item" style="display: flex; gap: 20px; margin-bottom: 30px; padding: 25px; background: #f8f9fa; border-radius: 8px;">
                <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background: #0066cc; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                    3
                </div>
                <div class="step-content">
                    <h3 style="font-size: 20px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                        Согласование условий
                    </h3>
                    <p style="margin: 0; line-height: 1.6; color: #555;">
                        После выбора квартиры обсуждаем детали с собственником: сроки, возможность регистрации, правила проживания. Уточняем финальную стоимость аренды и депозита.
                    </p>
                </div>
            </div>

            <!-- Шаг 4 -->
            <div class="step-item" style="display: flex; gap: 20px; margin-bottom: 30px; padding: 25px; background: #f8f9fa; border-radius: 8px;">
                <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background: #0066cc; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                    4
                </div>
                <div class="step-content">
                    <h3 style="font-size: 20px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                        Подписание договора
                    </h3>
                    <p style="margin: 0; line-height: 1.6; color: #555;">
                        Готовим официальный договор аренды. Проверяем документы (ваш паспорт, правоустанавливающие документы собственника). Подписываем договор в присутствии обеих сторон.
                    </p>
                </div>
            </div>

            <!-- Шаг 5 -->
            <div class="step-item" style="display: flex; gap: 20px; margin-bottom: 30px; padding: 25px; background: #f8f9fa; border-radius: 8px;">
                <div class="step-number" style="flex-shrink: 0; width: 50px; height: 50px; background: #0066cc; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                    5
                </div>
                <div class="step-content">
                    <h3 style="font-size: 20px; margin: 0 0 10px; color: #1a1a1a; font-weight: 600;">
                        Оплата и заселение
                    </h3>
                    <p style="margin: 0; line-height: 1.6; color: #555;">
                        Вносите первый месяц аренды + депозит удобным способом (наличные, перевод, банковская ячейка). Получаете ключи и акт приёма-передачи квартиры. Заселяйтесь в тот же день!
                    </p>
                </div>
            </div>

        </div>

        <p style="text-align: center; font-size: 18px; margin: 40px 0 0; padding: 25px; background: #e7f3ff; border-radius: 8px; color: #333; line-height: 1.6;">
            <strong>⏱ Весь процесс занимает 1–3 дня</strong> от первого звонка до заселения. Помогаем с оформлением и отвечаем на вопросы на каждом этапе.
        </p>

    </div>
</section>
<!-- КОНЕЦ БЛОКА УСЛОВИЯ АРЕНДЫ -->

<section>
    		<div class="container">

                <div class="row footer-form  wow fadeIn animated animated" data-wow-offset="50" data-wow-delay="0.3s">
                    <div class="col-md-12">
                        <h2><span>Подобрать квартиру в длительную аренду</span></h2> 
                        <p>Оставьте заявку — подберём за 15 минут</p> 
                    </div>
                    <div class="col-md-12">
                        <form id="footer-form-apart">
                            <input type="text" name="square" placeholder="Площадь *">
                            <input type="text" name="price" placeholder="Бюджет *">
                            <input type="text" name="tower" placeholder="Башня *">
							<input type="text" name="phone" placeholder="Номер телефона *">
							<textarea name="msg" placeholder="Комментарий / пожелания"></textarea>
             <label for="footer-form-apart-consent" class="for-footer-form-consent">
              <input type="checkbox"
			  id="footer-form-apart-consent"
                     class="owner-consent"
                     name="owner-consent" onchange="document.getElementById('footer-form-apart-btn').disabled = !this.checked">
              Я согласен на <a href="/policy" target="_blank" rel="noopener">обработку персональных данных</a>
            </label>
            <button type="submit" class="btn" id="footer-form-apart-btn" disabled>Оставить заявку</button>
							<p class="success-form">Ваша заявка отправлена, мы свяжемся с вами в ближайшее время!</p>
                        </form>
                    </div>
                </div>

    			
    		</div>
    	</section>

        <!-- Блок ПРЕИМУЩЕСТВ -->
<!-- start benefits section -->
<section id="about" class="arendfa">
    <div class="container">
        <div class="row">

            <!-- Локация -->
            <div class="col-md-6 col-sm-6 icn wow fadeInUp" data-wow-delay="0.2s">
                <i class="fa fa-map-marker"></i>
                <h4><strong>Локация и<br> доступ</strong></h4>
                <p>3 станции метро и МЦК в шаговой доступности. Уникальная система подземных переходов позволяет перемещаться между башнями, офисами и ТРЦ «Афимолл», не выходя на улицу, что особенно комфортно в зимний период.</p>
            </div>

            <!-- Паркинг -->
            <div class="col-md-6 col-sm-6 icn wow fadeInUp" data-wow-delay="0.4s">
                <i class="fa fa-car"></i>
                <h4><strong>Теплый паркинг<br> для резидентов</strong></h4>
                <p>Доступ к подземному паркингу напрямую на лифте с вашего жилого этажа. Возможность долгосрочной аренды закрепленного машиноместа. Круглосуточное видеонаблюдение и охрана вашего автомобиля.</p>
            </div>

            <!-- Сервис -->
            <div class="col-md-6 col-sm-6 icn wow fadeInUp" data-wow-delay="0.6s">
                <i class="fa fa-star"></i>
                <h4><strong>Консьерж-сервис<br> уровня 5*</strong></h4>
                <p>Решение любых бытовых вопросов 24/7: от клининга и доставки еды до заказа пропусков для гостей. Безопасность обеспечивается многоуровневой системой контроля доступа в жилые зоны небоскребов.</p>
            </div>

            <!-- Условия сделки -->
            <div class="col-md-6 col-sm-6 icn wow fadeInUp" data-wow-delay="0.8s">
                <i class="fa fa-handshake-o"></i>
                <h4><strong>Прямая аренда<br> без комиссии</strong></h4>
                <p>Все квартиры и апартаменты предлагаются в длительную аренду напрямую от собственников. Мы гарантируем полную юридическую чистоту договора, отсутствие скрытых платежей и оперативный показ выбранных лотов.</p>
            </div>

        </div>
    </div>
</section>
<!-- end benefits section -->


<!-- start FAQ section -->
<section id="faq-section" style="padding: 60px 0; background-color: #f9f9f9;">
    <div class="container">
        <div class="row">
            <!-- Заголовок блока -->
            <div class="col-md-12">
                <h2 class="wow fadeIn" data-wow-offset="50" data-wow-delay="0.3s" style="margin-bottom: 40px;">
                    Вопросы и ответы по <br>
                    <span>долгосрочной аренде квартир и апартаментов</span><br>
                    в Москва-Сити
                </h2>
            </div>

            <div class="col-md-10 col-md-offset-1">

                <!-- Вопрос 1 -->
                <div class="faq-item wow fadeIn" data-wow-delay="0.5s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Чем долгосрочная аренда апартаментов в Москва-Сити отличается от обычной аренды квартиры в Москве?</b>
                    </h4>
                    <p class="opistext">
                        В башнях Москва-Сити вы арендуете не просто жильё, а апартаменты или квартиры премиум‑класса с панорамными видами, развитой инфраструктурой комплекса, подземным паркингом, круглосуточной охраной и сервисами недоступными в большинстве других ЖК Москвы. При этом договор долгосрочной аренды заключается по стандартной схеме: фиксированный срок (обычно от 11 месяцев), прописанные права и обязанности сторон, депозиты и порядок расторжения, но из‑за статуса апартаментов в договоре акцентируется, что это нежилое помещение и постоянная регистрация - временная, пролонгируемая. 
                    </p>
                </div>

                <!-- Вопрос 2 -->
                <div class="faq-item wow fadeIn" data-wow-delay="0.6s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>На какой срок обычно сдаются квартиры и апартаменты в Москва-Сити и можно ли продлить договор?</b>
                    </h4>
                    <p class="opistext">
                        Стандартный договор долгосрочной аренды заключается на срок от 11 месяцев с возможностью пролонгации по соглашению сторон; многие арендаторы изначально планируют проживание от года и дольше. Продление договора обычно оформляется дополнительным соглашением: стороны фиксируют новый срок, арендную ставку и условия индексации, при этом приоритет на продление, как правило, имеет добросовестный арендатор с положительной историей платежей и эксплуатации жилого помещения.
                    </p>
                </div>

                <!-- Вопрос 3 -->
                <div class="faq-item wow FadeIn" data-wow-delay="0.7s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Какие ежемесячные платежи, кроме аренды, обычно несёт арендатор?</b>
                    </h4>
                    <p class="opistext">
                        Помимо арендной ставки арендатор, как правило, оплачивает коммунальные услуги и потребление по счётчикам (электричество, вода, отопление), а также интернет и ТВ по своему тарифу. В комплексе уровня Москва-Сити в арендную плату часто уже включены базовые эксплуатационные платежи за содержание здания и общих зон, однако в некоторых случаях часть эксплуатационных расходов или парковка могут оплачиваться отдельно по тарифам управляющей компании.
                    </p>
                </div>

                <!-- Вопрос 4 -->
                <div class="faq-item wow fadeIn" data-wow-delay="0.8s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Нужен ли залог при въезде и что с ним происходит при выезде?</b>
                    </h4>
                    <p class="opistext">
                        При долгосрочной аренде в Москва-Сити стандартной практикой является обеспечительный платёж (страховой депозит) в размере 1–2 месяцев аренды, который остаётся у собственника до окончания договора. После выезда и приёмки апартаментов при отсутствии задолженностей и повреждений имущества залог возвращается арендатору в полном объёме или идёт в зачёт последних месяцев аренды — конкретный порядок фиксируется в договоре.
                    </p>
                </div>

                <!-- Вопрос 5 -->
                <div class="faq-item wow fadeIn" data-wow-delay="0.9s" style="margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Можно ли оформить временную регистрацию и проживать семьёй с детьми?</b>
                    </h4>
                    <p class="opistext">
                        В апартаментах как нежилых помещениях возможна временная регистрация на срок от нескольких месяцев до нескольких лет, если это допускает статус здания и наличие необходимых условий для проживания. Проживание семьёй с детьми законодательно не запрещено: апартаменты в Москва-Сити по уровню планировок и оснащения соответствуют современным квартирам бизнес‑класса, однако при выборе объекта важно заранее обсудить вопросы школы, детского сада и логистики, так как к апартаментам могут быть иные требования по привязке к социальным учреждениям. 
                    </p>
                </div>

                <!-- Вопрос 6 -->
                <div class="faq-item wow fadeIn" data-wow-delay="1.0s" style="margin-bottom: 30px;">
                    <h4 style="color: #333; margin-bottom: 15px;">
                        <i class="fa fa-question-circle" style="color: #c9a365; margin-right: 10px;"></i>
                        <b>Какие сервисы и инфраструктура обычно доступны арендаторам в башнях Москва-Сити?</b>
                    </h4>
                    <p class="opistext">
                        Резиденты получают доступ к тёплому подземному паркингу с возможностью долгосрочной аренды машиноместа, консьерж‑сервису 24/7, системам безопасности и контролю доступа в жилые зоны. В большинстве башен представлены фитнес‑клубы, бассейны, SPA, рестораны, торговые галереи и сервисы доставки, поэтому арендаторы могут решать бытовые вопросы, не покидая комплекса или делая это минимально, что особенно удобно при плотном графике работы. 
                    </p>
                </div>

                <!-- Контактный призыв -->
                <div class="text-center wow fadeIn" data-wow-delay="1.1s" style="margin-top: 40px;">
                    <p class="opistext">
                        Не нашли ответ на свой вопрос по аренде?<br>
                        Свяжитесь с экспертом по жилой недвижимости в Москва-Сити: <b>+7 (495) 748-40-88</b>
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- end FAQ section -->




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

        <?php if (isset($_GET['tower'])):?>
        <script>
        $(document).ready(function(){
            $('.mix').each(function(){
                if ($(this).attr('data-mybash') != "<?php echo $_GET['tower']; ?>" && "<?php echo $_GET['tower']; ?>" != "") {
                    $(this).remove();;
                }
                if ($(this).attr('data-myorder') < <?php echo floatval(str_replace(' ', '', $_GET['squareOt'])); ?> || $(this).attr('data-myorder') > <?php echo floatval(str_replace(' ', '', $_GET['squareDo'])); ?>) {
                    $(this).remove();;
                }
                if ($(this).attr('data-myfloor') < <?php echo floatval(str_replace(' ', '', $_GET['floorOt'])); ?> || $(this).attr('data-myfloor') > <?php echo floatval(str_replace(' ', '', $_GET['floorDo'])); ?>) {
                    $(this).remove();;
                }
                if ($(this).attr('data-myprice2') < <?php echo floatval(str_replace(' ', '', $_GET['priceOt'])); ?> || $(this).attr('data-myprice2') > <?php echo floatval(str_replace(' ', '', $_GET['priceDo'])); ?>) {
                    $(this).remove();;
                }
            })
            if ($('.mix').length==$('.mix.d-none').length) {
                $('#portfolio-items').append('<div class="no-result"><h4>По вашему запросу не найдено предложений</h4><a class="btn btn-default btnplus" href="/">Изменить параметры поиска</a></div>');
            }
        })
        </script>
        <?php else: ?>
        <?php if ($_GET['bash']=='gstm') { ?>
        <script> $(window).on('load', function(){ $('.f-bash-filter').click(); $('.bash-filter[data-filter=".gstm"]').click(); }) </script>
        <?php } else if ($_GET['bash']=='fed') { ?>
        <script> $(window).on('load', function(){ $('.f-bash-filter').click(); $('.bash-filter[data-filter=".fed"]').click(); }) </script>
        <?php } else if ($_GET['bash']=='mer') { ?>
        <script> $(window).on('load', function(){ $('.f-bash-filter').click(); $('.bash-filter[data-filter=".mer"]').click(); }) </script>
        <?php } else if ($_GET['bash']=='oko') { ?>
        <script> $(window).on('load', function(){ $('.f-bash-filter').click(); $('.bash-filter[data-filter=".oko"]').click(); }) </script>
        <?php } else { ?>
        <script> $(window).on('load', function(){ $('.f-metr-filter').click(); $('.metr-filter[data-filter=".50-100"]').click(); }) </script>
        <?php }  ?>
        <?php endif; ?>

    </body>

</html>