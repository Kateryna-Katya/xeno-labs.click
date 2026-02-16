<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Инновации на пальцах</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%238B5CF6;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%2306B6D4;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath d='M16 4L26 10V22L16 28L6 22V10L16 4Z' fill='none' stroke='url(%23g)' stroke-width='2.5'/%3E%3Ccircle cx='16' cy='16' r='4' fill='url(%23g)'/%3E%3C/svg%3E">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/typeit@8.7.1/dist/index.umd.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <span class="logo__text"><?= $domainTitle ?></span>
            </a>

            <nav class="nav" id="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#about" class="nav__link">О платформе</a></li>
                    <li><a href="./#courses" class="nav__link">Курсы</a></li>
                    <li><a href="./#tech" class="nav__link">Технологии</a></li>
                    <li><a href="./#community" class="nav__link">Сообщество</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--outline">Связаться</a>
                <button class="burger" id="burger" aria-label="Menu">
                    <span></span>
                </button>
            </div>
        </div>
    </header>
    <main>
    <section class="pages">
        <div class="container">
            <h1>Политика обработки персональных данных</h1>

            <p>
                Настоящая политика обработки персональных данных (далее — «Политика») определяет порядок и условия обработки данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и устанавливает меры по обеспечению безопасности этих данных в соответствии с требованиями GDPR и законодательства Франции.
            </p>

            <h2>1. Общие положения</h2>
            <p>
                1.1. Важнейшей целью и условием осуществления своей деятельности Оператор считает соблюдение прав и свобод человека при обработке его персональных данных, в том числе защиты прав на неприкосновенность частной жизни и личную тайну.
            </p>
            <p>
                1.2. Настоящая Политика применяется ко всей информации, которую Оператор может получить о посетителях веб-сайта <strong><?= $fullDomain ?></strong>.
            </p>

            <h2>2. Основные понятия</h2>
            <ul>
                <li><strong>Веб-сайт</strong> — совокупность графических и информационных материалов, доступных по адресу <strong><?= $fullDomain ?></strong>.</li>
                <li><strong>Пользователь</strong> — любой посетитель платформы.</li>
                <li><strong>Персональные данные</strong> — любая информация, относящаяся прямо или косвенно к Пользователю.</li>
                <li><strong>Обработка данных</strong> — любое действие, совершаемое с данными (сбор, запись, систематизация, хранение, удаление).</li>
            </ul>

            <h2>3. Данные, которые мы обрабатываем</h2>
            <p>
                Оператор может обрабатывать следующие персональные данные Пользователя:
            </p>
            <ul>
                <li>Фамилия, имя, отчество (при наличии);</li>
                <li>Адрес электронной почты;</li>
                <li>Номера телефонов;</li>
                <li>Обезличенные данные о посетителях (в т.ч. файлы «cookie») с помощью сервисов интернет-статистики.</li>
            </ul>

            <h2>4. Цели обработки данных</h2>
            <p>
                Цели обработки персональных данных Пользователя:
            </p>
            <ul>
                <li>Информирование Пользователя посредством отправки электронных писем;</li>
                <li>Предоставление доступа Пользователю к сервисам, курсам и материалам образовательной платформы;</li>
                <li>Уточнение деталей запросов, оставленных через форму обратной связи на сайте;</li>
                <li>Улучшение качества работы <strong><?= $domainTitle ?></strong> и удобства использования интерфейса.</li>
            </ul>

            <h2>5. Правовые основания</h2>
            <p>
                Оператор обрабатывает персональные данные Пользователя только в случае их заполнения и/или отправки Пользователем самостоятельно через специальные формы, расположенные на сайте. Также Оператор обрабатывает технические данные, если это разрешено в настройках браузера Пользователя (включено сохранение файлов «cookie»).
            </p>

            <h2>6. Заключительные положения</h2>
            <p>
                Пользователь может получить любые разъяснения по интересующим вопросам, касающимся обработки его персональных данных, обратившись к Оператору по электронной почте <strong>support@<?= $fullDomain ?></strong>.
            </p>
            <p>
                Данный документ будет отражать любые изменения политики обработки данных Оператором. Актуальная версия Политики всегда расположена на этой странице.
            </p>
            <p>
                Адрес офиса: 12 Rue de la Paix, 75002 Paris, France.<br>
                Телефон: +33 1 89 48 03 01.
            </p>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <a href="./#hero" class="logo footer__logo">
                    <span class="logo__dot"></span>
                    <span class="logo__text"><?= $domainTitle ?></span>
                </a>
                <p class="footer__description">
                    Переосмыслите подход к развитию. Платформа года для тех, кто строит будущее уже сегодня.
                </p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Меню</h4>
                <ul class="footer__links">
                    <li><a href="./#about">О платформе</a></li>
                    <li><a href="./#courses">Наши курсы</a></li>
                    <li><a href="./#tech">Технологии</a></li>
                    <li><a href="./#community">Сообщество</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Документы</h4>
                <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <ul class="footer__contact">
                    <li>
                        <i data-lucide="phone" class="icon-sm"></i>
                        <a href="tel:+33189480301">+33 1 89 48 03 01</a>
                    </li>
                    <li>
                        <i data-lucide="mail" class="icon-sm"></i>
                        <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                    </li>
                    <li>
                        <i data-lucide="map-pin" class="icon-sm"></i>
                        <span>12 Rue de la Paix, 75002 Paris, France</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container footer__bottom">
            <p>&copy; 2026 <?= $domainTitle ?>. Все права защищены. Предложение активно в странах ЕС.</p>
        </div>
    </footer>
    <div class="cookie-popup" id="cookiePopup">
        <div class="cookie-popup__content">
            <div class="cookie-popup__icon">
                <i data-lucide="cookie"></i>
            </div>
            <div class="cookie-popup__text">
                Этот сайт использует cookies для улучшения работы. Подробнее — в нашей 
                <a href="./cookies.php">Cookie политике</a>.
            </div>
            <button class="btn btn--primary btn--sm" id="acceptCookies">Принять</button>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>