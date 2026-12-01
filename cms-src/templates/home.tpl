<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`МетаТрест — строительная компания` &bodyClass=`home-page frontend-page`}}

  <!-- shared:mobile-menu -->
  <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Основная навигация" hidden>
    <nav class="mobile-menu-nav" aria-label="Мобильная навигация">[!DLMenu? &parents=`0` &maxDepth=`2` &showParent=`0` &outerTpl=`MobileMenuOuter` &innerTpl=`MobileMenuInner` &rowTpl=`MobileMenuRow` &parentRowTpl=`MobileMenuParent` &innerRowTpl=`MobileMenuChild` &orderBy=`menuindex ASC, id ASC` !]</nav>
    <div class="mobile-menu-actions flex flex-column" data-menu-actions>
            <button class="button button--primary label button-caption-lg" type="button" data-estimate-open aria-haspopup="dialog" aria-controls="estimate-popup">
  <span class="button-text">Запросить расчёт</span>
  <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span>
</button>
            <button disabled aria-disabled="true" title="Документ пока не добавлен" class="button button--secondary label button-caption-lg" type="button">
  <span class="button-text">Скачать наши проекты <svg class="icon pdf-badge" aria-hidden="true"><use href="/assets/svg/sprite.svg#pdf-badge"></use></svg></span>
  <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-download"></use></svg></span>
</button>
          </div>
    <div class="mobile-menu-contacts flex flex-column">
      <div class="mobile-menu-contact-lines flex flex-column" data-menu-contacts></div>
      <div data-menu-socials></div>
    </div>
  </div>
  <!-- /shared:mobile-menu -->
  <main>{{Breadcrumbs}}
    <section class="hero-screen" aria-labelledby="hero-title">
      <div class="hero-media wrap" aria-hidden="true">
        <img class="cover" src="/assets/img/hero.webp" alt="">
      </div>
      <div class="hero-panel glass flex flex-column">
        <div class="hero-copy flex flex-column">
          <h1 class="display hero" id="hero-title">{{head}}</h1>
          <p class="body large">Строительная компания с собственной производственной базой в Москве <br>и Санкт-Петербурге. Работаем на объектах СЗФО <br class="mobile-break">с 2020 года.</p>
          <div class="hero-actions flex flex-wrap">
            <button class="button button--primary label button-caption-lg" type="button" data-estimate-open aria-haspopup="dialog" aria-controls="estimate-popup">
  <span class="button-text">Запросить расчёт</span>
  <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span>
</button>
            <button disabled aria-disabled="true" title="Документ пока не добавлен" class="button button--secondary label button-caption-lg" type="button">
  <span class="button-text">Скачать наши проекты <svg class="icon pdf-badge" aria-hidden="true"><use href="/assets/svg/sprite.svg#pdf-badge"></use></svg></span>
  <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-download"></use></svg></span>
</button>
          </div>
        </div>
        <ul class="hero-stats flex justify-between nowrap">
          <li class="flex flex-column">
            <p class="data metric-l flex"><span class="metric-sign">&gt;</span>15 000 т</p>
            <p class="label caps">изготовлено и смонтировано</p>
          </li>
          <li class="flex flex-column">
            <p class="data metric-l flex"><span class="metric-sign">&gt;</span>471 000 ПМ</p>
            <p class="label caps">шпунтовых работ</p>
          </li>
          <li class="flex flex-column">
            <p class="data metric-l flex">6 лет<span class="metric-sign">+</span></p>
            <p class="label caps">работы в отрасли</p>
          </li>
        </ul>
      </div>
    </section>
[!DocLister? &parents=`16` &depth=`1` &display=`0` &orderBy=`menuindex ASC, id ASC` &tvList=`object_image,object_type` &prepare=`MetaTrestBuildData` &tpl=`BuildBody` &ownerTPL=`BuildBlock` !]
[!DocLister? &parents=`3` &depth=`1` &display=`0` &orderBy=`menuindex ASC, id ASC` &tvList=`object_image` &prepare=`MetaTrestServicesData` &tpl=`ServicesBody` &ownerTPL=`ServicesBlock` !]
[!DocLister? &parents=`35` &depth=`1` &display=`3` &orderBy=`menuindex ASC, id ASC` &tvList=`object_image,project_start_date,project_end_date` &prepare=`MetaTrestProjectsData` &tpl=`ProjectsBody` &ownerTPL=`ProjectsBlock` !]
    <section class="partners-section wrap" aria-labelledby="partners-title">
      <div class="section-heading flex align-end">
        <h2 class="heading section" id="partners-title">Партнёры и клиенты</h2>
      </div>
      <div class="partners-panel flex flex-column align-center justify-center" role="group" aria-label="НОВАТЭК">
        <div class="partners-row flex justify-center" aria-hidden="true">
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
        </div>
        <div class="partners-row flex justify-center" aria-hidden="true">
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
          <span class="partner-tile grid"><img src="/assets/img/partner-novatek.png" alt=""></span>
        </div>
      </div>
    </section>
    <section class="about-section wrap" aria-labelledby="about-title">
      <div class="section-heading flex align-end">
        <h2 class="heading section" id="about-title">О компании</h2>
      </div>
      <div class="about-grid grid">
        <div class="about-copy flex flex-column justify-between align-start">
          <div class="about-intro flex flex-column">
            <h3 class="heading lead">МетаТрест —<br>сила конструкции<br>в каждом этапе</h3>
            <p class="body medium">Работаем с 2020 года. Собственное производство и техника. Разрабатываем КМД, изготавливаем и монтируем — за счёт этого контролируем качество на каждом этапе.</p>
          </div>
          <button class="button button-inverse label button-caption-md" type="button" disabled>
            <span class="button-text">Узнать больше о нас</span>
            <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span>
          </button>
        </div>
        <div class="about-media" aria-hidden="true"></div>
        <ul class="about-stats grid">
          <li class="flex flex-column justify-between">
            <p class="data metric">6 лет</p>
            <p class="body medium stat-caption">работаем на рынке</p>
          </li>
          <li class="flex flex-column justify-between">
            <p class="data metric">50k<span class="mobile-stat-sign">+</span></p>
            <p class="body medium stat-caption">производственных площадей</p>
          </li>
          <li class="flex flex-column justify-between">
            <p class="data metric">120<span class="mobile-stat-sign">+</span></p>
            <p class="body medium stat-caption">партнёров и клиентов в Санкт-Петербурге, ЛО и Москве</p>
          </li>
        </ul>
      </div>
    </section>
  </main>
  <!-- shared:footer -->
  {{Footer}}
  <!-- /shared:footer -->
<!-- shared:estimate-popup -->
<dialog class="estimate-popup" id="estimate-popup" aria-labelledby="estimate-title" aria-describedby="estimate-description">
  <header class="estimate-popup-header grid"><div class="estimate-popup-intro"><h2 class="heading estimate-title" id="estimate-title" tabindex="-1">Запрос расчёта</h2><p class="body estimate-description" id="estimate-description">Прикрепите ТЗ, проект или ведомость объёмов — это поможет определить состав работ</p></div><div class="estimate-close-column"><button class="estimate-close" type="button" data-estimate-close aria-label="Закрыть запрос расчёта"><picture><source media="(max-width:1024px)" srcset="/assets/svg/estimate/close-mobile.svg"><source media="(max-width:1439px)" srcset="/assets/svg/estimate/close-compact.svg"><img src="/assets/svg/estimate/close.svg" alt=""></picture></button></div></header>
  <form class="estimate-form flex flex-column" aria-label="Запрос расчёта" enctype="multipart/form-data" action="/includes/do_action.php" method="post"><label class="form-honeypot" aria-hidden="true">Сайт<input name="website" autocomplete="off" tabindex="-1"></label>
    <div class="request-fields grid">
      <label class="request-field flex flex-column"><span class="label field">Компания <span class="required">*</span></span><input class="body field" name="organization" autocomplete="organization" placeholder="Название организации" required></label>
      <label class="request-field flex flex-column"><span class="label field"><span class="estimate-desktop">ФИО</span><span class="estimate-mobile">Имя</span> <span class="required">*</span></span><input class="body field" name="name" autocomplete="name" placeholder="Фамилия, имя" data-estimate-name required></label>
      <label class="request-field flex flex-column"><span class="label field">Телефон <span class="required">*</span></span><input class="body field" type="tel" name="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required></label>
      <label class="request-field estimate-desktop flex flex-column"><span class="label field">Email <span class="required">*</span></span><input class="body field" type="email" name="email" autocomplete="email" placeholder="name@company.ru" data-estimate-desktop required></label>
      <label class="request-field estimate-desktop flex flex-column"><span class="label field">Объект / адрес</span><input class="body field" name="object" placeholder="Наименование, город" data-estimate-desktop></label>
      <label class="request-field estimate-mobile flex flex-column"><span class="label field">Тип объекта</span><span class="request-select-value flex align-center"><select class="body field" name="object" data-estimate-mobile disabled><option value="">Выберите</option></select><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#chevron"></use></svg></span></label>
      <label class="request-field flex flex-column"><span class="label field">Вид работ</span><span class="request-select-value flex align-center"><select class="body field" name="work"><option value="">Склады и логистические комплексы</option><option>Металлоконструкции</option><option>Шпунтовые работы</option><option>Монолитные работы</option><option>Кровельные работы</option><option>Разработка КМД</option><option>Проектирование</option><option>Авторский контроль</option></select><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#chevron"></use></svg></span></label>
      <label class="request-field request-field-wide flex flex-column"><span class="label field">Комментарий</span><input class="body field" name="comment" placeholder="Необязательно"></label>
    </div>
    <label class="request-upload flex flex-column align-center justify-center"><span class="body estimate-upload-title"><span class="estimate-desktop">Прикрепить файл</span><span class="estimate-mobile">Прикрепить ТЗ или проект</span></span><span class="body file-hint"><span class="estimate-desktop">ТЗ, проект, ведомость объёмов · </span>PDF, DOC, DOCX, XLS, XLSX, ZIP · до 20 МБ</span><input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" aria-label="Прикрепить документацию"><span class="body file-hint estimate-file-name" aria-live="polite" hidden></span></label>
    <div class="request-submit flex flex-column"><label class="request-consent flex"><input type="checkbox" name="consent" required><span class="body consent">Даю <span class="request-policy">согласие на обработку персональных данных</span> в соответствии с <span class="request-policy">Политикой конфиденциальности</span></span></label><button class="button button--primary label button-caption-lg" type="submit"><span class="button-text">Запросить расчёт</span><span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span></button><p class="body estimate-form-status" role="status" hidden></p></div>
  </form>
</dialog>
<!-- /shared:estimate-popup -->
</body>
</html>
