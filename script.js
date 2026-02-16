document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. ИНИЦИАЛИЗАЦИЯ ИКОНОК ---
    const initIcons = () => {
        if (typeof lucide !== 'undefined') lucide.createIcons();
    };
    initIcons();

    // --- 2. HEADER & NAV (Scroll + Mobile) ---
    const header = document.querySelector('.header');
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');
    const navLinks = document.querySelectorAll('.nav__link');

    window.addEventListener('scroll', () => {
        header?.classList.toggle('header--scrolled', window.scrollY > 50);
    });

    const toggleMenu = () => {
        burger?.classList.toggle('burger--active');
        nav?.classList.toggle('nav--active');
        document.body.classList.toggle('lock');
    };

    burger?.addEventListener('click', toggleMenu);
    navLinks.forEach(link => link.addEventListener('click', () => {
        if (nav?.classList.contains('nav--active')) toggleMenu();
    }));

    // --- 3. HERO ANIMATION (TypeIt) ---
    if (document.getElementById('typing-text')) {
        new TypeIt("#typing-text", {
            speed: 80, startDelay: 900, loop: true, deleteSpeed: 50, lifeLike: true,
        })
        .type("просто.").pause(2000).delete()
        .type("выгодно.").pause(2000).delete()
        .type("ваше будущее.").pause(2500).delete()
        .go();
    }

    // --- 4. COUNTERS (Intersection Observer) ---
    const counters = document.querySelectorAll('.counter');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute('data-target');
                let count = 0;
                const updateCount = () => {
                    const inc = target / 100;
                    if (count < target) {
                        count += inc;
                        counter.innerText = Math.ceil(count);
                        setTimeout(updateCount, 20);
                    } else counter.innerText = target;
                };
                updateCount();
                counterObserver.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => counterObserver.observe(c));

    // --- 5. CONTACT FORM + SUCCESS LOGIC ---
    const contactForm = document.getElementById('contactForm');
    const captchaQuestion = document.getElementById('captcha-question');
    const phoneInput = document.getElementById('phone');
    const successMessage = document.getElementById('formSuccess');

    // Капча
    let captchaResult = 0;
    const genCaptcha = () => {
        if (!captchaQuestion) return;
        const n1 = Math.floor(Math.random() * 9) + 1;
        const n2 = Math.floor(Math.random() * 9) + 1;
        captchaResult = n1 + n2;
        captchaQuestion.innerText = `Решите: ${n1} + ${n2} = `;
    };
    genCaptcha();

    // Телефон (только цифры)
    phoneInput?.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^0-9+]/g, '');
    });

    // Отправка
    contactForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const userAnswer = document.getElementById('captcha-answer')?.value;

        if (parseInt(userAnswer) !== captchaResult) {
            alert('Ошибка капчи!');
            genCaptcha();
            return;
        }

        const btn = contactForm.querySelector('button');
        btn.disabled = true;
        btn.innerText = 'Отправка...';

        // Имитация AJAX-запроса
        setTimeout(() => {
            // 1. Скрываем саму форму плавно (через CSS класс)
            contactForm.classList.add('contact__form--hidden');
            
            // 2. Через небольшую паузу показываем сообщение об успехе
            setTimeout(() => {
                contactForm.style.display = 'none';
                if (successMessage) {
                    successMessage.style.display = 'flex';
                    successMessage.classList.add('form-message--visible');
                    initIcons(); // Чтобы иконка в сообщении прогрузилась
                }
            }, 400); 
        }, 1500);
    });

    // --- 6. COOKIE POPUP ---
    const cookiePopup = document.getElementById('cookiePopup');
    const acceptBtn = document.getElementById('acceptCookies');

    if (!localStorage.getItem('cookie_ok')) {
        setTimeout(() => cookiePopup?.classList.add('cookie-popup--active'), 2500);
    }

    acceptBtn?.addEventListener('click', () => {
        localStorage.setItem('cookie_ok', 'true');
        cookiePopup?.classList.remove('cookie-popup--active');
    });
});