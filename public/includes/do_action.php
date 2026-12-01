<?php
// Same-origin form endpoint. PHP mail() uses the server's configured sendmail.
declare(strict_types=1);
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_secure'=>(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off')]);
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
function reply(int $status,string $message):never {http_response_code($status);echo json_encode(['ok'=>$status===200,'message'=>$message],JSON_UNESCAPED_UNICODE);exit;}
if($_SERVER['REQUEST_METHOD']==='GET'){$_SESSION['estimate_token']??=bin2hex(random_bytes(32));echo json_encode(['token'=>$_SESSION['estimate_token']]);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST')reply(405,'Метод не поддерживается.');
if(empty($_SESSION['estimate_token'])||!is_string($_POST['token']??null)||!hash_equals($_SESSION['estimate_token']??'',$_POST['token']))reply(403,'Обновите страницу и повторите отправку.');
if(!empty($_POST['website']))reply(200,'Заявка принята.');
if(time()-($_SESSION['estimate_last']??0)<30)reply(429,'Подождите 30 секунд перед повторной отправкой.');
function field(string $name,int $max=2000):string {$v=$_POST[$name]??'';if(!is_string($v)||strlen($v)>$max)reply(422,'Проверьте заполнение полей.');return trim(strip_tags($v));}
$name=field('name',200);$tel=field('tel',100);$email=field('email',254);$company=field('organization',300);
if($name===''||strlen(preg_replace('/\D/','',$tel))<7||empty($_POST['consent']))reply(422,'Укажите имя, телефон и согласие на обработку данных.');
if($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL))reply(422,'Проверьте Email.');
$text="Организация: $company\nИмя: $name\nТелефон: $tel\nEmail: $email\n";
foreach(['object'=>'Объект','work'=>'Вид работ','comment'=>'Комментарий'] as $key=>$label)$text.=$label.': '.field($key)."\n";
$ip=$_SERVER['REMOTE_ADDR']??'';
$when=(new DateTimeImmutable('now',new DateTimeZone('Europe/Moscow')))->format('d.m.Y H:i:s').' (Москва, UTC+3)';
$page=field('page_url',2000);$pageTitle=field('page_title',500);
$parts=parse_url($page);$requestHost=explode(':',$_SERVER['HTTP_HOST']??'')[0];
if(!$parts||!in_array($parts['scheme']??'',['http','https'],true)||strcasecmp($parts['host']??'',$requestHost)!==0){
 $page=$_SERVER['HTTP_REFERER']??'';
 $parts=parse_url($page);
 if(!$parts||strcasecmp($parts['host']??'',$requestHost)!==0)$page='Не определена';
}
$text.="IP: $ip\nДата и время: $when\nСтраница: $page\nНазвание страницы: $pageTitle\n";
$boundary='mt'.bin2hex(random_bytes(16));$headers=['From: MetaTrest <no-reply@metatrest.ru>','MIME-Version: 1.0','Content-Type: multipart/mixed; boundary="'.$boundary.'"'];
if($email!=='')$headers[]='Reply-To: '.$email;
$body="--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($text));
$f=$_FILES['attachment']??null;
if($f&&($f['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
 if(!is_int($f['error'])||$f['error']!==UPLOAD_ERR_OK||$f['size']>20*1024*1024||!is_uploaded_file($f['tmp_name']))reply(422,'Не удалось принять файл. Лимит — 20 МБ.');
 $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
 $allowed=['pdf'=>['application/pdf'],'zip'=>['application/zip','application/x-zip-compressed'],'doc'=>['application/msword','application/x-ole-storage','application/CDFV2'],'xls'=>['application/vnd.ms-excel','application/x-ole-storage','application/CDFV2'],'docx'=>['application/zip','application/vnd.openxmlformats-officedocument.wordprocessingml.document'],'xlsx'=>['application/zip','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']];
 if(!isset($allowed[$ext])||!in_array($mime,$allowed[$ext],true))reply(422,'Допустимы PDF, DOC, DOCX, XLS, XLSX и ZIP.');
 $filename='attachment.'.$ext;$body.="--$boundary\r\nContent-Type: $mime\r\nContent-Disposition: attachment; filename=\"$filename\"\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode(file_get_contents($f['tmp_name'])));
}
$body.="--$boundary--\r\n";$_SESSION['estimate_last']=time();
session_write_close();
require_once __DIR__.'/mail.php';
$sent=metatrestSendMail($text,$email,isset($filename)?['path'=>$f['tmp_name'],'name'=>$filename]:null,$name);
if(!$sent)reply(503,'Почта временно недоступна. Свяжитесь с нами по телефону.');
reply(200,'Спасибо! Заявка отправлена.');
