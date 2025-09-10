CREATE TABLE commentaires (
    id INT NOT NULL AUTO_INCREMENT,
    id_user INT NOT NULL,
    commentaire TEXT,
    note INT,
    date_insertion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id, id_user)
);

-- SELECT 
--     u.name AS user_name,
--     c.commentaire,
--     c.note,
--     c.date_insertion,
--     p.title AS publication_title
-- FROM 
--     commentaires c
-- JOIN 
--     users u ON c.id_user = u.id
-- JOIN 
--     publications p ON c.id_publication = p.id
-- WHERE 
--     p.id = [ID_DE_LA_PUBLICATION]
-- ORDER BY 
--     c.date_insertion ASC;

-- SELECT
--     vehicules.id,
--     users.nom,
--     commentaires.commentaire,
--     note,
--     vehicules_id,
--     date_insertion
-- FROM
--     `commentaires`
-- LEFT JOIN
--     vehicules ON vehicules.id = commentaires.vehicules_id
-- LEFT JOIN users ON users.nom = commentaires.users_id;

SELECT vehicules.id, users.nom, commentaires.commentaire, note, vehicules_id,date_insertion FROM `commentaires` LEFT JOIN vehicules ON 
vehicules.id = commentaires.vehicules_id LEFT JOIN users ON users.nom = commentaires.users_id;