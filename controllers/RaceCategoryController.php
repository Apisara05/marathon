<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/RaceCategory.php";

class RaceCategoryController
{
    private $cat;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->cat = new RaceCategory($db);
    }

    public function index()
    {
        $rows = $this->cat->all();
        include __DIR__ . "/../views/race_category/index.php";
    }

    public function create()
    {
        include __DIR__ . "/../views/race_category/create.php";
    }

    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ok = $this->cat->create($_POST);
            echo $ok ? "เพิ่ม Category สำเร็จ" : "เพิ่ม Category ไม่สำเร็จ";
        }
    }

    public function edit()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $row = $this->cat->find($id);
        include __DIR__ . "/../views/race_category/edit.php";
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int) ($_GET["id"] ?? 0);
            $ok = $this->cat->update($id, $_POST);
            echo $ok ? "อัปเดต Category สำเร็จ" : "อัปเดต Category ไม่สำเร็จ";
        }
    }

    public function destroy()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $this->cat->delete($id);
        echo "ลบ Category แล้ว";
    }
}
