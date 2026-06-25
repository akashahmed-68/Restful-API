<?php

class User
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM users ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM users WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    public function create(string $name, string $email): bool
    {
        $sql = "
            INSERT INTO users(name,email)
            VALUES(:name,:email)
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'name'  => $name,
            'email' => $email
        ]);
    }

    public function update(
        int $id,
        string $name,
        string $email
    ): bool {

        $sql = "
            UPDATE users
            SET
                name = :name,
                email = :email
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id'    => $id,
            'name'  => $name,
            'email' => $email
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM users
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }
}