<?php
return static function(Deployment $d,bool $apply): void {
    $id=$d->uniqueId('site_content','alias','404');if($id===null)throw new RuntimeException('Missing 404 resource');
    $row=$d->rows("SELECT content FROM {$d->prefix}site_content WHERE id=?",[$id])[0];
    if(trim((string)$row['content'])!==''){echo "404 text already filled; preserved.\n";return;}
    if($apply)$d->execute("UPDATE {$d->prefix}site_content SET content=? WHERE id=?",['<p>Возможно, страница была удалена, перемещена или в адресе допущена ошибка.</p><p>Проверьте адрес или <a href="/">перейдите на главную страницу</a>. Найти нужный раздел можно также в <a href="/sitemap/">карте сайта</a>.</p>',$id]);
    echo ($apply?'Added':'Would add')." standard 404 page text.\n";
};
