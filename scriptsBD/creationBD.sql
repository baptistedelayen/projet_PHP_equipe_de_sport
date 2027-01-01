CREATE TABLE Joueur(
   NumLicence VARCHAR(50),
   Nom VARCHAR(50),
   Prenom VARCHAR(50),
   DateNaissance DATE,
   Poids FLOAT,
   Taille INT,
   Statut VARCHAR(50),
   NotePersonnelle TEXT,
   PRIMARY KEY(NumLicence)
);

CREATE TABLE Match_(
   IdMatch INT AUTO_INCREMENT,
   Date_ DATETIME,
   Adversaire VARCHAR(50),
   Lieu VARCHAR(50),
   Resultat VARCHAR(50),
   PRIMARY KEY(IdMatch)
);

CREATE TABLE Participer(
   NumLicence VARCHAR(50),
   IdMatch INT,
   Note TINYINT,
   Poste VARCHAR(50),
   Role VARCHAR(50),
   PRIMARY KEY(NumLicence, IdMatch),
   FOREIGN KEY(NumLicence) REFERENCES Joueur(NumLicence),
   FOREIGN KEY(IdMatch) REFERENCES Match_(IdMatch)
);

CREATE TABLE Utilisateur(
   Id_Utilisateur INT AUTO_INCREMENT,
   Email VARCHAR(50),
   Mot_de_passe_hash VARCHAR(50),
   Nom VARCHAR(50),
   Prenom VARCHAR(50),
   PRIMARY KEY(Id_Utilisateur)
);