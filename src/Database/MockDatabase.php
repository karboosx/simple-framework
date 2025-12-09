<?php

namespace SimpleFramework\Database;

class MockDatabase
{
    private array $data = [];
    private string $databaseFile;

    public function __construct()
    {
        $this->databaseFile = __DIR__ . '/../../var/database.json';
        $this->loadData();
    }

    private function loadData(): void
    {
        // Ensure var directory exists
        $varDir = dirname($this->databaseFile);
        if (!is_dir($varDir)) {
            mkdir($varDir, 0755, true);
        }

        // Load data from JSON file if it exists
        if (file_exists($this->databaseFile)) {
            $jsonContent = file_get_contents($this->databaseFile);
            $this->data = json_decode($jsonContent, true) ?? [];
        } else {
            // Initialize with default sample data
            $this->data = [
                'users' => [
                    ['id' => '1', 'name' => 'John Doe', 'email' => 'john@example.com'],
                    ['id' => '2', 'name' => 'Jane Smith', 'email' => 'jane@example.com'],
                    ['id' => '3', 'name' => 'Bob Johnson', 'email' => 'bob@example.com'],
                ],
                'posts' => [
                    ['id' => '1', 'title' => 'First Post', 'slug' => 'first-post', 'content' => 'This is the first post', 'user_id' => '1'],
                    ['id' => '2', 'title' => 'Second Post', 'slug' => 'second-post', 'content' => 'This is the second post', 'user_id' => '2'],
                    ['id' => '3', 'title' => 'Third Post', 'slug' => 'third-post', 'content' => 'This is the third post', 'user_id' => '1'],
                ],
            ];
            $this->saveData();
        }
    }

    private function saveData(): void
    {
        $jsonContent = json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->databaseFile, $jsonContent);
    }

    public function find(string $table, string $field, mixed $value): ?array
    {
        if (!isset($this->data[$table])) {
            return null;
        }

        foreach ($this->data[$table] as $row) {
            if (isset($row[$field]) && $row[$field] == $value) {
                return $row;
            }
        }

        return null;
    }

    public function findAll(string $table): array
    {
        return $this->data[$table] ?? [];
    }

    public function findBy(string $table, string $field, mixed $value): array
    {
        if (!isset($this->data[$table])) {
            return [];
        }

        $results = [];
        foreach ($this->data[$table] as $row) {
            if (isset($row[$field]) && $row[$field] == $value) {
                $results[] = $row;
            }
        }

        return $results;
    }

    public function insert(string $table, array $data): void
    {
        if (!isset($this->data[$table])) {
            $this->data[$table] = [];
        }

        $this->data[$table][] = $data;
        $this->saveData();
    }

    public function update(string $table, string $field, mixed $value, array $data): bool
    {
        if (!isset($this->data[$table])) {
            return false;
        }

        foreach ($this->data[$table] as $key => $row) {
            if (isset($row[$field]) && $row[$field] == $value) {
                $this->data[$table][$key] = array_merge($row, $data);
                $this->saveData();
                return true;
            }
        }

        return false;
    }

    public function delete(string $table, string $field, mixed $value): bool
    {
        if (!isset($this->data[$table])) {
            return false;
        }

        foreach ($this->data[$table] as $key => $row) {
            if (isset($row[$field]) && $row[$field] == $value) {
                unset($this->data[$table][$key]);
                $this->data[$table] = array_values($this->data[$table]); // Re-index array
                $this->saveData();
                return true;
            }
        }

        return false;
    }
}

