<?php
namespace App;
use PDO;

class DB
{
    private $conn;
    public function __construct()
    {
        $this->conn = new PDO('sqlite:' . __DIR__ . '/../db.sqlite');
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    public function all($table, $class)
    {
        $stmt = $this->conn->query("SELECT * FROM $table");
        return $stmt->fetchAll(PDO::FETCH_CLASS, $class);
    }
    public function find($table, $class, $id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, $class);
        return $stmt->fetch();
    }
    public function where($table, $class, $field, $value)
    {
        $stmt = $this->conn->prepare("SELECT * FROM $table WHERE $field = ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, $class);
    }
    public function insert($table, $fields)
    {
        $names = implode(', ', array_keys($fields));
        $params = implode(', ', array_fill(0, count($fields), '?'));
        $this->conn->prepare("INSERT INTO $table ($names) VALUES ($params)")->execute(array_values($fields));
    }
    public function update($table, $fields, $id)
    {
        $set = implode(', ', array_map(fn($key) => "$key = ?", array_keys($fields)));
        $this->conn->prepare("UPDATE $table SET $set WHERE id = ?")->execute([...array_values($fields), $id]);
    }
    public function delete($table, $id)
    {
        $this->conn->prepare("DELETE FROM $table WHERE id = ?")->execute([$id]);
    }
}
