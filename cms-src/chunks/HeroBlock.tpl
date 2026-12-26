    <section class="hero-screen" aria-labelledby="hero-title">
      <div class="hero-media wrap" aria-hidden="true">
        <img class="cover" src="[+hero_image+]" alt="">
      </div>
      <div class="hero-panel glass flex flex-column">
        <div class="hero-copy flex flex-column">
          <h1 class="display hero" id="hero-title">[+hero_heading+]</h1>
          <p class="body large">[+hero_intro+]</p>[+hero_content+]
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
            <p class="data metric-l flex">[+hero_stat_1_value+]</p>
            <p class="label caps">[+hero_stat_1_caption+]</p>
          </li>
          <li class="flex flex-column">
            <p class="data metric-l flex">[+hero_stat_2_value+]</p>
            <p class="label caps">[+hero_stat_2_caption+]</p>
          </li>
          <li class="flex flex-column">
            <p class="data metric-l flex">[+hero_stat_3_value+]</p>
            <p class="label caps">[+hero_stat_3_caption+]</p>
          </li>
        </ul>
      </div>
    </section>
