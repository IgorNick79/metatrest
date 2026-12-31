<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`[*pagetitle*] — МетаТрест` &bodyClass=`service-page frontend-page`}}
{{MobileMenu}}
<main>
  <section class="service-cover wrap" aria-labelledby="service-title" data-service="[*alias*]">
    <div class="service-cover-photo">[!MetaTrestObjectData!]</div>
    <div class="service-cover-content glass">
      <h1 class="display page" id="service-title">{{head}}</h1>
      <p class="body large service-cover-intro">[!MetaTrestObjectData? &mode=`intro` !]</p>
      <div class="service-cover-actions flex"><button class="button button--primary label button-caption-lg " type="button" data-estimate-open aria-haspopup="dialog" aria-controls="estimate-popup"><span class="button-text"><span class="service-request-full">Запросить расчёт</span><span class="service-request-short">Запросить расчёт</span></span><span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span></button>[!MetaTrestDownload? &kind=`projects` &class=`button button--secondary label button-caption-lg ` &label=`<span class="button-text">Скачать наши проекты <svg class="icon pdf-badge" aria-hidden="true"><use href="/assets/svg/sprite.svg#pdf-badge"></use></svg></span><span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-download"></use></svg></span>` !]</div>
    </div>
  </section>
  {{Breadcrumbs}}
  <section class="service-production wrap" aria-labelledby="production-title"><div class="service-section-heading flex align-end justify-between"><h2 class="heading section" id="production-title">[!MetaTrestPageContent? &mode=`heading`!]</h2></div>
    <div class="service-production-grid grid">
      <div class="service-production-lead"><p class="heading service-headline">[!MetaTrestPageContent? &mode=`lead`!]</p></div>
      [!MetaTrestPageContent? &mode=`products`!]</div></section>
<section class="projects-section service-projects wrap" aria-labelledby="service-projects-title"><div class="service-section-heading flex align-end justify-between"><h2 class="heading section" id="service-projects-title">Реализованные проекты</h2><a class="section-link label caps caps-link" href="/[~2~]"><span class="flex align-center"><b>Все проекты</b><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#section-link"></use></svg></span></a></div><div id="service-projects" class="projects-grid grid" data-scroll-track tabindex="0" role="group" aria-label="Проекты">[!MetaTrestRelatedProjects!]</div></section>
<section class="service-stages wrap" aria-labelledby="stages-title"><div class="service-section-heading flex align-end justify-between"><h2 class="heading section" id="stages-title">[!MetaTrestPageContent? &mode=`stage_heading`!]</h2></div><div class="service-stages-intro grid"><p class="heading service-headline">[!MetaTrestPageContent? &mode=`stage_intro`!]</p><div class="service-hatch" aria-hidden="true"></div></div><ol class="service-stages-grid grid" tabindex="0" aria-label="Этапы работ">[!MetaTrestPageContent? &mode=`stages`!]</ol></section>
<section class="service-advantages wrap" aria-labelledby="advantages-title"><div class="service-section-heading flex align-end justify-between"><h2 class="heading section" id="advantages-title">[!MetaTrestPageContent? &mode=`benefits_heading`!]</h2></div>[!MetaTrestPageContent? &mode=`benefits`!]</section>
<section class="service-faq wrap" aria-labelledby="faq-title"><div class="service-section-heading flex align-end justify-between"><h2 class="heading section" id="faq-title">Частые вопросы</h2><a class="section-link label caps caps-link" href="/[~2~]#request-title" data-estimate-open data-question aria-haspopup="dialog" aria-controls="estimate-popup"><span class="flex align-center"><b>Задать вопрос</b><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#section-link"></use></svg></span></a></div><div class="service-questions">[!MetaTrestFaq? &tpl=`FaqBody8` !]</div></section>
<section class="case-cta service-cta wrap center"><div><h2 class="heading service-cta-title">Обсудим вашу задачу?</h2><p class="body service-copy">Пришлите ТЗ или проект — проконсультируем и рассчитаем КП</p></div><button class="button button--primary label button-caption-lg " type="button" data-estimate-open aria-haspopup="dialog" aria-controls="estimate-popup"><span class="button-text">Запросить расчёт</span><span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link"></use></svg></span></button></section>
</main>
<!-- shared:footer -->
  {{Footer}}
  <!-- /shared:footer -->
{{EstimatePopup}}
</body>
</html>
