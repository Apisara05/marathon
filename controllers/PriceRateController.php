<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/PriceRate.php";

class PriceRateController
{
    private $price;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->price = new PriceRate($db);
    }

    public function index()
    {
        $rows = $this->price->all();
        include __DIR__ . "/../views/price_rate/index.php";
    }

    public function create()
    {
        include __DIR__ . "/../views/price_rate/create.php";
    }

    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ok = $this->price->create($_POST);
            echo $ok ? "เพิ่ม PriceRate สำเร็จ" : "เพิ่ม PriceRate ไม่สำเร็จ";
        }
    }

    public function edit()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $row = $this->price->find($id);
        include __DIR__ . "/../views/price_rate/edit.php";
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int) ($_GET["id"] ?? 0);
            $ok = $this->price->update($id, $_POST);
            echo $ok ? "อัปเดต PriceRate สำเร็จ" : "อัปเดต PriceRate ไม่สำเร็จ";
        }
    }

    public function destroy()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $this->price->delete($id);
        echo "ลบ PriceRate แล้ว";
    }
}
