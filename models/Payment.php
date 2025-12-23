<?php
class Payment
{
    private $conn;
    private $table = "payment";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all()
    {
        $sql = "SELECT p.*,
                       ru.first_name, ru.last_name,
                       c.name AS category_name
                FROM {$this->table} p
                JOIN registration r ON r.reg_id = p.reg_id
                JOIN runner ru ON ru.runner_id = r.runner_id
                JOIN race_category c ON c.category_id = r.category_id
                ORDER BY p.payment_id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE payment_id=:id LIMIT 1";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $id]);
        return $st->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (reg_id, total_amount, payment_time, payment_method, status)
                VALUES (:reg_id, :total_amount, :payment_time, :payment_method, :status)";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":reg_id" => $data["reg_id"],
            ":total_amount" => $data["total_amount"],
            ":payment_time" => $data["payment_time"],
            ":payment_method" => $data["payment_method"],
            ":status" => $data["status"], // Success/Failed
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET
                reg_id=:reg_id,
                total_amount=:total_amount,
                payment_time=:payment_time,
                payment_method=:payment_method,
                status=:status
                WHERE payment_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":id" => $id,
            ":reg_id" => $data["reg_id"],
            ":total_amount" => $data["total_amount"],
            ":payment_time" => $data["payment_time"],
            ":payment_method" => $data["payment_method"],
            ":status" => $data["status"],
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE payment_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([":id" => $id]);
    }
}
