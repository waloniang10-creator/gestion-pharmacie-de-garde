<?php
require_once __DIR__ . '/../app/functions.php';
$garde = db()->query("SELECT g.date_debut,g.date_fin,p.nom,p.adresse,p.telephone,u.nom AS nom_proprio,u.prenom AS prenom_proprio
 FROM gardes g JOIN pharmacies p ON p.id_pharmacie=g.id_pharmacie
 JOIN utilisateurs u ON u.id_utilisateur=p.id_proprietaire
 WHERE CURRENT_DATE BETWEEN g.date_debut AND g.date_fin ORDER BY g.date_debut DESC LIMIT 1")->fetch();
$pharmacies = db()->query('SELECT COUNT(*) FROM pharmacies')->fetchColumn();
layout_start('Accueil');
?>
<section class="hero mb-4"><span class="badge rounded-pill mb-3">Diamniadio · Service public</span><h1 class="fw-bold">Trouvez votre pharmacie de garde.</h1><p class="lead mb-4">Consultez gratuitement la pharmacie ouverte cette semaine et localisez les pharmacies de la commune.</p><a class="btn btn-light btn-lg" href="pharmacies.php">Voir les pharmacies</a></section>
<div class="row g-4">
<div class="col-lg-8"><div class="card h-100"><div class="card-header p-4">✚ Pharmacie de garde actuellement</div><div class="card-body p-4">
<?php if($garde): ?><h2 class="text-pharma"><?=e($garde['nom'])?></h2><p>📍 <?=e($garde['adresse'])?></p><p>☎ <?=e($garde['telephone'])?></p><p>Propriétaire : <?=e($garde['prenom_proprio'].' '.$garde['nom_proprio'])?></p><span class="badge text-bg-success">Du <?=e($garde['date_debut'])?> au <?=e($garde['date_fin'])?></span>
<?php else: ?><div class="alert alert-warning mb-0">Aucune garde n'est publiée pour la date d'aujourd'hui. Merci de réessayer ultérieurement.</div><?php endif; ?>
</div></div></div>
<div class="col-lg-4"><div class="card h-100"><div class="card-body p-4"><div class="stat mb-3"><div class="text-secondary">Pharmacies référencées</div><div class="display-5 fw-bold"><?= (int)$pharmacies ?></div></div><p class="mb-0">La consultation est libre, sans création de compte.</p></div></div></div>
</div>
<?php layout_end(); ?>
