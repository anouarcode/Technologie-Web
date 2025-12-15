DROP TABLE IF EXISTS `Reservation`;
CREATE TABLE Reservation (
    idR INT AUTO_INCREMENT PRIMARY KEY,
    nomClient VARCHAR(100) NOT NULL,
    dateReservation DATE NOT NULL,
    heure VARCHAR(10) NOT NULL,
    nbPersonnes INT NOT NULL,
    statut VARCHAR(50),
    commentaire TEXT,
    telephone VARCHAR(20)
);

INSERT INTO Reservation (nomClient, dateReservation, heure, nbPersonnes, statut, commentaire, telephone)
VALUES
('Albert Einstein', '2025-05-10', '19:00', 4, 'confirmée', 'Table près de la fenêtre', '0601020304'),
('Marie Curie', '2025-05-11', '20:30', 2, 'en attente', '', '0605060708'),
('Isaac Newton', '2025-05-12', '18:45', 3, 'confirmée', 'Sans arachides, merci.', '0611223344'),
('Ada Lovelace', '2025-05-13', '21:00', 5, 'annulée', 'Changement de programme', '0622334455'),
('Leonardo da Vinci', '2025-05-14', '19:30', 6, 'confirmée', '', '0633445566'),
('Nikola Tesla', '2025-05-15', '20:00', 1, 'en attente', '', '0644556677');
