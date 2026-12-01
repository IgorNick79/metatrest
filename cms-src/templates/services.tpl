<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`Услуги — МетаТрест` &bodyClass=`catalog-page services-page frontend-page`}}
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
<div class="catalog-heading wrap flex align-end"><h1 class="display page">{{head}}</h1></div>
<section class="catalog-services wrap" aria-label="Список услуг">
[!DocLister? &parents=`3` &depth=`1` &display=`0` &orderBy=`menuindex ASC,id ASC` &tvList=`object_image` &prepare=`MetaTrestListingData` &tpl=`ServicesCatalogBody` !]






</section>
<section class="process-section wrap" aria-labelledby="process-title">
  <div class="section-heading flex align-end"><h2 class="heading section" id="process-title">Как мы работаем</h2></div>
  <ol class="process-grid grid" tabindex="0" aria-label="Этапы работы">
    <li><span class="data process-number">01.</span><h3 class="heading service-name process-name">Заявка и исходные данные</h3><p class="body process-description">Получаем ТЗ, проект, ведомость объёмов, сроки и информацию об условиях площадки</p></li>
    <li><span class="data process-number">02.</span><h3 class="heading service-name process-name">Анализ задачи</h3><p class="body process-description">Уточняем технические решения, границы работ и исходные данные</p></li>
    <li><span class="data process-number">03.</span><h3 class="heading service-name process-name">Коммерческое предложение</h3><p class="body process-description">Формируем состав работ, стоимость, сроки и допущения расчёта</p></li>
    <li><span class="data process-number">04.</span><h3 class="heading service-name process-name">Согласование и договор</h3><p class="body process-description">Фиксируем объём, ответственность сторон, график и порядок взаимодействия</p></li>
    <li><span class="data process-number">05.</span><h3 class="heading service-name process-name">Подготовка и выполнение работ</h3><p class="body process-description">При необходимости разрабатываем КМД, организуем производство, поставку и работы на площадке</p></li>
    <li><span class="data process-number">06.</span><h3 class="heading service-name process-name">Сдача и приёмка работ</h3><p class="body process-description">Передаём выполненный объём, исполнительную документацию и закрывающие документы по договору</p></li>
  </ol>
  <p class="body small process-note">Состав работ, сроки и порядок приёмки определяются договором и зависят от проекта и исходных данных.</p>
</section>
<!-- shared:request -->
<section class="request-section wrap grid" aria-labelledby="request-title">
  <div class="request-intro flex flex-column">
    <h2 class="heading request" id="request-title">Обсудим ваш объект</h2>
    <p class="body request-intro-text">Прикрепите ТЗ, проект или ведомость объёмов — это поможет нам определить состав работ.</p>
  </div>
  <!-- shared:request-form -->
<form class="request-form flex flex-column" aria-label="Запрос расчёта" action="/includes/do_action.php" method="post" enctype="multipart/form-data"><label class="form-honeypot" aria-hidden="true">Сайт<input name="website" autocomplete="off" tabindex="-1"></label>
    <div class="request-fields grid">
      <label class="request-field flex flex-column"><span class="label field">Компания <span class="required">*</span></span><input class="body field" type="text" name="organization" autocomplete="organization" placeholder="Название организации" required></label>
      <label class="request-field flex flex-column"><span class="label field">Имя <span class="required">*</span></span><input class="body field" type="text" name="name" autocomplete="name" placeholder="Как к вам обращаться" required></label>
      <label class="request-field flex flex-column"><span class="label field">Телефон <span class="required">*</span></span><input class="body field" type="tel" name="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required></label>
      <label class="request-field flex flex-column"><span class="label field">Тип объекта</span><span class="request-select-value flex align-center"><select class="body field" name="object"><option value="">Выберите</option></select><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#chevron"></use></svg></span></label>
      <label class="request-field request-field-wide flex flex-column"><span class="label field">Вид работ</span><span class="request-select-value flex align-center"><select class="body field" name="work"><option value="">Выберите вид работ</option><option>Металлоконструкции</option><option>Шпунтовые работы</option><option>Монолитные работы</option><option>Кровельные работы</option><option>Разработка КМД</option><option>Проектирование</option><option>Авторский контроль</option></select><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#chevron"></use></svg></span></label>
      <label class="request-field request-field-wide flex flex-column"><span class="label field">Комментарий</span><input class="body field" name="comment" placeholder="Необязательно"></label>
    </div>
    <label class="request-upload flex flex-column align-center justify-center">
      <span class="body field">Прикрепить ТЗ или проект</span>
      <span class="body file-hint">PDF, DOC, DOCX, XLS, XLSX, ZIP · до 20 МБ</span>
      <input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" aria-label="Прикрепить ТЗ или проект">
    </label>
    <div class="request-submit flex flex-column">
      <label class="request-consent flex"><input type="checkbox" name="consent" required><span class="body small consent">Даю согласие на обработку персональных данных в соответствии с <span class="request-policy">Политикой конфиденциальности</span></span></label>
      <button class="button button-primary label button-caption-lg" type="submit"><span class="button-text">Запросить расчёт</span><span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span></button>
    </div>
  </form>
<!-- /shared:request-form -->
</section>
<!-- /shared:request -->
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
