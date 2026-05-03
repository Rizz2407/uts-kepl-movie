<?php

namespace App\Interfaces;

interface MovieRepositoryInterface
{
    public function getAll(?string $search = null);
    public function create(array $data);
    public function find(int $id);
    public function update(int $id, array $data);
    public function delete(int $id);
}