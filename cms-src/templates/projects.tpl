<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`Проекты — МетаТрест` &bodyClass=`catalog-page projects-page frontend-page`}}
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
<div class="project-filters wrap flex label filter" tabindex="0" aria-label="Фильтры проектов">
<span class="project-filter is-current" aria-current="true">Все</span>
<span class="project-filter">Металлоконструкции</span>
<span class="project-filter">Шпунтовые работы</span>
<span class="project-filter">Кровля</span>
<span class="project-filter">КМД / Проектирование</span>
<span class="project-filter">Монолитные работы</span>
<span class="project-filter">Область применения<svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#chevron"></use></svg></span>
</div>
<section class="catalog-projects wrap" aria-label="Список проектов">
[!DocLister? &parents=`35` &depth=`1` &display=`0` &orderBy=`menuindex ASC, id ASC` &tvList=`object_image,card_image,project_location,project_customer,project_tags,project_start_date,project_end_date` &prepare=`MetaTrestCatalogData` &tpl=`ProjectCatalogCard` !]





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
<dialog class="case-lightbox" aria-labelledby="gallery-popup-title">
  <header class="gallery-popup-header flex align-center"><h2 class="heading gallery-popup-title" id="gallery-popup-title">Фотогалерея объекта</h2><span class="data gallery-popup-count" aria-live="polite"></span><button type="button" data-case-close aria-label="Закрыть фотогалерею"><img src="/assets/svg/gallery/close.svg" width="16" height="16" alt=""></button></header>
  <div class="gallery-popup-body"><div class="gallery-popup-photo-wrap"><figure class="gallery-popup-photo"><img class="gallery-active-image" alt=""><div class="gallery-popup-arrows flex justify-between"><button type="button" data-gallery-prev aria-label="Предыдущее фото"><img src="/assets/svg/gallery/left.svg" width="24" height="24" alt=""></button><button type="button" data-gallery-next aria-label="Следующее фото"><img src="/assets/svg/gallery/right.svg" width="24" height="24" alt=""></button></div><figcaption class="body gallery-popup-caption" aria-live="polite"></figcaption></figure></div><div class="gallery-popup-previews"><div class="gallery-popup-thumbs" aria-label="Выбрать фотографию"></div></div></div>
</dialog></body>
</html>
