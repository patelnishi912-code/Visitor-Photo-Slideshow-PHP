<?php
require_once __DIR__.'/../config/db.php';
function e(?string $s):string{return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function go(string $p):never{header('Location: '.$p);exit;}
function csrf():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function check_csrf():void{if(!hash_equals($_SESSION['csrf']??'',(string)($_POST['csrf']??''))){http_response_code(419);exit('Session expired. Refresh and try again.');}}
function flash(string $m,string $t='success'):void{$_SESSION['flash']=['m'=>$m,'t'=>$t];}
function visitor_guard():void{if(empty($_SESSION['visitor_id']))go('../index.php');}
function admin_guard():void{if(empty($_SESSION['admin_id']))go('login.php');}
function visitor():array{$s=db()->prepare('SELECT * FROM visitors WHERE id=?');$s->execute([$_SESSION['visitor_id']??0]);return $s->fetch()?:[];}
