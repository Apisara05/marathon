<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Registration.php";

class RegistrationController
{
    private $reg;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->reg = new Registration($db);
    }

    public function index()
    {
        $rows = $this->reg->all();
        include __DIR__ . "/../views/registration/index.php";
    }

    public function create()
    {
        include __DIR__ . "/../views/registration/register.php";
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $this->reg->create($_POST);
            echo $ok ? "ลงทะเบียนสำเร็จ" : "ลงทะเบียนไม่สำเร็จ";
        }
    }

    public function edit()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $row = $this->reg->find($id);
        include __DIR__ . "/../views/registration/edit.php";
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_GET["id"] ?? 0);
            $ok = $this->reg->update($id, $_POST);
            echo $ok ? "อัปเดตสำเร็จ" : "อัปเดตไม่สำเร็จ";
        }
    }

    public function destroy()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $this->reg->delete($id);
        echo "ลบแล้ว";
    }
}
