<?php
require_once __DIR__ . '/../app/functions.php';
$count=(int)db()->query("SELECT COUNT(*) FROM utilisateurs WHERE role='administrateur'")->fetchColumn();
$error='';
if($count>0){layout_start('Initialisation');echo '<div class="alert alert-warning">Un administrateur existe déjà. Supprimez ce fichier du serveur.</div>';layout_end();exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$nom=trim($_POST['nom']??'');$prenom=trim($_POST['prenom']??'');$login=trim($_POST['login']??'');$pass=$_POST['mot_de_passe']??'';
 if($nom&&$prenom&&$login&&strlen($pass)>=8){try{$s=db()->prepare("INSERT INTO utilisateurs(nom,prenom,login,mot_de_passe,role) VALUES(:n,:p,:l,:m,'administrateur')");$s->execute(['n'=>$nom,'p'=>$prenom,'l'=>$login,'m'=>password_hash($pass,PASSWORD_DEFAULT)]);flash('Administrateur créé. Connectez-vous.');redirect('connexion.php');}catch(PDOException $e){$error='Login déjà utilisé ou erreur de base de données.';}}
 else $error='Remplissez tous les champs et choisissez un mot de passe de 8 caractères minimum.';}
layout_start('Créer le premier administrateur');
?>
<div class="row justify-content-center"><div class="col-md-7"><div class="card"><div class="card-body p-4"><h1 class="h3">Créer le premier administrateur</h1><div class="alert alert-warning">Cette page est réservée à l'installation. Supprimez-la après création du compte.</div><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><?php foreach(['nom'=>'Nom','prenom'=>'Prénom','login'=>'Login'] as $k=>$v):?><div class="mb-3"><label class="form-label"><?=$v?></label><input class="form-control" name="<?=$k?>" required></div><?php endforeach;?><div class="mb-3"><label class="form-label">Mot de passe (8 caractères minimum)</label><input type="password" class="form-control" name="mot_de_passe" minlength="8" required></div><button class="btn btn-primary">Créer l'administrateur</button></form></div></div></div></div>
<?php layout_end(); ?>
