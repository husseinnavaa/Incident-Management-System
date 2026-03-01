<?php

namespace App\Repositories;

use PDO;

class PdoIncidentRepository implements IIncidentRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM Incidents ORDER BY DateCreation ASC");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById(int $id): ?object
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Incidents WHERE IncidentId = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ) ?: null;
    }

    public function add(object $incident): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Incidents (Titre, Description, Gravite, Statut) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $incident->titre,
            $incident->description,
            $incident->gravite,
            $incident->statut
        ]);
    }

    public function update(object $incident): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Incidents SET Titre = ?, Description = ?, Gravite = ?, Statut = ? WHERE IncidentId = ?"
        );
        return $stmt->execute([
            $incident->titre,
            $incident->description,
            $incident->gravite,
            $incident->statut,
            $incident->IncidentId
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM Incidents WHERE IncidentId = ?");
        return $stmt->execute([$id]);
    }
}
