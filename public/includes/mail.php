<?php
/** Mail transport for do_action.php. Settings are read from ClientSettings on each send. */
function metatrestSendMail(string $text,string $replyTo='',?array $attachment=null,string $senderName=''):bool {
 define('MODX_API_MODE',true);
 define('MODX_BASE_PATH',dirname(__DIR__).'/');
 define('MODX_BASE_URL','/');
 define('MODX_SITE_URL','https://metatrest.local/');
 global $modx, $dbase, $database_user, $database_password, $database_connection_charset, $database_server, $database_type, $table_prefix, $database_connection_method;
 require_once MODX_BASE_PATH.'index.php';
 global $modx;
 $settings=[];
 $query=$modx->db->query('SELECT setting_name,setting_value FROM '.$modx->getFullTableName('system_settings')." WHERE setting_name REGEXP '(^|_)(recipient|smtp_host|smtp_port|smtp_login|smtp_password)$'");
 while($row=$modx->db->getRow($query))foreach(['recipient','smtp_host','smtp_port','smtp_login','smtp_password'] as $key)if($row['setting_name']===$key||str_ends_with($row['setting_name'],'_'.$key))$settings[$key]=$row['setting_value'];
 require_once MODX_MANAGER_PATH.'includes/extenders/modxmailer.class.inc.php';
 try {
  $mail=new \PHPMailer\PHPMailer\PHPMailer(true);$mail->CharSet='UTF-8';$mail->SMTPDebug=0;$mail->Timeout=15;
  $host=trim($settings['smtp_host']??'');$login=trim($settings['smtp_login']??'');
  if($host!==''){
   $port=(int)($settings['smtp_port']??587);if($port<1||$port>65535){error_log('MetaTrest: invalid SMTP port');return false;}
   $mail->isSMTP();$mail->Host=$host;$mail->Port=$port;$mail->SMTPAuth=true;$mail->Username=$login;$mail->Password=$settings['smtp_password']??'';
   $mail->SMTPSecure=$port===465?'ssl':'tls';
  }else $mail->isMail();
  $from=filter_var($login,FILTER_VALIDATE_EMAIL)?$login:'no-reply@metatrest.ru';
  $recipient=trim($settings['recipient']??'inikanorov@gmail.com');if(!filter_var($recipient,FILTER_VALIDATE_EMAIL)){error_log('MetaTrest: invalid recipient');return false;}
  $mail->setFrom($from,'МетаТрест');$mail->addAddress($recipient);
  if($replyTo!=='')$mail->addReplyTo($replyTo);
  $senderName=trim(preg_replace('/[\r\n]+/u',' ',strip_tags($senderName)));
  $mail->Subject='Заявка на расчёт с сайта МетаТрест'.($senderName!==''?' ('.mb_substr($senderName,0,100).')':'');
  $escape=static fn($value)=>htmlspecialchars(strip_tags((string)$value),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
  $html='';
  foreach(preg_split('/\R/u',$text) as $line){
   if(trim($line)==='')continue;
   $parts=explode(': ',$line,2);
   $html.=count($parts)===2?'<p><b>'.$escape($parts[0]).'</b> : '.$escape($parts[1]).'</p>':'<p>'.$escape($line).'</p>';
  }
  $mail->Body='<!doctype html><html lang="ru"><head><meta charset="UTF-8"></head><body>'.$html.'</body></html>';
  $mail->AltBody=$text;$mail->isHTML(true);
  if($attachment)$mail->addAttachment($attachment['path'],$attachment['name']);
  return $mail->send();
 }catch(Throwable $e){error_log('MetaTrest mail error: '.preg_replace('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+/', '[email]', ($mail->ErrorInfo ?: $e->getMessage())));return false;}
}
