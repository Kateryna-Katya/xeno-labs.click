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
            <h1>Политика возврата средств</h1>
            
            <p>
                Мы стремимся к максимальной прозрачности во взаимоотношениях с нашими пользователями. 
                В <strong><?= $domainTitle ?></strong> предусмотрена четкая процедура возврата денежных средств, 
                основанная на качестве предоставляемых образовательных услуг и защите прав потребителей в соответствии с законодательством Франции и нормами ЕС.
            </p>

            <h2>Условия для оформления возврата</h2>
            <p>Запрос на возврат может быть рассмотрен в следующих случаях:</p>
            <ul>
                <li><strong>Несоответствие программе:</strong> Если содержание предоставленных материалов существенно отличается от заявленного плана обучения на платформе <strong><?= $domainTitle ?></strong>.</li>
                <li><strong>Технические проблемы:</strong> Наличие критических ошибок на стороне <strong><?= $fullDomain ?></strong>, которые делают процесс обучения невозможным и не были устранены нашей поддержкой в разумные сроки.</li>
                <li><strong>Период охлаждения:</strong> Отказ от услуг в течение 14 календарных дней с момента оплаты при условии, что пользователь не приступил к изучению материалов (просмотрено менее 10% контента).</li>
            </ul>

            <h2>Процедура запроса на возврат</h2>
            <p>Чтобы инициировать процедуру возврата на платформе <strong><?= $domainTitle ?></strong>, пользователю необходимо выполнить следующие действия:</p>
            <ul>
                <li>Направить официальное письмо на электронный адрес: <strong>support@<?= $fullDomain ?></strong>.</li>
                <li>Указать тему письма: «Запрос на возврат средств».</li>
                <li>В тексте письма предоставить данные: ФИО, Email, использованный при регистрации, и название оплаченной программы.</li>
                <li>Приложить подробное описание причины запроса.</li>
            </ul>

            <h2>Сроки и способ возврата</h2>
            <p>
                После одобрения вашего запроса, возврат денежных средств будет произведен в течение <strong>7–14 рабочих дней</strong>. Средства возвращаются тем же способом, которым была совершена первичная оплата. 
            </p>
            <p>
                Обратите внимание, что фактический срок зачисления зависит от регламента вашего банка во Франции или стране вашего пребывания. Платформа <strong><?= $domainTitle ?></strong> не несет ответственности за задержки, возникшие на стороне банковских организаций.
            </p>

            <h2>Исключения и ограничения</h2>
            <p>Возврат средств не производится в следующих случаях:</p>
            <ul>
                <li>Запрос подан по истечении 14 календарных дней с момента совершения платежа.</li>
                <li>Пользователь уже просмотрел, изучил или скачал более 50% материалов образовательной программы.</li>
                <li>Причиной запроса являются технические проблемы на стороне пользователя (несовместимое ПО, отсутствие стабильного интернет-соединения).</li>
                <li>Нарушение пользователем условий Пользовательского соглашения платформы <strong><?= $domainTitle ?></strong>.</li>
            </ul>

            <h2>Свяжитесь с нами</h2>
            <p>По всем вопросам, связанным с платежами и возвратами, пожалуйста, обращайтесь в нашу службу поддержки:</p>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a></li>
                <li><strong>Телефон:</strong> <a href="tel:+33189480301">+33 1 89 48 03 01</a></li>
                <li><strong>Адрес офиса:</strong> 12 Rue de la Paix, 75002 Paris, France</li>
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