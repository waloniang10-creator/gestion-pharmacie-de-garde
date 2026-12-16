<?php
require_once __DIR__ . '/../app/functions.php';
$_SESSION=[];session_regenerate_id(true);flash('Vous êtes déconnecté.');redirect('index.php');
