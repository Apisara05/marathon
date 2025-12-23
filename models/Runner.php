<?php
class Runner
{
    private $conn;
    private $table = "runner";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all($q = "")
    {
        if ($q !== "") {
            $sql = "SELECT * FROM {$this->table}
                    WHERE first_name LIKE :q OR last_name LIKE :q OR citizen_id LIKE :q
                    ORDER BY runner_id DESC";
            $st = $this->conn->prepare($sql);
            $st->execute([":q" => "%{$q}%"]);
            return $st->fetchAll();
        }

        $sql = "SELECT * FROM {$this->table} ORDER BY runner_id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE runner_id=:id LIMIT 1";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $id]);
        return $st->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
            (first_name,last_name,date_of_birth,gender,citizen_id,phone,email,address,is_disabled)
            VALUES (:first_name,:last_name,:dob,:gender,:citizen_id,:phone,:email,:address,:is_disabled)";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":first_name" => $data["first_name"],
            ":last_name" => $data["last_name"],
            ":dob" => $data["date_of_birth"],
            ":gender" => $data["gender"],
            ":citizen_id" => $data["citizen_id"],
            ":phone" => $data["phone"] ?? null,
            ":email" => $data["email"] ?? null,
            ":address" => $data["address"] ?? null,
            ":is_disabled" => !empty($data["is_disabled"]) ? 1 : 0,
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET
            first_name=:first_name,last_name=:last_name,date_of_birth=:dob,
            gender=:gender,citizen_id=:citizen_id,phone=:phone,email=:email,
            address=:address,is_disabled=:is_disabled
            WHERE runner_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":id" => $id,
            ":first_name" => $data["first_name"],
            ":last_name" => $data["last_name"],
            ":dob" => $data["date_of_birth"],
            ":gender" => $data["gender"],
            ":citizen_id" => $data["citizen_id"],
            ":phone" => $data["phone"] ?? null,
            ":email" => $data["email"] ?? null,
            ":address" => $data["address"] ?? null,
            ":is_disabled" => !empty($data["is_disabled"]) ? 1 : 0,
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE runner_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([":id" => $id]);
    }
}
