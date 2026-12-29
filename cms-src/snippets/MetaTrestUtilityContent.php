if(($modx->documentObject['alias']??'')==='sitemap')return $modx->runSnippet('MetaTrestSitemap');
$content=(string)($modx->documentObject['content']??'');
if(trim($content)!=='')return $content;
return '<p>Возможно, страница была удалена, перемещена или в адресе допущена ошибка.</p><p>Проверьте адрес или <a href="/">перейдите на главную страницу</a>. Найти нужный раздел можно также в <a href="/sitemap/">карте сайта</a>.</p>';
