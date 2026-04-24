<?php
/**
 * The main template file.
 * Theme Name: Landing | Юридические услуги для соискателей
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Юридические услуги для соискателей | Готовые решения для HeadHunter</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <!-- 1. Верхняя строка (номера, мейл, соцсети) -->
    <header class="header">
        <div class="header__top-bar">
            <div class="header__top-left">
                <a href="tel:89963360647" class="header__phone">8 (996) 336‑06‑47</a>
                <a href="tel:89991644633" class="header__phone">8 (999) 164‑46‑33</a>
                <a href="mailto:yr-right@yandex.ru" class="header__email">yr‑right@yandex.ru</a>
            </div>
            <div class="header__social">
                <a href="https://wa.me/79963360647" target="_blank" class="social-link">WhatsApp</a>
                <a href="https://t.me/+79963360647" target="_blank" class="social-link">Telegram</a>
                <a href="mailto:yr-right@yandex.ru" class="social-link">Mail</a>
                <a href="https://vk.com/yr_right" target="_blank" class="social-link">VK</a>
            </div>
        </div>

        <div class="header__logo">
            <strong class="logo__brand">ЮрРайт</strong>
            <span class="logo__desc">Юридическая компания</span>
        </div>

        <div class="hero__hits hits-counter">
            Сайт посетили <strong><?php echo landing_yurist_get_hits_count(); ?></strong> раз.
        </div>

        <nav class="header__nav">
            <a href="#hero" class="nav-link">Главная</a>
            <a href="#about" class="nav-link">О нас</a>
            <a href="#services" class="nav-link">Услуги</a>
            <a href="#advantages" class="nav-link">Почему мы</a>
            <a href="#reviews" class="nav-link">Отзывы</a>
            <a href="#contact" class="nav-link nav-link--btn">Контакты</a>
        </nav>
    </header>

    <!-- 2. Hero (главный блок) -->
    <section id="hero" class="hero">
        <div class="hero__content">
            <h1 class="hero__title">
                <span class="hero__title--main">Юридические услуги для соискателей</span>
                <span class="hero__title--sub">Помощь при конфликтах с работодателем, оформлении документов и спорах по трудовому праву</span>
            </h1>
            <p class="hero__text">Наши юристы готовы помочь вам прямо сейчас! Оставьте заявку и получите решение вашего вопроса от наших лучших специалистов.</p>
            <div class="hero__stats">Выигрываем 97 дел из 100</div>
            <div class="hero__buttons">
                <a href="https://wa.me/79963360647" target="_blank" class="btn btn-primary">Бесплатная консультация</a>
                <a href="#contact" class="btn btn-outline">Записаться на консультацию</a>
            </div>
        </div>
    </section>

    <!-- 3. О компании -->
    <section id="about" class="section about">
        <h2 class="section-title">Эксперты в юриспруденции</h2>
        <p>Клиенты доверяют нам во всём: от бытовых вопросов до сопровождения бизнеса, потому что знают — их интересы в приоритете.</p>

        <div class="about__stats-grid">
            <div class="stat-item">
                <div class="stat-item__value">1 000+</div>
                <div class="stat-item__label">проведённых заседаний</div>
            </div>
            <div class="stat-item">
                <div class="stat-item__value">800+</div>
                <div class="stat-item__label">довольных клиентов</div>
            </div>
            <div class="stat-item">
                <div class="stat-item__value">95%</div>
                <div class="stat-item__label">выигранных дел</div>
            </div>
            <div class="stat-item">
                <div class="stat-item__value">10+</div>
                <div class="stat-item__label">средний стаж</div>
            </div>
        </div>

        <p>«ЮрРайт» — авторитетная юридическая компания, предоставляющая услуги по разрешению трудовых, семейных, жилищных и административных споров, помощи при увольнении, взыскании задолженностей и сопровождению бизнеса.</p>
        <p>Благодаря опыту за всё время работы мы предлагаем высокое качество юридических услуг и помогаем добиться желаемого результата вопреки обстоятельствам.</p>

        <a href="#contact" class="btn btn-primary btn-primary--large">Записаться на консультацию</a>
    </section>

    <!-- 4. Услуги для соискателей -->
    <section id="services" class="section services">
        <h2 class="section-title">Наши услуги для соискателей</h2>
        <p>Клиенты доверяют нам от бытовых вопросов до сопровождения сложных юридических дел.</p>

        <div class="services__grid">

            <div class="service-card">
                <h3 class="service-card__title">БЕСПЛАТНАЯ КОНСУЛЬТАЦИЯ</h3>
                <ul class="service-card__list">
                    <li>Звонок или заявка в WhatsApp</li>
                    <li>Анализ проблемы соискателя</li>
                    <li>Подбор оптимального пути защиты</li>
                    <li>Индивидуальный подход к каждому клиенту</li>
                </ul>
                <a href="https://wa.me/79963360647" target="_blank" class="btn btn-primary">Бесплатная консультация</a>
            </div>

            <div class="service-card">
                <h3 class="service-card__title">ТРУДОВЫЕ СПОРЫ</h3>
                <ul class="service-card__list">
                    <li>Защита при незаконном увольнении</li>
                    <li>Взыскание невыплаченной зарплаты и компенсаций</li>
                    <li>Споры с работодателем по условиям труда</li>
                    <li>Подготовка жалоб и заявлений</li>
                </ul>
                <a href="https://wa.me/79963360647" target="_blank" class="btn btn-primary">Записаться на консультацию</a>
            </div>

            <div class="service-card">
                <h3 class="service-card__title">РАБОТА С ДОКУМЕНТАМИ</h3>
                <ul class="service-card__list">
                    <li>Проверка трудового договора</li>
                    <li>Составление претензий к работодателю</li>
                    <li>Анализ внутренних должностных инструкций</li>
                    <li>Рекомендации по правильному ведению переписки</li>
                </ul>
                <a href="https://wa.me/79991644633" target="_blank" class="btn btn-primary">Получить консультацию</a>
            </div>

            <div class="service-price-card">
                <h3 class="service-price-card__title">Защита прав соискателя</h3>
                <div class="service-price-card__price">от 5 000 ₽</div>
                <a href="https://wa.me/79963360647" target="_blank" class="btn btn-primary btn-primary--price">Бесплатная консультация</a>
            </div>

            <div class="service-price-card">
                <h3 class="service-price-card__title">Споры с работодателем</h3>
                <div class="service-price-card__price">от 5 000 ₽</div>
                <a href="https://wa.me/79963360647" target="_blank" class="btn btn-primary btn-primary--price">Бесплатная консультация</a>
            </div>

        </div>
    </section>

    <!-- 5. Преимущества -->
    <section id="advantages" class="section advantages">
        <h2 class="section-title">Почему выбирают нас</h2>
        <div class="advantages__grid">

            <div class="advantage-card">
                <h3 class="advantage-card__title">Отличный сервис</h3>
                <p>Готовы помочь в любое время суток, работаем с каждым обращением индивидуально.</p>
            </div>

            <div class="advantage-card">
                <h3 class="advantage-card__title">Конфиденциальность</h3>
                <p>Сохраняем в тайне все сведения, ставшие нам известны в ходе сотрудничества.</p>
            </div>

            <div class="advantage-card">
                <h3 class="advantage-card__title">Персональный подход</h3>
                <p>Анализируем конкретную ситуацию и подбираем максимально эффективное решение.</p>
            </div>

            <div class="advantage-card">
                <h3 class="advantage-card__title">Годы практики</h3>
                <p>Специалисты с опытом от 5 лет, более 1 000 проводённых заседаний.</p>
            </div>

            <div class="advantage-card">
                <h3 class="advantage-card__title">Юридическая этика</h3>
                <p>Не меняем сторону, работаем честно и прозрачно, следуя принципам справедливости.</p>
            </div>

            <div class="advantage-card">
                <h3 class="advantage-card__title">Выгода</h3>
                <p>Фиксированная стоимость услуг, согласованная до начала работы, без скрытых платежей.</p>
            </div>

        </div>
    </section>

    <!-- 6. Отзывы и контакты -->
    <section id="contact" class="section footer-section">
        <div class="footer-section__grid">

            <div class="section-column">
                <h2 class="section-title">Контакты</h2>
                <p><strong>Телефон:</strong> <a href="tel:89963360647">8 (996) 336‑06‑47</a></p>
                <p><strong>Телефон 2:</strong> <a href="tel:89991644633">8 (999) 164‑46‑33</a></p>
                <p><strong>Email:</strong> <a href="mailto:yr-right@yandex.ru">yr‑right@yandex.ru</a></p>
                <p><strong>Адрес:</strong> г. Казань, ул. Журналистов, д. 2</p>
                <p><strong>Режим работы:</strong> ПН–ПТ 10:00–20:00, СБ 10:00–15:00</p>
            </div>

            <div class="section-column">
                <h3 class="section-title">Отзывы наших клиентов</h3>
                <p>Клиенты рекомендуют нас соискателям, у которых возникли сложности с работодателем, трудовым договором или невыплатой зарплаты. С помощью наших юристов они получили положительные решения судов и возвращение заработанного.</p>
                <p><a href="https://wa.me/79963360647" target="_blank" class="btn btn-primary">Написать в WhatsApp</a></p>
            </div>

        </div>

        <footer class="footer">
            <p>&copy; <?php echo date('Y'); ?> — Юридические услуги для соискателей</p>
            <p><small>Политика конфиденциальности</small></p>
        </footer>
    </section>

    <?php wp_footer(); ?>
</body>
</html>