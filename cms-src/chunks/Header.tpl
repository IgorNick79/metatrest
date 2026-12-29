<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  [!MetaTrestUtilityRobots!]
  <title>[+pageTitle+]</title>
  <link rel="stylesheet" href="/assets/css/global.css?v=10">
  <link rel="stylesheet" href="/assets/css/adaptives.css?v=10">
  <link rel="stylesheet" href="/assets/css/mobile.css?v=10">
  <script src="/assets/js/main.js?v=4" defer></script>
</head>
<body class="[+bodyClass+]">
  <!-- shared:header -->
  <header class="site-header wrap glass">
    <div class="header-inner flex align-center">
      <a class="header-logo" href="/"><img class="header-logo-desktop" src="/assets/svg/logo.svg" alt="МетаТрест"><img class="header-logo-mobile" src="/assets/svg/logo-mobile.svg" width="44" height="31.625" alt="МетаТрест"></a>
      <div class="header-contacts flex flex-grow align-center nowrap">
        <a class="body large" href="tel:+79219119511">+7 (921) 911-95-11</a>
        <span class="label ui header-address">Санкт-Петербург, пр. Елизарова, д. 34</span>
      </div>
      <nav aria-label="Основная навигация">
        [!DLMenu? &parents=`0` &maxDepth=`2` &showParent=`0` &outerTpl=`HeaderMenuOuter` &innerTpl=`HeaderMenuInner` &rowTpl=`HeaderMenuRow` &parentRowTpl=`HeaderMenuParent` &innerRowTpl=`HeaderMenuRow` &orderBy=`menuindex ASC, id ASC` !]
      </nav>
      <button class="button button--primary button-small label button-caption" type="button" data-estimate-open aria-haspopup="dialog" aria-controls="estimate-popup">
  <span class="button-text">Запросить расчёт</span>
  <span class="button-icon"><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#arrow-link-small"></use></svg></span>
</button>
      <button class="header-menu-toggle label menu" type="button" aria-expanded="false" aria-controls="mobile-menu"><span>Меню</span><svg class="icon" aria-hidden="true"><use href="/assets/svg/sprite.svg#mobile-menu"></use></svg></button>
    </div>
  </header>
  <!-- /shared:header -->