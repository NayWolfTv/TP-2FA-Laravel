-- Catégories et étiquettes de la TODO List.
-- À exécuter APRÈS `php artisan migrate` : la table todos doit déjà exister
-- (l'ALTER TABLE ajoute la colonne categorie_id).
--
-- Exemple avec un outil SQL (DBeaver, DB Browser for SQLite, extension VSCode...)
-- sur le fichier database/database.sqlite.

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(255) NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

INSERT INTO categories (nom, created_at, updated_at) VALUES
    ('Maison', datetime('now'), datetime('now')),
    ('Travail', datetime('now'), datetime('now')),
    ('Études', datetime('now'), datetime('now')),
    ('Courses', datetime('now'), datetime('now'));

ALTER TABLE todos ADD COLUMN categorie_id INTEGER NULL REFERENCES categories(id);

CREATE TABLE tags (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(255) NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

INSERT INTO tags (nom, created_at, updated_at) VALUES
    ('Urgent', datetime('now'), datetime('now')),
    ('Perso', datetime('now'), datetime('now')),
    ('Pro', datetime('now'), datetime('now')),
    ('Rapide', datetime('now'), datetime('now'));

CREATE TABLE tag_todo (
    tag_id INTEGER NOT NULL REFERENCES tags(id),
    todo_id INTEGER NOT NULL REFERENCES todos(id),
    PRIMARY KEY (tag_id, todo_id)
);
