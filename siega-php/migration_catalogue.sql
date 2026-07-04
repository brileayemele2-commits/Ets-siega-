-- Migration : ajout des colonnes filiere et photo à la table produits
-- À exécuter UNE SEULE FOIS dans phpMyAdmin (onglet SQL)

ALTER TABLE `produits`
  ADD COLUMN `filiere` VARCHAR(20) NOT NULL DEFAULT 'Cacao' AFTER `id_produit`,
  ADD COLUMN `photo` VARCHAR(255) DEFAULT NULL AFTER `specifications`;

-- Mise à jour des produits existants
UPDATE `produits` SET `filiere` = 'Cacao' WHERE `code_grade` IN ('grade1','grade2','bio');
