<?php
require_once __DIR__ . '/../app/auth.php';
if(current_user()) redirect('tableau_bord.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$login=trim($_POST['login']??'');$pass=$_POST['mot_de_passe']??'';
 if(login_user($login,$pass)) redirect('tableau_bord.php'); $error='Identifiants incorrects ou compte désactivé.';}
layout_start('Connexion');
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5"><div class="card"><div class="card-body p-4 p-lg-5"><h1 class="h3 fw-bold mb-2">Connexion</h1><p class="text-secondary">Accès réservé aux administrateurs, propriétaires et agents.</p>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="mb-3"><label class="form-label">Login</label><input class="form-control" name="login" required></div><div class="mb-4"><label class="form-label">Mot de passe</label><input type="password" class="form-control" name="mot_de_passe" required></div><button class="btn btn-primary w-100">Se connecter</button></form></div></div></div></div>
<?php layout_end(); ?>
