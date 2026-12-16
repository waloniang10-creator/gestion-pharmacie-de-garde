-- Gestion Pharmacie : schéma PostgreSQL
CREATE TABLE utilisateurs (
 id_utilisateur BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 nom VARCHAR(100) NOT NULL,
 prenom VARCHAR(100) NOT NULL,
 login VARCHAR(80) NOT NULL UNIQUE,
 mot_de_passe VARCHAR(255) NOT NULL,
 role VARCHAR(20) NOT NULL CHECK (role IN ('administrateur','proprietaire','agent')),
 id_pharmacie BIGINT NULL,
 actif BOOLEAN NOT NULL DEFAULT TRUE,
 cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pharmacies (
 id_pharmacie BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 nom VARCHAR(150) NOT NULL,
 adresse VARCHAR(255) NOT NULL,
 telephone VARCHAR(30) NOT NULL,
 id_proprietaire BIGINT NOT NULL REFERENCES utilisateurs(id_utilisateur) ON UPDATE CASCADE ON DELETE RESTRICT,
 cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE utilisateurs
 ADD CONSTRAINT fk_agent_pharmacie FOREIGN KEY (id_pharmacie)
 REFERENCES pharmacies(id_pharmacie) ON UPDATE CASCADE ON DELETE SET NULL;

CREATE TABLE categories (
 id_categorie BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 libelle VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE medicaments (
 id_medicament BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 libelle VARCHAR(150) NOT NULL,
 prix NUMERIC(12,2) NOT NULL CHECK (prix >= 0),
 id_categorie BIGINT NOT NULL REFERENCES categories(id_categorie) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT uq_medicament_categorie UNIQUE(libelle,id_categorie)
);

CREATE TABLE stocks (
 id_pharmacie BIGINT NOT NULL REFERENCES pharmacies(id_pharmacie) ON UPDATE CASCADE ON DELETE CASCADE,
 id_medicament BIGINT NOT NULL REFERENCES medicaments(id_medicament) ON UPDATE CASCADE ON DELETE RESTRICT,
 quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite >= 0),
 mis_a_jour TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(id_pharmacie,id_medicament)
);

CREATE TABLE gardes (
 id_garde BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 date_debut DATE NOT NULL,
 date_fin DATE NOT NULL,
 id_pharmacie BIGINT NOT NULL REFERENCES pharmacies(id_pharmacie) ON UPDATE CASCADE ON DELETE RESTRICT,
 id_administrateur BIGINT NOT NULL REFERENCES utilisateurs(id_utilisateur) ON UPDATE CASCADE ON DELETE RESTRICT,
 CHECK(date_fin >= date_debut),
 UNIQUE(date_debut)
);

CREATE INDEX idx_gardes_periode ON gardes(date_debut,date_fin);
CREATE INDEX idx_pharmacies_nom ON pharmacies(nom);
CREATE INDEX idx_medicaments_categorie ON medicaments(id_categorie);
CREATE INDEX idx_stocks_pharmacie ON stocks(id_pharmacie);

-- Les rôles sont contrôlés dans l'application : id_pharmacie est utilisé pour les agents.
-- Pour chaque pharmacie, le propriétaire est obligatoire (FK NOT NULL).
-- La règle « un propriétaire possède au moins une pharmacie » est contrôlée au niveau applicatif.
