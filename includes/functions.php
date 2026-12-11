<?php
function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $to): never { header('Location: '.$to); exit; }
function is_logged_in(): bool { return isset($_SESSION['user']); }
function current_user(): array { return $_SESSION['user'] ?? []; }
function require_login(): void { if (!is_logged_in()) { set_flash('error','Please sign in first.'); redirect('login.php'); } }
function require_role(string ...$roles): void { require_login(); if (!in_array(current_user()['role'] ?? '', $roles, true)) { http_response_code(403); exit('403 - Access denied.'); } }
function set_flash(string $type,string $message): void { $_SESSION['flash']=['type'=>$type,'message'=>$message]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void { $t=$_POST['csrf_token']??''; if (!is_string($t)||!hash_equals(csrf_token(),$t)) { http_response_code(419); exit('Invalid form token. Go back and try again.'); } }
function full_name(array $u): string { return trim(($u['first_name']??'').' '.($u['last_name']??'')); }
