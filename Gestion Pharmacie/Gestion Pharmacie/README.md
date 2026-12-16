# Gestion Pharmacie — Pharmacies de garde de Diamniadio

Application web PHP 8 + PDO + PostgreSQL conforme à l'énoncé fourni.

## Contenu
- `public/` : pages accessibles depuis le navigateur.
- `app/` : configuration, sécurité, authentification et fonctions communes.
- `database/schema.sql` : création des tables et contraintes PostgreSQL.
- `diagrammes/` : MCD, cas d'utilisation, classes et séquences (SVG + PlantUML).
- `exports/` : exemples de fichiers CSV.
- `powerdesigner/` : voir `diagrammes/IMPORT_POWERDESIGNER.md` et le script SQL à importer.

## Prérequis
- PHP 8.1 ou supérieur avec extensions `pdo` et `pdo_pgsql`.
- PostgreSQL 14 ou supérieur.
- Apache (XAMPP/WAMP avec PHP PostgreSQL activé) ou serveur PHP intégré.
- PowerDesigner (pour ouvrir/reconstruire le modèle conceptuel et le diagramme UML).

## Installation
1. Créer une base PostgreSQL nommée `gestion_pharmacie`.
2. Exécuter `database/schema.sql` dans pgAdmin ou psql.
3. Modifier les paramètres de connexion dans `app/config.php`.
4. Depuis le terminal, se placer dans le dossier du projet puis lancer :
   `php -S localhost:8000 -t public`
5. Ouvrir `http://localhost:8000/`.
6. Créer le premier compte administrateur via `http://localhost:8000/initialiser_admin.php`.
   Cette page n'est disponible que lorsqu'aucun administrateur n'existe. Après création,
   supprimer ou renommer `public/initialiser_admin.php`.

## Comptes et rôles
- Administrateur : ajoute les pharmacies et publie les gardes.
- Propriétaire : ajoute les médicaments au stock de sa pharmacie.
- Agent : consulte le stock de sa pharmacie.
- Visiteur : consulte librement les pharmacies et la garde de la semaine.

L'administrateur crée les comptes propriétaires et agents depuis le tableau de bord.
Le propriétaire est associé à sa pharmacie au moment de la création de celle-ci.
Un agent est rattaché à une seule pharmacie.

## Import dans PowerDesigner
Le fichier `database/schema.sql` est le script physique PostgreSQL. Dans PowerDesigner,
utiliser **File > Reverse Engineer > Database** (ou l'assistant équivalent selon la version),
choisir PostgreSQL, puis importer le script SQL ou se connecter à la base `gestion_pharmacie`.
Le modèle conceptuel (MCD) et les associations sont documentés dans
`diagrammes/MCD.svg` et `diagrammes/MCD.puml`. Les fichiers `.puml` sont des sources
PlantUML complémentaires, pas des fichiers natifs PowerDesigner.
Le format natif `.cdm` dépend de la version de PowerDesigner et doit être enregistré
depuis PowerDesigner après import/reconstruction. Aucun fichier natif PowerDesigner
n'est présenté ici comme ayant été créé par l'application.

## Règles métier couvertes
- Consultation publique sans compte.
- Tous les comptes sont dans `utilisateurs`, différenciés par `role`.
- Une pharmacie a un seul propriétaire ; un propriétaire peut avoir plusieurs pharmacies.
- Un agent est rattaché à une seule pharmacie ; une pharmacie peut avoir plusieurs agents.
- Une garde référence une pharmacie, une période et l'administrateur qui l'a publiée.
- Un médicament appartient à une catégorie.
- Le stock est porté par le couple pharmacie/médicament et contient une quantité.
- La vente au comptoir, les achats fournisseurs et le rangement physique ne sont pas modélisés.

## Sécurité / mise en production
Les mots de passe sont stockés avec `password_hash`, les connexions utilisent PDO et les
requêtes préparées, les sorties HTML sont échappées et les formulaires POST vérifient un jeton CSRF.
Avant une mise en production : activer HTTPS, configurer des mots de passe robustes,
protéger le fichier de configuration et supprimer la page d'initialisation administrateur.
