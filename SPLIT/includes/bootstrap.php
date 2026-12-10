<?php
declare(strict_types=1);
require_once __DIR__.'/../config/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) { session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']); session_start(); }
$pdo=db();
function e(mixed $v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void { if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(403);exit('Ошибка CSRF-проверки.');} }
function user(): ?array { return $_SESSION['user']??null; }
function logged_in(): bool { return user()!==null; }
function is_admin(): bool { return in_array(user()['role']??'', ['admin','editor'],true); }
function require_login(): void { if(!logged_in()){flash('Для продолжения войдите в аккаунт.','warning');redirect('login.php');} }
function require_admin(): void { if(!is_admin()){http_response_code(403);exit('Доступ запрещён.');} }
function require_superadmin(): void { if((user()['role']??'')!=='admin'){http_response_code(403);exit('Только администратор может выполнить это действие.');} }
function flash(string $m,string $type='success'): void { $_SESSION['flash']=['message'=>$m,'type'=>$type]; }
function redirect(string $to='index.php'): never { header('Location: '.$to); exit; }
function post_string(string $key,int $max=500): string { return mb_substr(trim((string)($_POST[$key]??'')),0,$max); }
function log_event(string $event): void { try{$s=$GLOBALS['pdo']->prepare('INSERT INTO audit_log(user_id,event_text,ip_address) VALUES(?,?,?)');$s->execute([user()['id']??null,mb_substr($event,0,255),$_SERVER['REMOTE_ADDR']??'']);}catch(Throwable $e){} }
