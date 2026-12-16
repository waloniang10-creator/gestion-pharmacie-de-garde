<?php
require_once __DIR__ . '/../app/functions.php';
$u=require_role('proprietaire');$error='';
$ph=db()->prepare('SELECT id_pharmacie,nom FROM pharmacies WHERE id_proprietaire=:id ORDER BY nom');$ph->execute(['id'=>$u['id_utilisateur']]);$pharms=$ph->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();try{
 $idp=(int)$_POST['id_pharmacie'];$valid=array_column($pharms,'id_pharmacie');if(!in_array($idp,$valid,true))throw new RuntimeException('Cette pharmacie ne vous appartient pas.');
 $lib=trim($_POST['libelle']);$prix=(float)$_POST['prix'];$cat=trim($_POST['categorie']);$q=(int)$_POST['quantite'];
 if($prix<0||$q<0||$lib===''||$cat==='')throw new RuntimeException('Données invalides.');
 $pdo=db();$pdo->beginTransaction();
 $s=$pdo->prepare('INSERT INTO categories(libelle) VALUES(:l) ON CONFLICT(libelle) DO UPDATE SET libelle=EXCLUDED.libelle RETURNING id_categorie');$s->execute(['l'=>$cat]);$cid=(int)$s->fetchColumn();
 $s=$pdo->prepare('INSERT INTO medicaments(libelle,prix,id_categorie) VALUES(:l,:p,:c) ON CONFLICT(libelle,id_categorie) DO UPDATE SET prix=EXCLUDED.prix RETURNING id_medicament');$s->execute(['l'=>$lib,'p'=>$prix,'c'=>$cid]);$mid=(int)$s->fetchColumn();
 $s=$pdo->prepare('INSERT INTO stocks(id_pharmacie,id_medicament,quantite) VALUES(:p,:m,:q) ON CONFLICT(id_pharmacie,id_medicament) DO UPDATE SET quantite=stocks.quantite+EXCLUDED.quantite,mis_a_jour=NOW()');$s->execute(['p'=>$idp,'m'=>$mid,'q'=>$q]);$pdo->commit();flash('Médicament enregistré et stock mis à jour.');redirect('proprietaire.php');
 }catch(Throwable $e){if(db()->inTransaction())db()->rollBack();$error=$e instanceof PDOException?'Erreur de base de données : vérifiez les informations.':$e->getMessage();}}
$s=db()->prepare("SELECT p.nom,c.libelle AS categorie,m.libelle,m.prix,st.quantite FROM stocks st JOIN pharmacies p ON p.id_pharmacie=st.id_pharmacie JOIN medicaments m ON m.id_medicament=st.id_medicament JOIN categories c ON c.id_categorie=m.id_categorie WHERE p.id_proprietaire=:id ORDER BY p.nom,c.libelle,m.libelle");$s->execute(['id'=>$u['id_utilisateur']]);$rows=$s->fetchAll();
layout_start('Espace propriétaire');
?>
<h1 class="h2 fw-bold mb-4">Espace propriétaire</h1><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<?php if(!$pharms):?><div class="alert alert-warning">Aucune pharmacie ne vous est encore attribuée. Contactez l'administrateur.</div><?php else:?>
<div class="card mb-4"><div class="card-header p-3">Ajouter des médicaments au stock</div><div class="card-body"><form method="post" class="row g-3"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="col-md-3"><label class="form-label">Pharmacie</label><select class="form-select" name="id_pharmacie"><?php foreach($pharms as $p):?><option value="<?=$p['id_pharmacie']?>"><?=e($p['nom'])?></option><?php endforeach;?></select></div><div class="col-md-3"><label class="form-label">Médicament</label><input class="form-control" name="libelle" required></div><div class="col-md-2"><label class="form-label">Catégorie</label><input class="form-control" name="categorie" required placeholder="Ex. Antibiotique"></div><div class="col-md-2"><label class="form-label">Prix (FCFA)</label><input class="form-control" type="number" min="0" step="1" name="prix" required></div><div class="col-md-2"><label class="form-label">Quantité ajoutée</label><input class="form-control" type="number" min="0" name="quantite" required></div><div class="col-12"><button class="btn btn-primary">Enregistrer le médicament</button></div></form></div></div>
<?php endif;?>
<div class="card"><div class="card-header p-3">Stock de mes pharmacies</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Pharmacie</th><th>Médicament</th><th>Catégorie</th><th>Prix</th><th>Quantité</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['nom'])?></td><td><?=e($r['libelle'])?></td><td><?=e($r['categorie'])?></td><td><?=number_format((float)$r['prix'],0,',',' ')?> FCFA</td><td><strong><?= (int)$r['quantite']?></strong></td></tr><?php endforeach;?></tbody></table></div></div>
<?php layout_end(); ?>
