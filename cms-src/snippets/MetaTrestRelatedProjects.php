$q=$modx->db->query('SELECT id FROM '.$modx->getFullTableName('site_content')." WHERE alias='all-projects' AND deleted=0");
$parents=$modx->db->makeArray($q);
if(count($parents)!==1)return '';
return $modx->runSnippet('DocLister',[
    'parents'=>(int)$parents[0]['id'],'depth'=>1,'display'=>3,
    'orderBy'=>'menuindex ASC,id ASC','tvList'=>'object_image,project_start_date,project_end_date',
    'prepare'=>'MetaTrestProjectsData','tpl'=>'ProjectsBody'
]);
