CREATE TABLE Commentaires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    commentaire TEXT NOT NULL,
    note INT,
    date_commentaire DATETIME,
    vehicule_id INT,
    user_id INT,
    FOREIGN KEY (vehicule_id) REFERENCES Vehicules(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);