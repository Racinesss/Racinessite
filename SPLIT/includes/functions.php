<?php
function page_start(string $title): void { global $pageTitle; $pageTitle=$title; require __DIR__.'/header.php'; }
function page_end(): void { require __DIR__.'/footer.php'; }
function setting(string $key,string $fallback=''): string { global $pdo; try{$s=$pdo->prepare('SELECT setting_value FROM settings WHERE setting_key=?');$s->execute([$key]);return (string)($s->fetchColumn()?:$fallback);}catch(Throwable $e){return $fallback;} }
