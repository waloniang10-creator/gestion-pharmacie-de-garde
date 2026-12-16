# Importer le modèle dans SAP PowerDesigner

Le projet contient le MCD documenté (`MCD.svg` et `MCD.puml`) et le schéma PostgreSQL
(`../database/schema.sql`). Le format natif PowerDesigner `.cdm` est généré et sauvegardé
par PowerDesigner lui-même selon sa version ; il n'est pas remplacé par un faux fichier.

## Obtenir le modèle physique
1. Ouvrir SAP PowerDesigner.
2. Choisir **File > Reverse Engineer > Database** (le libellé varie selon la version).
3. Sélectionner PostgreSQL et importer `database/schema.sql`, ou se connecter à la base.
4. Vérifier les tables `UTILISATEURS`, `PHARMACIES`, `CATEGORIES`, `MEDICAMENTS`, `STOCKS`, `GARDES`.
5. Enregistrer le modèle physique `.pdm`.

## Construire le MCD (Merise)
1. Créer un nouveau **Conceptual Data Model**.
2. Ajouter les entités et identifiants décrits dans `MCD.puml`.
3. Ajouter les associations et cardinalités décrites dans `MCD.svg`.
4. Enregistrer le modèle en `.cdm`.

Les diagrammes UML sont fournis en PlantUML et SVG pour consultation et reconstruction.
