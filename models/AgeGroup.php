<?php
class AgeGroup
{
    private $conn;
    private $table = "age_group";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all()
    {
        $sql = "SELECT ag.*, rc.name AS category_name
                FROM {$this->table} ag
                JOIN race_category rc ON rc.category_id = ag.category_id
                ORDER BY ag.group_id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE group_id=:id LIMIT 1";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $id]);
        return $st->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (category_id, gender, min_age, max_age, label)
                VALUES (:category_id, :gender, :min_age, :max_age, :label)";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":category_id" => $data["category_id"],
            ":gender" => $data["gender"],
            ":min_age" => $data["min_age"],
            ":max_age" => $data["max_age"],
            ":label" => $data["label"],
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET
                category_id=:category_id, gender=:gender, min_age=:min_age,
                max_age=:max_age, label=:label
                WHERE group_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":id" => $id,
            ":category_id" => $data["category_id"],
            ":gender" => $data["gender"],
            ":min_age" => $data["min_age"],
            ":max_age" => $data["max_age"],
            ":label" => $data["label"],
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE group_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([":id" => $id]);
    }
}
