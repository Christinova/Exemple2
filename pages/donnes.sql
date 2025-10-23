-- Création de la base de donnees
CREATE DATABASE IF NOT EXISTS donnees;
USE donnees;


CREATE TABLE Tableau1 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    indicateur VARCHAR(100) NOT NULL,
    annee_2023 DECIMAL(15,2),
    annee_2024 DECIMAL(15,2),
    annee_2025 DECIMAL(15,2)
);


CREATE TABLE Tableau2 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    secteur VARCHAR(50),
    sous_secteur VARCHAR(100),
    variation_2024 DECIMAL(5,2),
    variation_2025 DECIMAL(5,2)
);


-- Création de la table
CREATE TABLE Tableau3 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nature_impot VARCHAR(150) NOT NULL,
    lfr_2024 DECIMAL(10,2),
    lfr_2025 DECIMAL(10,2)
);



CREATE TABLE Tableau4 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nature_droit_tax VARCHAR(100) NOT NULL,
    lfr_2024 DECIMAL(10,2),
    lf_2025 DECIMAL(10,2)
);

CREATE TABLE Tableau5 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nature_recette VARCHAR(100) NOT NULL,
    lfr_2024 DECIMAL(10,2),
    lf_2025 DECIMAL(10,2)
);

CREATE TABLE Tableau6 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_don VARCHAR(50) NOT NULL,
    lf_2024 DECIMAL(10,2),
    lf_2025 DECIMAL(10,2)
);

CREATE TABLE Tableau7 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rubrique VARCHAR(100) NOT NULL,
    lfr_2024 DECIMAL(10,2),
    lf_2025 DECIMAL(10,2)
);
use donnees;
-- Création de la table Tableau8
CREATE TABLE Tableau8 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    lfr_2024 DECIMAL(10,1),
    lf_2025 DECIMAL(10,1),
    ecart DECIMAL(10,1)
);
-- Création de la table Tableau8_2
CREATE TABLE Tableau8_2 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    poste_budgetaire VARCHAR(100) NOT NULL,
    montant_2025 DECIMAL(10,0)
);


CREATE TABLE Tableau9 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie VARCHAR(50),
    annee2024 DECIMAL(10,1),
    annee2025 DECIMAL(10,1),
    ecart DECIMAL(10,1)
);
-- Création de la table Tableau10
CREATE TABLE Tableau10 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution_ministère VARCHAR(100) NOT NULL,
    lfr_2024 DECIMAL(10,1),
    lf_2025 DECIMAL(10,1)
);

-- Création de la table Tableau10_2
CREATE TABLE Tableau10_2 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution_ministère VARCHAR(100) NOT NULL,
    lfr_2024 DECIMAL(10,1),
    lf_2025 DECIMAL(10,1)
);

-- Insertion des données
INSERT INTO Tableau1 (indicateur, annee_2023, annee_2024, annee_2025) VALUES
('PIB nominal (milliards d’Ariary)', 78945.48, 88851.69, 99826.30),
('Taux de croissance économique', 4.4, 5.0, 5.2),
('Indice des prix à la consommation (fin de période)', 8.2, 7.1, 7.2),
('Ratio de dépenses publiques (% PIB)', 16.2, 18.4, 17.8),
('Solde global (base caisse)', -4.3, -4.1, -4.1),
('Solde primaire (base caisse)', 214.2, 1097.68, 866.0);


-- Insertion des données
INSERT INTO Tableau2 (secteur, sous_secteur, variation_2024, variation_2025) VALUES
('SECTEUR PRIMAIRE', 'Agriculture', 5.3, 7.8),
('SECTEUR PRIMAIRE', 'Élevage et pêche', 6.0, NULL),

('SECTEUR SECONDAIRE', 'Industrie extractive', -20.8, 4.0),
('SECTEUR SECONDAIRE', 'Alimentaire, boisson, tabac', 0.9, 2.4),
('SECTEUR SECONDAIRE', 'Textile', 31.6, 4.0),
('SECTEUR SECONDAIRE', 'Bois, papiers, imprimerie', 0.4, 0.7),
('SECTEUR SECONDAIRE', 'Matériaux de construction', 7.9, 8.0),
('SECTEUR SECONDAIRE', 'Industrie métallique', 7.2, 7.3),
('SECTEUR SECONDAIRE', 'Machine, matériels électriques', 3.1, 3.2),
('SECTEUR SECONDAIRE', 'Industries diverses', 0.5, 0.6),
('SECTEUR SECONDAIRE', 'Électricité, eau, gaz', 3.9, 4.0),

('SECTEUR TERTIAIRE', 'BTP', 3.2, 3.6),
('SECTEUR TERTIAIRE', 'Commerce, entretiens, réparations', 4.2, 4.3),
('SECTEUR TERTIAIRE', 'Sylviculture', 1.0, 1.1),
('SECTEUR TERTIAIRE', 'Hôtel, restaurant', 14.7, 14.9),
('SECTEUR TERTIAIRE', 'Transport', 7.0, 7.2),
('SECTEUR TERTIAIRE', 'Poste et télécommunication', 13.4, 13.7),
('SECTEUR TERTIAIRE', 'Banque, assurance', 5.3, 6.1),
('SECTEUR TERTIAIRE', 'Services aux entreprises', 2.3, 2.4),
('SECTEUR TERTIAIRE', 'Administration', 1.7, 1.9),
('SECTEUR TERTIAIRE', 'Éducation', 1.7, 1.8),
('SECTEUR TERTIAIRE', 'Santé', 1.8, 1.9),
('SECTEUR TERTIAIRE', 'Services rendus aux ménages', 1.3, 1.4);


-- Insertion des donnees
INSERT INTO Tableau3 (nature_impot, lfr_2024, lfr_2025) VALUES
('Impôt sur les revenus', 1179.01, 411.40),
('Impôt sur les revenus Salariaux et Assimilés', 848.20, 889.90),
('Impôt sur les revenus des Capitaux Mobiliers', 78.20, 93.70),
('Impôt sur les plus-values Immobilières', 14.01, 8.30),
('Impôt Synthétique', 132.30, 164.70),
('Droit d’Enregistrement', 49.00, 62.80),
('Taxe sur la Valeur Ajoutée (y compris Taxe sur les transactions Mobiles)', 1400.21, 1742.20),
('Impôt sur les marchés Publics', 148.70, 250.00),
('Droit d’Accise (y compris Taxe environnementale)', 754.10, 955.40),
('Taxes sur les Assurances', 17.20, 20.60),
('Droit de Timbres', 14.10, 16.80),
('Autres', 1.50, 2.70);


-- Insertion des données
INSERT INTO Tableau4 (nature_droit_tax, lfr_2024, lf_2025) VALUES
('Droit de douane', 847.5, 1010.7),
('TVA à l’importation', 1768.3, 2148.3),
('Taxe sur les produits pétroliers', 308.0, 326.0),
('TVA sur les produits pétroliers', 842.8, 879.0),
('Droit de navigation', 1.2, 1.9),
('Autres', 0.2, 0.1),
('TOTAL', 3768.0, 4366.0);



-- Insertion des données
INSERT INTO Tableau5 (nature_recette, lfr_2024, lf_2025) VALUES
('Dividendes', 89.5, 120.2),
('Productions immobilières financières', 0.5, 2.1),
('Redevance de pêche', 10.0, 15.0),
('Redevance minières', 84.9, 331.2),
('Autres redevance', 9.7, 10.0),
('Produits des activités et autres', 11.1, 8.1),
('Autres', 140.1, 5.2),
('TOTAL', 345.8, 491.7);


INSERT INTO Tableau6 (type_don, lf_2024, lf_2025) VALUES
('Courants', 0.3, 31.0),
('Capital', 1086.0, 2445.6),
('TOTAL', 1086.3, 2476.6);



INSERT INTO Tableau7 (rubrique, lfr_2024, lf_2025) VALUES
('Intérêts de la dette', 672.0, 756.5),
('Dépenses courantes de solde (hors indemnités)', 3814.5, 3846.4),
('Dépenses courantes hors solde', 3069.0, 2304.3),
('Indemnités', 244.8, 244.8),
('Biens/Services', 573.2, 504.7),
('Transferts et subventions', 2251.0, 1554.8),
('Dépenses d’investissement', 4836.8, 8537.2),
('PIP sur financement interne', 1262.5, 2377.3),
('PIP sur financement externe', 3574.3, 6159.9),
('Autres opérations nettes du trésor', 390.2, 860.6),
('TOTAL', 12782.4, 16304.9);

INSERT INTO Tableau8 (libelle, lfr_2024, lf_2025, ecart) VALUES
('Dépenses de solde', 3814.5, 3846.4, 31.9),
('Solde/PIB Nominal', 4.8, 4.3, -0.5),
('Solde/Recettes fiscales nettes', 47.9, 40.5, -7.4),
('Solde/Dépenses totales', 29.9, 23.6, -6.3);

-- Insertion des données dans Tableau8_2
INSERT INTO Tableau8_2 (poste_budgetaire, montant_2025) VALUES
('Ministère des Forces Armées', 1000),
('Ministère de la Santé Publique', 300),
('Ministère de la Sécurité Publique', 1000),
('Ministère de l''Éducation Nationale', 3000),
('Ministère de l''Enseignement Technique et de la Formation Professionnelle', 250),
('Ministère de l''Enseignement Supérieur et de la Recherche Scientifique', 100),
('Ministère délégué en chargé de la Gendarmerie Nationale', 1000),
('TOTAL', 6650);
INSERT INTO Tableau9 (categorie, annee2024, annee2025, ecart) VALUES
('Indemnités', 244.8, 244.8, 0.0),
('Biens et Services', 573.2, 504.7, -68.5),
('Transferts', 2251.0, 1554.8, -696.2),
('TOTAL', 3069.0, 2304.3, -764.7);

INSERT INTO Tableau10 (institution_ministère, lfr_2024, lf_2025) VALUES
('Présidence de la République', 177.1, 224.7),
('Sénat', 22.1, 21.3),
('Assemblée Nationale', 87.4, 85.9),
('Haute Cour Constitutionnelle', 11.9, 9.3),
('Primature', 278.3, 339.9),
('Conseil du Famphavanana Malagasy', 6.7, 6.3),
('Commission Électorale Nationale Indépendante', 113.3, 16.4),
('Ministère de la Défense Nationale', 557.0, 543.2),
('Ministère des Affaires Étrangères', 99.2, 104.7),
('Ministère de la Justice', 199.6, 219.8),
('Ministère de l''Intérieur', 150.2, 134.7),
('Ministère de l''Économie et des Finances', 2848.0, 2332.7),
('Ministère de la Sécurité Publique', 228.3, 229.2),
('Ministère de l''Industrialisation et du Commerce', 113.2, 119.6),
('Ministère de la Décentralisation et de l''Aménagement du Territoire', 356.8, 568.1),
('Ministère du Travail, de l''Emploi et de la Fonction Publique', 31.8, 33.7),
('Ministère du Tourisme et de l''Artisanat', 19.2, 43.9),
('Ministère de l''Enseignement Supérieur et de la Recherche Scientifique', 28.4, 285.6),
('Ministère de l''Environnement et du Développement Durable', 94.4, 188.8);

-- Insertion des données dans Tableau10_2
INSERT INTO Tableau10_2 (institution_ministère, lfr_2024, lf_2025) VALUES
('Ministère de l''Éducation Nationale', 1532.8, 1562.0),
('Ministère des Transports et de la Météorologie', 63.9, 216.3),
('Ministère de la Santé Publique', 716.6, 921.0),
('Ministère de la Communication et de la Culture', 38.4, 32.1),
('Ministère des Travaux Publics', 1217.3, 2327.5),
('Ministère des Mines et des Ressources Stratégiques', 18.3, 18.1),
('Ministère de l''Energie et des Hydrocarbures', 407.9, 1332.0),
('Ministère de l''Eau, de l''Assainissement et de l''Hygiène', 306.1, 600.2),
('Ministère de l''Agriculture et de l''Élevage', 469.8, 795.5),
('Ministère de la Pêche et de l''Économie Bleue', 29.9, 28.8),
('Ministère de l''Enseignement Technique et de la Formation Professionnelle', 103.7, 94.8),
('Ministère de l''Artisanat et des Métiers', 2.5, NULL),
('Ministère du Développement Numérique, des Postes et des Télécommunications', 8.4, 8.8),
('Ministère de la Population et des Solidarités', 99.1, 193.4),
('Ministère de la Jeunesse et des Sports', 40.5, 58.1),
('Secrétariat d''État en charge des Nouvelles Villes et de l''Habitat', 247.1, 138.8),
('Ministère délégué chargé de la Gendarmerie', 414.8, 446.4),
('Secrétariat d''État en charge de la Souveraineté Alimentaire', NULL, 127.3),
('Total Institutions et Ministères', 11395.9, 14408.8),
('Organes Constitutionnels', NULL, NULL),
('Haut Conseil pour la Défense de la Démocratie et de l''État de Droit (HCDDED)', 2.1, 2.0),
('Commission Nationale Indépendante des Droits de l''Homme (CNIDH)', 2.1, 2.0),
('Total « Organes Constitutionnels »', 4.2, 4.0),
('Haute Cour de Justice', 3.7, 3.5),
('Total Hors « Opérations d''ordre »', 11403.8, 14416.4);
