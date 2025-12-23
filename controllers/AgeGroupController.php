<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/AgeGroup.php";

class AgeGroupController
{
    private $age;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->age = new AgeGroup($db);
    }

    public function index()
    {
        $rows = $this->age->all();
        include __DIR__ . "/../views/age_group/index.php";
    }

    public function create()
    {
        include __DIR__ . "/../views/age_group/create.php";
    }

    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ok = $this->age->create($_POST);
            echo $ok ? "เพิ่ม AgeGroup สำเร็จ" : "เพิ่ม AgeGroup ไม่สำเร็จ";
        }
    }

    public function edit()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $row = $this->age->find($id);
        include __DIR__ . "/../views/age_group/edit.php";
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int) ($_GET["id"] ?? 0);
            $ok = $this->age->update($id, $_POST);
            echo $ok ? "อัปเดต AgeGroup สำเร็จ" : "อัปเดต AgeGroup ไม่สำเร็จ";
        }
    }

    public function destroy()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $this->age->delete($id);
        echo "ลบ AgeGroup แล้ว";
    }
}
