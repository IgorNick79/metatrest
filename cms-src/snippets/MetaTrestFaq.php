$values=$modx->getTemplateVarOutput(['faq_items'],$modx->documentIdentifier);
$raw=$values['faq_items']??''; $out='';
// Construction and service pages share general questions unless their own FAQ is filled.
if (trim($raw) === '') {
    $current = $modx->getDocument($modx->documentIdentifier, 'parent');
    $parent = !empty($current['parent']) ? $modx->getDocument($current['parent'], 'alias') : null;
    if (in_array($parent['alias'] ?? '', ['construction', 'services'], true)) {
        $raw = 'Можно ли прислать готовый проект?::Да. Пришлите проект, КМ или КМД — проверим решения, узлы и условия монтажа и посчитаем свой объём. Если проекта нет, начнём с проектирования.'
            .'||Какие работы можно включить в расчёт?::Формат участия определяем по ТЗ и проекту. Рассматриваем отдельные профильные работы или согласованный комплекс: металлоконструкции, шпунт, монолит, кровля и КМД.'
            .'||Что прислать для расчёта?::ТЗ, ведомость объёмов, проект или КМД, если есть, адрес и условия площадки, график. Стоимость зависит от объёма, конструктива и условий площадки.';
    }
}
$escape=static fn($v)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
foreach(explode('||',$raw) as $row){$parts=explode('::',$row,2);if(count($parts)!==2||trim($parts[0])===''||trim($parts[1])==='')continue;
$out.=$modx->parseChunk(($tpl ?? 'FaqBody8'),['question'=>$escape($parts[0]),'answer'=>nl2br($escape($parts[1]),false)],'[+', '+]');}
return $out;
