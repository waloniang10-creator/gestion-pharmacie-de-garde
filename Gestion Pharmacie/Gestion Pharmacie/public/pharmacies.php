<?php
require_once __DIR__ . '/../app/functions.php';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT p.id_pharmacie,p.nom,p.adresse,p.telephone,u.nom AS nom_proprio,u.prenom AS prenom_proprio
 FROM pharmacies p JOIN utilisateurs u ON u.id_utilisateur=p.id_proprietaire";
$params=[];
if($q!==''){ $sql.=" WHERE p.nom ILIKE :q OR p.adresse ILIKE :q OR u.nom ILIKE :q OR u.prenom ILIKE :q"; $params['q']='%'.$q.'%'; }
$sql.=" ORDER BY p.nom";
$stmt=db()->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
layout_start('Liste des pharmacies');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h2 fw-bold">Pharmacies de Diamniadio</h1><p class="text-secondary mb-0">Rechercher une pharmacie, son adresse ou son propriétaire.</p></div></div>
<form class="card card-body mb-4" method="get"><div class="input-group"><input class="form-control" name="q" value="<?=e($q)?>" placeholder="Nom, adresse, propriétaire..."><button class="btn btn-primary">Rechercher</button></div></form>
<div class="row g-3"><?php foreach($rows as $p): ?><div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body"><h5 class="text-pharma"><?=e($p['nom'])?></h5><p class="mb-1">📍 <?=e($p['adresse'])?></p><p class="mb-1">☎ <?=e($p['telephone'])?></p><small class="text-secondary">Propriétaire : <?=e($p['prenom_proprio'].' '.$p['nom_proprio'])?></small></div></div></div><?php endforeach; ?></div>
<?php if(!$rows): ?><div class="alert alert-info">Aucune pharmacie trouvée.</div><?php endif; ?>
<?php layout_end(); ?>
