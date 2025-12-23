<?php
class ShippingOption
{
    private $conn;
    private $table = "shipping_option";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY shipping_id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE shipping_id=:id LIMIT 1";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $id]);
        return $st->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (type,cost,detail)
                VALUES (:type,:cost,:detail)";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":type" => $data["type"],
            ":cost" => $data["cost"] ?? 0,
            ":detail" => $data["detail"] ?? null,
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table}
                SET type=:type, cost=:cost, detail=:detail
                WHERE shipping_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":id" => $id,
            ":type" => $data["type"],
            ":cost" => $data["cost"] ?? 0,
            ":detail" => $data["detail"] ?? null,
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE shipping_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([":id" => $id]);
    }
}
