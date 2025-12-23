<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/ShippingOption.php";

class ShippingOptionController
{
    private $ship;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->ship = new ShippingOption($db);
    }

    public function index()
    {
        $rows = $this->ship->all();
        include __DIR__ . "/../views/shipping_option/index.php";
    }

    public function create()
    {
        include __DIR__ . "/../views/shipping_option/create.php";
    }

    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ok = $this->ship->create($_POST);
            echo $ok ? "เพิ่ม Shipping สำเร็จ" : "เพิ่ม Shipping ไม่สำเร็จ";
        }
    }

    public function edit()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $row = $this->ship->find($id);
        include __DIR__ . "/../views/shipping_option/edit.php";
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int) ($_GET["id"] ?? 0);
            $ok = $this->ship->update($id, $_POST);
            echo $ok ? "อัปเดต Shipping สำเร็จ" : "อัปเดต Shipping ไม่สำเร็จ";
        }
    }

    public function destroy()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $this->ship->delete($id);
        echo "ลบ Shipping แล้ว";
    }
}
