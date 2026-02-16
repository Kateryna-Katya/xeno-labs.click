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
            <h1>Условия использования</h1>

            <p>
                Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования представляют собой юридически обязывающий договор между вами (далее — «Пользователь») и администрацией <strong><?= $domainTitle ?></strong>. Пользуясь нашим сайтом, вы подтверждаете свое полное и безоговорочное согласие с данными Условиями.
            </p>

            <h2>1. Предмет Соглашения</h2>
            <p>
                Компания предоставляет Пользователю доступ к контенту сайта <strong><?= $fullDomain ?></strong>, включая образовательные материалы, статьи об инновациях, доступ к AI-инструментам и программам обучения. Настоящее Соглашение регулирует все аспекты взаимодействия Пользователя с цифровой инфраструктурой платформы.
            </p>

            <h2>2. Обязанности и права Пользователя</h2>
            <p>При использовании образовательной платформы <strong><?= $domainTitle ?></strong> Пользователю запрещается:</p>
            <ul>
                <li>Публиковать или передавать информацию, нарушающую законодательство Франции или нормы ЕС.</li>
                <li>Предпринимать попытки взлома или дестабилизации работы серверов <strong><?= $fullDomain ?></strong>.</li>
                <li>Использовать автоматизированные системы (скрипты, боты, парсеры) для сбора контента без официального разрешения.</li>
                <li>Использовать материалы сайта в коммерческих целях без согласования с правообладателем.</li>
            </ul>

            <h2>3. Интеллектуальная собственность</h2>
            <p>
                Весь контент, представленный на <strong><?= $fullDomain ?></strong> (включая тексты, программный код, графические элементы, логотипы и структуру), является исключительной интеллектуальной собственностью Компании. 
            </p>
            <p>
                Пользователю предоставляется ограниченная, неисключительная лицензия на использование материалов исключительно в личных образовательных целях. Любое копирование или распространение материалов без прямой ссылки на первоисточник запрещено.
            </p>

            <h2>4. Ограничение ответственности</h2>
            <p>
                Услуги и доступ к платформе предоставляются по принципу <strong>«как есть» (as is)</strong>. <strong><?= $domainTitle ?></strong> не дает гарантий относительно бесперебойной работы сайта в случае технических сбоев на стороне провайдеров или при форс-мажорных обстоятельствах.
            </p>
            <p>
                Компания не несет ответственности за любые прямые или косвенные убытки, возникшие в результате использования материалов сайта или невозможности доступа к ним.
            </p>

            <h2>5. Изменения и разрешение споров</h2>
            <p>
                Администрация оставляет за собой право изменять данные Условия в любое время без предварительного уведомления. Новая редакция вступает в силу с момента ее публикации на этой странице.
            </p>
            <p>
                Все споры разрешаются путем переговоров. В случае невозможности достижения консенсуса, споры подлежат рассмотрению в судах по месту регистрации Компании в Париже, Франция.
            </p>

            <h2>Контактная информация</h2>
            <p>Если у вас возникли вопросы, связанные с настоящими Условиями, пожалуйста, свяжитесь с нами:</p>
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