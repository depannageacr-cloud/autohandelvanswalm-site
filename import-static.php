<?php
// One-time import of fixed public static resources. No caller-supplied filenames or URLs.
header('Content-Type: application/json');
$files=json_decode(file_get_contents(__DIR__.'/public-assets.json'),true);
$done=0;$failed=[];$start=microtime(true);
foreach($files as $name=>[$url,$hash]){
 if(!preg_match('/^[a-f0-9]{20}\.(?:webp|jpe?g|png|woff2|svg|ico)$/D',$name))exit;
 $path=__DIR__.'/assets/'.$name;
 if(is_file($path)&&hash_file('sha256',$path)===$hash)continue;
 if($done+count($failed)>=10||microtime(true)-$start>14)break;
 $c=curl_init($url);
 curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_TIMEOUT=>6,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS]);
 $data=curl_exec($c);
 if(curl_getinfo($c,CURLINFO_RESPONSE_CODE)!==200||!is_string($data)||hash('sha256',$data)!==$hash){$failed[]=[$name,curl_errno($c),curl_getinfo($c,CURLINFO_RESPONSE_CODE)];continue;}
 if(file_put_contents($path,$data,LOCK_EX)===strlen($data))$done++;else $failed[]=[$name,'write'];
}
echo json_encode([$done,$failed]);
