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
            <h1>Политика конфиденциальности</h1>

            <p>
                Настоящая Политика конфиденциальности распространяется на все персональные данные, предоставляемые пользователями платформы <strong><?= $domainTitle ?></strong>. Мы серьезно относимся к безопасности ваших данных и обрабатываем их исключительно для оказания образовательных услуг и взаимодействия в рамках нашей инновационной инфраструктуры.
            </p>

            <p>
                <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения в положения данной Политики. Обратите внимание, что наши ресурсы могут содержать ссылки на сторонние сайты. Предоставляя свои данные, вы даете полное согласие на их обработку в соответствии с законодательством Франции и нормами GDPR.
            </p>

            <h2>Порядок сбора, хранения и уничтожения</h2>
            <p>
                Мы используем современный комплекс мер информационной безопасности для предотвращения утечки данных. Сбор информации осуществляется только с вашего явного согласия. Хранение данных продолжается до достижения целей сбора или до момента получения запроса от пользователя на их удаление.
            </p>
            <p>
                Уничтожение или блокирование данных осуществляется незамедлительно по завершении оказания услуг или по вашему официальному запросу в службу поддержки.
            </p>

            <h2>Типы собираемой информации</h2>
            <p>
                В процессе использования платформы <strong><?= $fullDomain ?></strong> мы можем собирать следующие категории данных:
            </p>
            <ul>
                <li><strong>Техническая информация:</strong> IP-адрес, время доступа, тип браузера, данные об источниках перехода и активность внутри блоков сайта.</li>
                <li><strong>Персональные данные:</strong> имя пользователя, адрес электронной почты, контактный номер телефона и информация о выбранных курсах.</li>
            </ul>

            <h2>Цели обработки персональных данных</h2>
            <ul>
                <li>Обеспечение доступа к обучающим материалам и AI-инструментам платформы.</li>
                <li>Адаптация образовательных программ под нужды пользователей в Европе.</li>
                <li>Информирование о новых технологических решениях и специальных предложениях.</li>
                <li>Обеспечение оперативной и качественной обратной связи.</li>
            </ul>

            <h2>Использование файлов Cookie</h2>
            <p>
                Файлы cookie позволяют нам анализировать трафик и сохранять ваши предпочтения (например, настройки региона Франция), делая работу с <strong><?= $fullDomain ?></strong> максимально персонализированной. Вы можете управлять настройками cookie или полностью отключить их в своем браузере.
            </p>

            <h2>Ваши права</h2>
            <p>
                Вы имеете право на доступ, исправление или полное удаление ваших данных из нашей системы. Если вы хотите изменить свои предпочтения или прекратить обработку информации, пожалуйста, свяжитесь с командой <strong><?= $domainTitle ?></strong>:
            </p>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a></li>
                <li><strong>Телефон:</strong> <a href="tel:+33189480301">+33 1 89 48 03 01</a></li>
                <li><strong>Адрес:</strong> 12 Rue de la Paix, 75002 Paris, France</li>
            </ul>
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