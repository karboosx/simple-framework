<?php

namespace SimpleFramework\Repository;

use SimpleFramework\Database\MockDatabase;

abstract class Repository
{
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct(
        protected MockDatabase $database
    ) {}

    public function find(mixed $id): ?array
    {
        return $this->database->find($this->table, $this->primaryKey, $id);
    }

    public function findAll(): array
    {
        return $this->database->findAll($this->table);
    }

    public function findBy(string $field, mixed $value): array
    {
        return $this->database->findBy($this->table, $field, $value);
    }

    public function findOneBy(string $field, mixed $value): ?array
    {
        $results = $this->findBy($field, $value);
        return $results[0] ?? null;
    }

    public function create(array $data): void
    {
        $this->database->insert($this->table, $data);
    }

    public function update(mixed $id, array $data): bool
    {
        return $this->database->update($this->table, $this->primaryKey, $id, $data);
    }

    public function delete(mixed $id): bool
    {
        return $this->database->delete($this->table, $this->primaryKey, $id);
    }
}

