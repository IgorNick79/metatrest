$html = $modx->runSnippet('DLCrumbs', [
    'showCurrent'=>1, 'hideMain'=>0, 'minDocs'=>1, 'ignoreEmpty'=>1,
    'tpl'=>'CrumbLink', 'tplCurrent'=>'CrumbCurrent', 'ownerTpl'=>'CrumbOuter',
    'prepare'=>'MetaTrestCrumb'
]);
if (!is_string($html) || trim($html)==='') return $html;
$dom = new DOMDocument();
$previous = libxml_use_internal_errors(true);
try { $dom->loadHTML('<?xml encoding="UTF-8">'.$html); }
finally { libxml_clear_errors(); libxml_use_internal_errors($previous); }
$xpath = new DOMXPath($dom);
$items = [];
$base = rtrim($modx->config['site_url'], '/');
foreach ($xpath->query('//nav//ol/li') as $li) {
    $name = trim(html_entity_decode($li->textContent, ENT_QUOTES|ENT_HTML5, 'UTF-8'));
    if ($name==='') continue;
    $links = $li->getElementsByTagName('a');
    $url = $links->length ? $links->item(0)->getAttribute('href') : $modx->makeUrl($modx->documentIdentifier, '', '', 'full');
    if (str_starts_with($url, '//')) $url = (parse_url($base, PHP_URL_SCHEME) ?: 'https').':'.$url;
    elseif (!preg_match('~^https?://~i', $url)) $url = $base.'/'.ltrim($url, '/');
    $items[] = ['@type'=>'ListItem', 'position'=>count($items)+1, 'name'=>$name, 'item'=>$url];
}
if (count($items)<2) return $html;
$json = json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$items], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR);
return $html.'<script type="application/ld+json">'.$json.'</script>';
