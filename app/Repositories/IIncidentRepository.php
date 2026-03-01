<?php

namespace App\Repositories;

interface IIncidentRepository
{
    /** @return array<int, object> */
    public function getAll(): array;
    
    public function add(object $incident): void;
    
    public function getById(int $id): ?object;
    
    public function update(object $incident): bool;
    
    public function delete(int $id): bool;
}
