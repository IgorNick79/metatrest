
$v=$modx->getTemplateVarOutput(['partners_items'],$modx->documentIdentifier);$cards=[];$e=static fn($s)=>str_replace(['[',']','`'],['&#91;','&#93;','&#96;'],htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'));
$logoPath = static function ($value) {
    $path = trim($value);
    if (str_starts_with($path, 'assets/')) $path = '/'.$path;
    if (!preg_match('~^/assets/images/partners/[a-zA-Z0-9_./% ()-]+$~D', $path)
        || str_contains(rawurldecode($path), '..')
        || !is_file(MODX_BASE_PATH.ltrim($path, '/'))) return '';
    return $path;
};
foreach (explode('||', $v['partners_items'] ?? '') as $row) {
    // Keep the original three column positions for existing ManagerManager rows.
    [$base, $url, $name, $hover] = array_pad(explode('::', $row, 4), 4, '');
    $base = $logoPath($base);
    if (!$base) continue;
    $hover = $logoPath($hover);
    $url = trim($url);
    $class = 'partner-tile grid';
    $image = '<img src="'.$e($base).'" alt="'.$e(trim($name)).'" loading="lazy">';
    if ($hover && $hover !== $base) {
        $class .= ' partner-tile-swap';
        $image .= '<img class="partner-color" src="'.$e($hover).'" alt="" loading="lazy">';
    }
    $valid = preg_match('~^https?://~i', $url) && filter_var($url, FILTER_VALIDATE_URL);
    $local = str_starts_with($url, '/') && !str_starts_with($url, '//');
    $cards[] = ($valid || $local)
        ? '<a class="'.$class.'" target="_blank" rel="noopener noreferrer" href="'.$e($url).'">'.$image.'</a>'
        : '<span class="'.$class.'">'.$image.'</span>';
}
if (!$cards) return '';
$rows = [[], []];
foreach ($cards as $index => $card) $rows[$index % 2][] = $card;
if (!$rows[1]) $rows[1] = $rows[0];
return '<div class="partners-panel flex flex-column align-center justify-center" role="group" aria-label="Партнёры и клиенты"><div class="partners-row flex justify-center">'.implode('', $rows[0]).'</div><div class="partners-row flex justify-center partners-row-offset">'.implode('', $rows[1]).'</div></div>';