<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../models/Tienda.php'; require_once __DIR__.'/../models/Titulo.php';
function h(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function db(): PDO { static $db=null; if($db===null)$db=Database::connect(); return $db; }
function redirect(string $to): never { header('Location: '.$to); exit; }
function csrf(): string { if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf']; }
function verifyCsrf(): void { if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(400);exit('Solicitud no válida.');} }
function flash(?string $message=null): ?string { if($message!==null){$_SESSION['flash']=$message;return null;} $m=$_SESSION['flash']??null;unset($_SESSION['flash']);return $m; }
