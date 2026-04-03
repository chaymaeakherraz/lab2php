<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Etudiant;

interface EtudiantRepository
{
    public function findAll(): array;
    public function findById(int $id): ?Etudiant;
    public function save(Etudiant $entity): void;
    public function delete(int $id): void;
}