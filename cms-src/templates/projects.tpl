<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`Проекты — МетаТрест` &bodyClass=`catalog-page projects-page frontend-page`}}
  {{MobileMenu}}
  <main>
<div class="catalog-heading wrap flex align-end"><h1 class="display page">{{head}}</h1></div>
<div class="project-filters wrap flex label filter" tabindex="0" aria-label="Фильтры проектов">
<button type="button" class="project-filter is-current" data-project-filter="all" aria-pressed="true">Все</button>
<button type="button" class="project-filter" data-project-filter="metal" aria-pressed="false">Металлоконструкции</button>
<button type="button" class="project-filter" data-project-filter="pile" aria-pressed="false">Шпунтовые работы</button>
<button type="button" class="project-filter" data-project-filter="roof" aria-pressed="false">Кровля</button>
<button type="button" class="project-filter" data-project-filter="design" aria-pressed="false">КМД / Проектирование</button>
<button type="button" class="project-filter" data-project-filter="concrete" aria-pressed="false">Монолитные работы</button>
</div>
<section class="catalog-projects wrap" aria-label="Список проектов">
[!DocLister? &parents=`35` &depth=`1` &display=`0` &orderBy=`menuindex ASC, id ASC` &tvList=`object_image,card_image,project_location,project_customer,project_tags,project_start_date,project_end_date` &prepare=`MetaTrestCatalogData` &tpl=`ProjectCatalogCard` !]





</section>
<p class="project-filter-empty wrap body" role="status" hidden>По выбранному виду работ проектов пока нет.</p>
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
      <label class="request-consent flex"><input type="checkbox" name="consent" required><span class="body small consent">Даю согласие на обработку персональных данных в соответствии с <a class="request-policy" href="/privacy-policy/">Политикой конфиденциальности</a></span></label>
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
{{EstimatePopup}}
<dialog class="case-lightbox" aria-labelledby="gallery-popup-title">
  <header class="gallery-popup-header flex align-center"><h2 class="heading gallery-popup-title" id="gallery-popup-title">Фотогалерея объекта</h2><span class="data gallery-popup-count" aria-live="polite"></span><button type="button" data-case-close aria-label="Закрыть фотогалерею"><img src="/assets/svg/gallery/close.svg" width="16" height="16" alt=""></button></header>
  <div class="gallery-popup-body"><div class="gallery-popup-photo-wrap"><figure class="gallery-popup-photo"><img class="gallery-active-image" alt=""><div class="gallery-popup-arrows flex justify-between"><button type="button" data-gallery-prev aria-label="Предыдущее фото"><img src="/assets/svg/gallery/left.svg" width="24" height="24" alt=""></button><button type="button" data-gallery-next aria-label="Следующее фото"><img src="/assets/svg/gallery/right.svg" width="24" height="24" alt=""></button></div><figcaption class="body gallery-popup-caption" aria-live="polite"></figcaption></figure></div><div class="gallery-popup-previews"><div class="gallery-popup-thumbs" aria-label="Выбрать фотографию"></div></div></div>
</dialog></body>
</html>
