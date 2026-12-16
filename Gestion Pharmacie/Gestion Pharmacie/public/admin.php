<?php
require_once __DIR__ . '/../app/functions.php';
$u=require_role('administrateur');$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$action=$_POST['action']??'';
 try{
  if($action==='pharmacie'){
   $nom=trim($_POST['nom']??'');$adresse=trim($_POST['adresse']??'');$tel=trim($_POST['telephone']??'');$id=(int)($_POST['id_proprietaire']??0);
   $s=db()->prepare("INSERT INTO pharmacies(nom,adresse,telephone,id_proprietaire) SELECT :n,:a,:t,id_utilisateur FROM utilisateurs WHERE id_utilisateur=:id AND role='proprietaire'");$s->execute(['n'=>$nom,'a'=>$adresse,'t'=>$tel,'id'=>$id]);flash('Pharmacie ajoutée.');
  } elseif($action==='garde'){
   $s=db()->prepare("INSERT INTO gardes(date_debut,date_fin,id_pharmacie,id_administrateur) VALUES(:d1,:d2,:p,:a)");$s->execute(['d1'=>$_POST['date_debut'],'d2'=>$_POST['date_fin'],'p'=>(int)$_POST['id_pharmacie'],'a'=>$u['id_utilisateur']]);flash('Garde publiée.');
  } elseif($action==='utilisateur'){
   $role=$_POST['role']??'';$ph=($_POST['id_pharmacie']??'')!==''?(int)$_POST['id_pharmacie']:null;
   if(!in_array($role,['proprietaire','agent'],true)) throw new RuntimeException('Rôle invalide.');
   if($role==='agent' && !$ph) throw new RuntimeException('Un agent doit être rattaché à une pharmacie.');
   $s=db()->prepare("INSERT INTO utilisateurs(nom,prenom,login,mot_de_passe,role,id_pharmacie) VALUES(:n,:p,:l,:m,:r,:ph)");
   $s->execute(['n'=>trim($_POST['nom']),'p'=>trim($_POST['prenom']),'l'=>trim($_POST['login']),'m'=>password_hash($_POST['mot_de_passe'],PASSWORD_DEFAULT),'r'=>$role,'ph'=>$role==='agent'?$ph:null]);flash('Compte créé.');
  }
 }catch(Throwable $e){$error=$e instanceof PDOException?'Vérifiez les champs : login unique, propriétaire existant et données valides.':$e->getMessage();}
}
$props=db()->query("SELECT id_utilisateur,nom,prenom FROM utilisateurs WHERE role='proprietaire' ORDER BY nom")->fetchAll();
$pharms=db()->query('SELECT id_pharmacie,nom FROM pharmacies ORDER BY nom')->fetchAll();
$users=db()->query("SELECT id_utilisateur,nom,prenom,login,role FROM utilisateurs ORDER BY role,nom")->fetchAll();
layout_start('Espace administrateur');
?>
<h1 class="h2 fw-bold mb-4">Espace administrateur</h1><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<div class="row g-4">
<div class="col-lg-6"><div class="card"><div class="card-header p-3">Ajouter une pharmacie</div><div class="card-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="pharmacie">
<div class="mb-2"><label class="form-label">Nom</label><input class="form-control" name="nom" required></div><div class="mb-2"><label class="form-label">Adresse</label><input class="form-control" name="adresse" required></div><div class="mb-2"><label class="form-label">Téléphone</label><input class="form-control" name="telephone" required></div><div class="mb-3"><label class="form-label">Propriétaire</label><select class="form-select" name="id_proprietaire" required><option value="">Choisir</option><?php foreach($props as $p):?><option value="<?=$p['id_utilisateur']?>"><?=e($p['prenom'].' '.$p['nom'])?></option><?php endforeach;?></select></div><button class="btn btn-primary">Ajouter</button></form></div></div></div>
<div class="col-lg-6"><div class="card"><div class="card-header p-3">Publier une garde</div><div class="card-body"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="garde"><div class="mb-2"><label class="form-label">Pharmacie</label><select class="form-select" name="id_pharmacie" required><?php foreach($pharms as $p):?><option value="<?=$p['id_pharmacie']?>"><?=e($p['nom'])?></option><?php endforeach;?></select></div><div class="mb-2"><label class="form-label">Date de début</label><input class="form-control" type="date" name="date_debut" required></div><div class="mb-3"><label class="form-label">Date de fin</label><input class="form-control" type="date" name="date_fin" required></div><button class="btn btn-primary">Publier</button></form></div></div></div>
<div class="col-12"><div class="card"><div class="card-header p-3">Créer un compte propriétaire ou agent</div><div class="card-body"><form method="post" class="row g-3"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="utilisateur"><div class="col-md-3"><input class="form-control" name="nom" placeholder="Nom" required></div><div class="col-md-3"><input class="form-control" name="prenom" placeholder="Prénom" required></div><div class="col-md-2"><input class="form-control" name="login" placeholder="Login" required></div><div class="col-md-2"><input class="form-control" type="password" name="mot_de_passe" placeholder="Mot de passe" minlength="8" required></div><div class="col-md-2"><select class="form-select" name="role" id="role" onchange="document.getElementById('pharmacie-agent').style.display=this.value==='agent'?'block':'none'"><option value="proprietaire">Propriétaire</option><option value="agent">Agent</option></select></div><div class="col-md-4" id="pharmacie-agent" style="display:none"><select class="form-select" name="id_pharmacie"><option value="">Pharmacie de l'agent</option><?php foreach($pharms as $p):?><option value="<?=$p['id_pharmacie']?>"><?=e($p['nom'])?></option><?php endforeach;?></select></div><div class="col-12"><button class="btn btn-primary">Créer le compte</button></div></form></div></div></div>
<div class="col-12"><div class="card"><div class="card-header p-3">Comptes utilisateurs</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nom</th><th>Login</th><th>Rôle</th></tr></thead><tbody><?php foreach($users as $x):?><tr><td><?=e($x['prenom'].' '.$x['nom'])?></td><td><?=e($x['login'])?></td><td><?=e($x['role'])?></td></tr><?php endforeach;?></tbody></table></div></div></div>
</div><?php layout_end(); ?>
