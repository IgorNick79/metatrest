if(http_response_code()===404 || (int)$modx->documentIdentifier===(int)($modx->config['error_page']??-1) || in_array($modx->documentObject['alias']??'', ['sitemap','404'],true))return '<meta name="robots" content="noindex, follow">';
return '';
