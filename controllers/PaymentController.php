<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Payment.php";

class PaymentController
{
    private $pay;

    public function __construct()
    {
        $db = (new Database())->connect();
        $this->pay = new Payment($db);
    }

    public function index()
    {
        $rows = $this->pay->all();
        include __DIR__ . "/../views/payment/index.php";
    }

    public function create()
    {
        include __DIR__ . "/../views/payment/create.php";
    }

    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ok = $this->pay->create($_POST);
            echo $ok ? "เพิ่ม Payment สำเร็จ" : "เพิ่ม Payment ไม่สำเร็จ";
        }
    }

    public function edit()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $row = $this->pay->find($id);
        include __DIR__ . "/../views/payment/edit.php";
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int) ($_GET["id"] ?? 0);
            $ok = $this->pay->update($id, $_POST);
            echo $ok ? "อัปเดต Payment สำเร็จ" : "อัปเดต Payment ไม่สำเร็จ";
        }
    }

    public function destroy()
    {
        $id = (int) ($_GET["id"] ?? 0);
        $this->pay->delete($id);
        echo "ลบ Payment แล้ว";
    }
}
