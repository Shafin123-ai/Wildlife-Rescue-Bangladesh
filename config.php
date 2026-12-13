<?php
declare(strict_types=1);
function db():PDO{static $pdo=null;if(!$pdo){$h=getenv('WILDLIFE_DB_HOST')?:'127.0.0.1';$n=getenv('WILDLIFE_DB_NAME')?:'wildlife_rescue';$u=getenv('WILDLIFE_DB_USER')?:'root';$p=getenv('WILDLIFE_DB_PASSWORD')?:'';$pdo=new PDO("mysql:host=$h;dbname=$n;charset=utf8mb4",$u,$p,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}return $pdo;}
function e($s):string{return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function token():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function check_token():void{if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(403);exit('Invalid request token');}}
