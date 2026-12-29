<footer class="site-footer wrap">
    <div class="footer-top">
      <nav class="footer-nav grid label caps" aria-label="Навигация в подвале">
        <ul class="footer-links flex flex-column">[!DocLister? &parents=`16` &depth=`1` &display=`0` &orderBy=`menuindex ASC,id ASC` &prepare=`MetaTrestListingData` &tpl=`@CODE:<li class="flex"><span class="footer-index">1.[+iteration+]</span><a href="/[~[+id+]~]">[+safe_pagetitle+]</a></li>` !]</ul>
        <ul class="footer-links flex flex-column">[!DocLister? &parents=`3` &depth=`1` &display=`0` &orderBy=`menuindex ASC,id ASC` &prepare=`MetaTrestListingData` &tpl=`@CODE:<li class="flex"><span class="footer-index">2.[+iteration+]</span><a href="/[~[+id+]~]">[+safe_pagetitle+]</a></li>` !]</ul>
        <ul class="footer-links flex flex-column">
          <li class="flex"><span class="footer-index" aria-hidden="true">3.1</span><a href="/#about-title">О компании</a></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">3.2</span><a href="/[~2~]">Проекты</a></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">3.3</span><a href="/[~21~]">Тендеры</a></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">3.4</span><a href="/[~20~]">Контакты</a></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">3.5</span><button type="button" data-estimate-open aria-haspopup="dialog" aria-controls="estimate-popup">Запросить расчёт</button></li>
        </ul>
        <ul class="footer-links flex flex-column">
          <li class="flex"><span class="footer-index" aria-hidden="true">4.1</span><a href="/privacy-policy/">Политика конфиденциальности</a></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">4.2</span><a href="/personal-data-consent/">Согласие на обработку ПДн</a></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">4.3</span><span>Оферта</span></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">4.4</span><a href="/sitemap/">Карта сайта</a></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">4.5</span><span>Сертификат СРО</span></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">4.6</span><span>Допуски НАКС</span></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">4.7</span><span>Страховка ответственности</span></li>
          <li class="flex"><span class="footer-index" aria-hidden="true">4.8</span>[!MetaTrestDownload? &kind=`requisites` &class=`footer-requisites-link` &label=`Реквизиты`!]</li>
        </ul>
      </nav>
      <button class="footer-up grid label caps caps-link" type="button">
        <span class="footer-up-icon grid"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#chevron"></use></svg></span>
        <span class="grid">Наверх</span>
      </button>
    </div>
    <div class="footer-bottom grid">
      <ul class="footer-socials flex flex-column label caps" aria-label="Социальные сети">
        
        [!if? &separator=`^` &is=`[(client_max)]^notempty` &then=`<li><a href="[(client_max)]" target="_blank" rel="noopener noreferrer">Макс <span class="footer-social-desktop-arrow" aria-hidden="true">↗</span><svg class="icon mobile-only" aria-hidden="true"><use href="/assets/svg/sprite.svg#link-outline"></use></svg></a></li>`!]
        [!if? &separator=`^` &is=`[(client_telegram)]^notempty` &then=`<li><a href="[(client_telegram)]" target="_blank" rel="noopener noreferrer">Телеграм <span class="footer-social-desktop-arrow" aria-hidden="true">↗</span><svg class="icon mobile-only" aria-hidden="true"><use href="/assets/svg/sprite.svg#link-outline"></use></svg></a></li>`!]
      </ul>
      <div class="footer-contacts" id="footer-contacts">
        <address class="footer-address flex flex-column">
          <p class="footer-phones data metric-l phone"><a href="tel:+79219119511">+7 (921) 911-95-11</a> <span aria-hidden="true">·</span> <a href="tel:+79810173211">+7 (981) 017-32-11</a></p>
          <p class="body small footer-contact-details"><span class="footer-contact-line"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#meta-mail"></use></svg><a href="mailto:MetaTrest@mail.ru">MetaTrest@mail.ru</a></span> <span class="footer-contact-separator" aria-hidden="true">·</span> <span class="footer-contact-line"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#meta-pin"></use></svg>пр. Елизарова, д. 34</span></p>
        </address>
        <div class="footer-legal flex flex-column label caps"><div class="footer-policy-links flex flex-wrap"><a href="/privacy-policy/">Политика обработки персональных данных</a><a href="/personal-data-consent/">Согласие на обработку персональных данных</a></div>
          <p class="footer-copyright"><span class="footer-copyright-sign">©</span> <span class="footer-legal-copy">2027 ООО «МетаТрест». Все права защищены.<span class="footer-registration"><span class="footer-legal-separator"> &nbsp;·&nbsp; </span>ИНН 7811813176</span><span class="footer-registration"><span class="footer-legal-separator"> &nbsp;·&nbsp; </span>ОГРН 1257800117190</span></span></p>
          <a class="footer-credit flex align-center" href="https://100pixel.ru/" target="_blank" rel="noopener noreferrer">Разработка и дизайн сайта <svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#link-outline"></use></svg></a>
        </div>
      </div>
    </div>
    <img class="footer-mark" src="/assets/svg/footer-mark.svg" alt="">
  </footer>