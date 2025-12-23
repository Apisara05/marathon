<?php
class PriceRate
{
    private $conn;
    private $table = "price_rate";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all()
    {
        $sql = "SELECT pr.*, rc.name AS category_name
                FROM {$this->table} pr
                JOIN race_category rc ON rc.category_id = pr.category_id
                ORDER BY pr.price_id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE price_id=:id LIMIT 1";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $id]);
        return $st->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (category_id, runner_type, amount)
                VALUES (:category_id, :runner_type, :amount)";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":category_id" => $data["category_id"],
            ":runner_type" => $data["runner_type"],
            ":amount" => $data["amount"],
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table}
                SET category_id=:category_id, runner_type=:runner_type, amount=:amount
                WHERE price_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":id" => $id,
            ":category_id" => $data["category_id"],
            ":runner_type" => $data["runner_type"],
            ":amount" => $data["amount"],
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE price_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([":id" => $id]);
    }
}
