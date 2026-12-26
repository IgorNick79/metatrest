<!doctype html>
<html lang="ru">
{{Header? &pageTitle=`МетаТрест — строительная компания` &bodyClass=`home-page frontend-page`}}

  {{MobileMenu}}
  <main>
    [!MetaTrestHero!]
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
