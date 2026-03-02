<?php

class StudentModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo
            ->query("SELECT * FROM students ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $class_id, $birth_date)
    {
        $stmt = $this->pdo->prepare("INSERT INTO students (name, class_id, birth_date) VALUES (:name, :class_id, :birth_date)");
        $stmt->execute(['name' => $name, 'class_id' => $class_id, 'birth_date' => $birth_date]);
    }

    public function update($id, $name, $class_id, $birth_date)
    {
        $stmt = $this->pdo->prepare("UPDATE students SET name = :name, class_id = :class_id, birth_date = :birth_date WHERE id = :id");
        $stmt->execute(['name' => $name, 'class_id' => $class_id, 'birth_date' => $birth_date, 'id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
