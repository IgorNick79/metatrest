<!doctype html>
<html lang="ru">{{Header? &pageTitle=`Контакты — МетаТрест` &bodyClass=`catalog-page contacts-page frontend-page`}}
{{MobileMenu}}
<main>{{Breadcrumbs}}
  <div class="catalog-heading contacts-page-heading wrap flex align-end"><h1 class="display page">{{head}}</h1></div>
  <section class="contacts-panel wrap grid" aria-labelledby="contacts-address-title">
    <div class="contacts-map" role="img" aria-label="Карта: Санкт-Петербург, проспект Елизарова, дом 34"><img class="contacts-map-image" src="/assets/img/contacts/map.webp" alt="" fetchpriority="high"><span class="contacts-map-pin" aria-hidden="true"><img class="contacts-pin-shape" src="/assets/img/contacts/pin-shape.svg" alt=""><span class="contacts-pin-mark"><span><img src="/assets/img/contacts/pin-mark.svg" alt=""></span></span><img class="contacts-pin-shadow" src="/assets/img/contacts/pin-shadow.svg" alt=""></span></div>
    <div class="contacts-details glass">
      <div class="contacts-intro"><h2 class="heading contacts-heading" id="contacts-address-title">Санкт-Петербург,<br>пр. Елизарова, д. 34</h2><p class="body contacts-note">Приезжайте обсудить объект, время встречи согласуем по телефону.</p></div>
      <ul class="contacts-grid grid">
        <li class="contacts-tile"><span class="contacts-marker" aria-hidden="true"></span><h3 class="heading contacts-item">Телефон</h3><div class="body contacts-value"><a href="tel:+79219119511">+7 (921) 911-95-11</a><a href="tel:+79810173211">+7 (981) 017-32-11</a></div></li>
        <li class="contacts-tile"><span class="contacts-marker" aria-hidden="true"></span><h3 class="heading contacts-item">Почта</h3><div class="body contacts-value"><a href="mailto:MetaTrest@mail.ru">MetaTrest@mail.ru</a></div></li>
        <li class="contacts-tile"><span class="contacts-marker" aria-hidden="true"></span><h3 class="heading contacts-item">Режим работы</h3><p class="body contacts-value">Пн–Пт, 9:00–18:00</p></li>
        <li class="contacts-tile contacts-address"><span class="contacts-marker" aria-hidden="true"></span><h3 class="heading contacts-item">Адрес</h3><address class="body contacts-value">Санкт-Петербург,<br>пр. Елизарова, д. 34</address></li>
      </ul>
    </div>
  </section>
  <section class="contacts-extra wrap grid" aria-label="Мессенджеры и реквизиты">
    <div class="contacts-messengers"><h2 class="heading contacts-item">Мессенджеры</h2><ul class="contacts-messenger-list flex flex-column label contacts-social"><li><span class="flex align-center">MAX<svg class="icon " aria-hidden="true"><use href="/assets/svg/sprite.svg#section-link"></use></svg></span></li><li><a class="flex align-center" href="https://t.me/RS_89K" target="_blank" rel="noopener noreferrer">Телеграм<svg class="icon " aria-hidden="true"><use href="/assets/svg/sprite.svg#section-link"></use></svg></a></li></ul></div><div class="contacts-requisites"><h2 class="heading contacts-item">Реквизиты</h2><p class="body contacts-requisite-text">ООО «МетаТрест»<br>ИНН 7811813176 <br>ОГРН 1257800117190</p>[!MetaTrestDownload? &kind=`requisites` &class=`button button--secondary contacts-download label button-caption-lg` &label=`<span class="button-text">Скачать реквизиты компании <svg class="icon pdf-badge" aria-hidden="true"><use href="/assets/svg/sprite.svg#pdf-badge"></use></svg></span><span class="button-icon"><svg class="icon " aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-download"></use></svg></span>` !]</div>
  </section>
  <section class="request-section contacts-request wrap grid" aria-labelledby="request-title"><div class="request-intro flex flex-column"><h2 class="heading request" id="request-title">Напишите нам</h2><p class="body request-intro-text">Задайте вопрос или пришлите ТЗ, проект или ведомость объёмов, если нужен расчёт.</p></div><!-- shared:request-form -->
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
      <label class="request-consent flex"><input type="checkbox" name="consent" required><span class="body small consent">Даю согласие на обработку персональных данных в соответствии с <a class="request-policy" href="/privacy-policy/" target="_blank" rel="noopener noreferrer">Политикой конфиденциальности</a></span></label>
      <button class="button button-primary label button-caption-lg" type="submit"><span class="button-text">Запросить расчёт</span><span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span></button>
    </div>
  </form>
<!-- /shared:request-form --></section>
</main>
<!-- shared:footer -->
  {{Footer}}
  <!-- /shared:footer -->
{{EstimatePopup}}
</body></html>
