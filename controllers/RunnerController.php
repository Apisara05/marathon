<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Runner.php";

class RunnerController
{
    private $runner;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->runner = new Runner($db);
    }

    public function index()
    {
        $q = trim($_GET["q"] ?? "");
        $rows = $this->runner->all($q);
        include __DIR__ . "/../views/runner/index.php";
    }

    public function create()
    {
        include __DIR__ . "/../views/runner/create.php";
    }

    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ok = $this->runner->create($_POST);
            echo $ok ? "เพิ่ม Runner สำเร็จ" : "เพิ่ม Runner ไม่สำเร็จ";
        }
    }

    public function edit()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $row = $this->runner->find($id);
        include __DIR__ . "/../views/runner/edit.php";
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int) ($_GET["id"] ?? 0);
            $ok = $this->runner->update($id, $_POST);
            echo $ok ? "อัปเดต Runner สำเร็จ" : "อัปเดต Runner ไม่สำเร็จ";
        }
    }

    public function destroy()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $this->runner->delete($id);
        echo "ลบ Runner แล้ว";
    }
}
