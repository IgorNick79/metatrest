// more example rules are in assets/plugins/managermanager/example_mm_rules.inc.php
// example of how PHP is allowed - check that a TV named documentTags exists before creating rule

if ($modx->db->getValue($modx->db->select('count(id)', $modx->getFullTableName('site_tmplvars'), "name='documentTags'"))) {
	mm_widget_tags('documentTags', ' '); // Give blog tag editing capabilities to the 'documentTags (3)' TV
}
mm_widget_showimagetvs(); // Always give a preview of Image TVs

mm_createTab('SEO', 'seo', '', '', '', '');
mm_moveFieldsToTab('meta_title,meta_keywords,meta_description,meta_robots,seo_override,meta_noindex,sitemap_changefreq,sitemap_priority,sitemap_exclude', 'seo', '', '');
mm_widget_tags('meta_keywords',','); // Give blog tag editing capabilities to the 'documentTags (3)' TV


//mm_createTab('Images', 'photos', '', '', '', '850');
//mm_moveFieldsToTab('images,photos', 'photos', '', '');

//mm_hideFields('longtitle,description,link_attributes,menutitle,content', '', '6,7');

//mm_hideTemplates('0,5,8,9,11,12', '2,3');

//mm_hideTabs('settings, access', '2');

// MetaTrest: content parameters
mm_createTab('Параметры', 'parameters', '', '', '', '');
mm_moveFieldsToTab('card_image,project_gallery,project_location,project_customer,project_period,project_tags,object_image,object_large_image,object_type,project_start_date,project_end_date,object_works', 'parameters', '', '');

mm_ddMultipleFields('faq_items', '', '', 'field,textarea', 'Вопрос,Ответ', '300,600', '||', '::');
mm_createTab('FAQ', 'faq', '', '', '', '');
mm_moveFieldsToTab('faq_items', 'faq', '', '');

// Resolve current template by name: DEV/STAGE IDs can differ.
$currentContentTemplate=$modx->db->getValue($modx->db->query('SELECT templatename FROM '.$modx->getFullTableName('site_templates').' WHERE id='.(int)($content['template']??0)));
if(in_array($currentContentTemplate,['Склад','Услуга'],true)) {
    mm_createTab('Этапы', 'stages');
    mm_ddMultipleFields('page_stages', '', '', 'field,textarea,image', 'Название,Описание,Картинка', '250,450,200', '||', '::');
    mm_moveFieldsToTab('page_stages', 'stages');
}
if($currentContentTemplate==='Услуга') {
    mm_createTab('Состав работ', 'service_content');
    mm_ddMultipleFields('service_products', '', '', 'field,textarea,image', 'Название,Описание,Картинка (необязательно)', '250,450,200', '||', '::');
    mm_moveFieldsToTab('service_section_title,service_section_intro,service_products', 'service_content');
    mm_moveFieldsToTab('service_stages_title,service_stages_intro', 'stages');
    mm_createTab('Преимущества', 'service_benefits');
    mm_ddMultipleFields('service_benefits', '', '', 'field,textarea', 'Название,Описание', '300,600', '||', '::');
    mm_moveFieldsToTab('service_benefits_title,service_benefits', 'service_benefits');
}
if($currentContentTemplate==='Склад') {
    mm_createTab('Конструкция и схема', 'construction_context');
    mm_ddMultipleFields('context_factors', '', '', 'field,textarea', 'Название,Описание', '300,600', '||', '::');
    mm_moveFieldsToTab('context_title,context_intro,context_description,context_factors,context_parameters_description,context_scheme_image,context_scheme_mobile,context_scheme_alt', 'construction_context');
}

mm_createTab('Партнёры', 'partners', '', '4', '', '');
mm_ddMultipleFields('partners_items', '', '4', 'image,field,field,image', 'Логотип (ЧБ),Ссылка,Название,Лого по наведению', '220,250,200,220', '||', '::');
mm_moveFieldsToTab('partners_items', 'partners', '', '4');

// Home About is edited entirely in one resource, independent of environment IDs.
if (in_array($content['alias'] ?? '', ['home-about','home-hero'], true)) {
    $homeBlockLabel=($content['alias']==='home-hero')?'Верхний блок':'Блок о компании';
    $aboutFields='pagetitle,longtitle,introtext,content,object_image,about_stat_1_value,about_stat_1_caption,about_stat_2_value,about_stat_2_caption,about_stat_3_value,about_stat_3_caption';
    mm_createTab($homeBlockLabel, 'home_about', '', '', 'Заголовок, тексты, фотография и три показателя главной страницы. Значение можно вводить со знаком + в конце и > в начале.');
    mm_moveFieldsToTab($aboutFields, 'home_about');
    mm_renameField('pagetitle', 'Название блока');
    mm_renameField('longtitle', 'Крупный заголовок', '', '', 'Каждая новая строка станет переносом в заголовке.');
    mm_renameField('introtext', 'Основной текст');
    mm_renameField('content', 'Дополнительный текст');
    mm_renameField('object_image', 'Фотография блока');
    $otherTVs=[];
    $aboutAllowed=explode(',',$aboutFields);
    $aboutTVQuery=$modx->db->query('SELECT name FROM '.$modx->getFullTableName('site_tmplvars'));
    while($aboutTVRow=$modx->db->getRow($aboutTVQuery)) if(!in_array($aboutTVRow['name'],$aboutAllowed,true))$otherTVs[]=$aboutTVRow['name'];
    if($otherTVs)mm_hideFields(implode(',',$otherTVs));
    mm_hideFields('description,menutitle,link_attributes,alias');
    mm_hideTabs('seo,parameters,faq,stages,partners');
}
