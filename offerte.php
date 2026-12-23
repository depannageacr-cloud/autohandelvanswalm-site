<?php
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
function reply($status,$msg){
 http_response_code($status);
 echo '<!doctype html><html lang="nl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Voertuigaanvraag - Is uw wagen te koop?</title><main style="font:19px/1.5 system-ui;max-width:35em;margin:10vh auto;padding:24px"><h1>Is uw wagen te koop?</h1><p>'.$msg.'</p><a href="tel:+32466150919">0466 15 09 19</a> · <a href="mailto:wejdipetim@hotmail.com">wejdipetim@hotmail.com</a><p><a href="/contact/">Terug naar contact</a></p></main></html>';
 exit;
}
if ($_SERVER['REQUEST_METHOD']!=='POST') reply(405,'Gebruik het offerteformulier.');
function field($k){return isset($_POST[$k])&&is_string($_POST[$k])?trim($_POST[$k]):'';}
$n=field('ShortText');$e=field('Email');$p=field('Phone');
if(field('website')!==''||!preg_match('/^[^\x00-\x1f]{1,120}$/uD',$n)||!filter_var($e,FILTER_VALIDATE_EMAIL)||strlen($e)>254||!preg_match('/^[0-9+(). -]{6,32}$/D',$p)) reply(400,'Controleer je naam, telefoonnummer en e-mailadres.');
session_start();
if(time()-($_SESSION['sent']??0)<60) reply(429,'Wacht een minuut voor een nieuwe aanvraag.');
$extra='';foreach(['Model','Bouwjaar','Kilometerstand','Richtprijs','Bericht'] as $k){$extra.="\n".$k.': '.substr(field($k),0,3500);}
$ok=function_exists('mail') && mail('wejdipetim@hotmail.com','Voertuigaanvraag - Is uw wagen te koop?',"Naam: $n\nE-mail: $e\nTelefoon: $p$extra","From: Is uw wagen te koop? <offerte@autohandelvanswalm.be>\r\nReply-To: $e\r\nContent-Type: text/plain; charset=UTF-8");
if(!$ok) reply(503,'Verzenden is mislukt. Bel ons of stuur je aanvraag per e-mail.');
$_SESSION['sent']=time();
reply(200,'Bedankt. Je aanvraag is aangeboden aan de mailserver.');
