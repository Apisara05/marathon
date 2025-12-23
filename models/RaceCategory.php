<?php
class RaceCategory
{
    private $conn;
    private $table = "race_category";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY category_id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE category_id = :id LIMIT 1";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $id]);
        return $st->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
            (name, distance_km, start_time, time_limit, giveaway_type)
            VALUES (:name, :distance_km, :start_time, :time_limit, :giveaway_type)";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":name" => $data["name"],
            ":distance_km" => $data["distance_km"],
            ":start_time" => $data["start_time"],
            ":time_limit" => $data["time_limit"] ?? null,
            ":giveaway_type" => $data["giveaway_type"] ?? null,
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET
            name=:name, distance_km=:distance_km, start_time=:start_time,
            time_limit=:time_limit, giveaway_type=:giveaway_type
            WHERE category_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([
            ":id" => $id,
            ":name" => $data["name"],
            ":distance_km" => $data["distance_km"],
            ":start_time" => $data["start_time"],
            ":time_limit" => $data["time_limit"] ?? null,
            ":giveaway_type" => $data["giveaway_type"] ?? null,
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE category_id=:id";
        $st = $this->conn->prepare($sql);
        return $st->execute([":id" => $id]);
    }
}
