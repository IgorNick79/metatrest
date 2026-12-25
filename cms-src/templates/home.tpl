<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`МетаТрест — строительная компания` &bodyClass=`home-page frontend-page`}}

  {{MobileMenu}}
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
            [!MetaTrestDownload? &kind=`projects` &class=`button button--secondary label button-caption-lg` &label=`
  <span class="button-text">Скачать наши проекты <svg class="icon pdf-badge" aria-hidden="true"><use href="/assets/svg/sprite.svg#pdf-badge"></use></svg></span>
  <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-download"></use></svg></span>
` !]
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
      [!MetaTrestPartners!]</section>
    <section class="about-section wrap" aria-labelledby="about-title">
      <div class="section-heading flex align-end">
        <h2 class="heading section" id="about-title">О компании</h2>
      </div>
      <div class="about-grid grid">
        <div class="about-copy flex flex-column justify-between align-start">
          <div class="about-intro flex flex-column">
            <h3 class="heading lead">МетаТрест —<br>сила конструкции <br>в каждом этапе</h3>
            <p class="body medium">Работаем с 2020 года. Собственное производство и техника. Разрабатываем КМД, изготавливаем и монтируем — за счёт этого контролируем качество на каждом этапе.</p>
          </div>
          <button class="button button-inverse label button-caption-md" type="button" disabled>
            <span class="button-text">Узнать больше о нас</span>
            <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span>
          </button>
        </div>
        <div class="about-media" aria-hidden="true"><img src="/assets/img/about-company.png" alt="" loading="lazy"></div>
        <ul class="about-stats grid">
          <li class="flex flex-column justify-between">
            <p class="data metric">6 лет<span class="mobile-stat-sign">+</span></p>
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
{{EstimatePopup}}
</body>
</html>
