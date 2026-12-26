<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`МетаТрест — строительная компания` &bodyClass=`home-page frontend-page`}}

  {{MobileMenu}}
  <main>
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
    [!MetaTrestAbout!]
  </main>
  <!-- shared:footer -->
  {{Footer}}
  <!-- /shared:footer -->
{{EstimatePopup}}
</body>
</html>
