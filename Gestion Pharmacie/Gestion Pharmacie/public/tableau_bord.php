<?php
require_once __DIR__ . '/../app/functions.php';
$u=require_login();
if($u['role']==='administrateur') redirect('admin.php');
if($u['role']==='proprietaire') redirect('proprietaire.php');
if($u['role']==='agent') redirect('agent.php');
http_response_code(403);exit('Rôle inconnu.');
