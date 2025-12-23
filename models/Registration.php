<?php
class Registration
{
    private $conn;
    private $table = "registration";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all()
    {
        $sql = "SELECT r.*,
                       ru.first_name, ru.last_name,
                       c.name AS category_name,
                       pr.runner_type, pr.amount,
                       s.type AS shipping_type, s.cost AS shipping_cost
                FROM {$this->table} r
                JOIN runner ru ON ru.runner_id = r.runner_id
                JOIN race_category c ON c.category_id = r.category_id
                JOIN price_rate pr ON pr.price_id = r.price_id
                JOIN shipping_option s ON s.shipping_id = r.shipping_id
                ORDER BY r.reg_id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE reg_id=:id LIMIT 1";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $id]);
        return $st->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
            (runner_id, category_id, price_id, shipping_id, reg_date, shirt_size, bib_number, status)
            VALUES (:runner_id, :category_id, :price_id, :shipping_id, CURDATE(), :shirt_size, :bib_number, 'Pending')";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':runner_id' => $data['runner_id'],
            ':category_id' => $data['category_id'],
            ':price_id' => $data['price_id'],
            ':shipping_id' => $data['shipping_id'],
            ':shirt_size' => $data['shirt_size'] ?? null,
            ':bib_number' => $data['bib_number'] ?? null,
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET
                runner_id=:runner_id,
                category_id=:category_id,
                price_id=:price_id,
                shipping_id=:shipping_id,
                reg_date=:reg_date,
                shirt_size=:shirt_size,
                bib_number=:bib_number,
                status=:status
                WHERE reg_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":id" => $id,
            ":runner_id" => $data["runner_id"],
            ":category_id" => $data["category_id"],
            ":price_id" => $data["price_id"],
            ":shipping_id" => $data["shipping_id"],
            ":reg_date" => $data["reg_date"],
            ":shirt_size" => $data["shirt_size"] ?? null,
            ":bib_number" => $data["bib_number"] ?? null,
            ":status" => $data["status"] ?? "Pending",
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE reg_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([":id" => $id]);
    }
}
