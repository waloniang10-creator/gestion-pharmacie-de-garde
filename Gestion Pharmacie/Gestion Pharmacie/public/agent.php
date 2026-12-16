<?php
require_once __DIR__ . '/../app/functions.php';
$u=require_role('agent');
$s=db()->prepare("SELECT p.nom AS pharmacie,c.libelle AS categorie,m.libelle,m.prix,st.quantite FROM stocks st JOIN pharmacies p ON p.id_pharmacie=st.id_pharmacie JOIN medicaments m ON m.id_medicament=st.id_medicament JOIN categories c ON c.id_categorie=m.id_categorie WHERE p.id_pharmacie=:id ORDER BY c.libelle,m.libelle");$s->execute(['id'=>$u['id_pharmacie']]);$rows=$s->fetchAll();
$g=db()->prepare("SELECT p.nom,g.date_debut,g.date_fin FROM gardes g JOIN pharmacies p ON p.id_pharmacie=g.id_pharmacie WHERE CURRENT_DATE BETWEEN g.date_debut AND g.date_fin ORDER BY g.date_debut DESC LIMIT 1");$g->execute();$garde=$g->fetch();
layout_start('Espace agent');
?>
<h1 class="h2 fw-bold mb-4">Espace agent</h1><?php if($garde):?><div class="alert alert-success">Pharmacie de garde : <strong><?=e($garde['nom'])?></strong> (<?=e($garde['date_debut'])?> au <?=e($garde['date_fin'])?>).</div><?php endif;?>
<div class="card"><div class="card-header p-3">Stock de ma pharmacie</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Médicament</th><th>Catégorie</th><th>Prix</th><th>Quantité disponible</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['libelle'])?></td><td><?=e($r['categorie'])?></td><td><?=number_format((float)$r['prix'],0,',',' ')?> FCFA</td><td><?= (int)$r['quantite']?></td></tr><?php endforeach;?></tbody></table></div></div>
<?php layout_end(); ?>
