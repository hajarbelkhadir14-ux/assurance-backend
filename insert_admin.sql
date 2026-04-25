-- ============================================================
-- REQUÊTE SQL POUR INSÉRER UN ADMINISTRATEUR
-- À exécuter dans phpMyAdmin (XAMPP)
-- Mot de passe : admin123
-- ============================================================

-- 1. Insertion dans la table users
INSERT INTO users (name, role, email, telephone, password, created_at, updated_at) 
VALUES (
    'Administrateur', 
    'admin', 
    'admin@assurance.com', 
    NULL, 
    '$2y$10$o1idwT2w/95pru7in1UR4.NUDW37/q.kglRyjFp97fHZqISlLtNvm', 
    NOW(), 
    NOW()
);

-- 2. Insertion dans la table admins (lien avec l'utilisateur créé)
INSERT INTO admins (user_id, admin_id, created_at, updated_at) 
VALUES (
    LAST_INSERT_ID(), 
    'ADMIN001', 
    NOW(), 
    NOW()
);

