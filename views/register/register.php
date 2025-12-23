<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>สมัครวิ่ง | Race Event</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 1rem;
        }

        .form-control,
        .form-select {
            border-radius: .75rem;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-sm">
                    <div class="card-body p-4 p-md-5">

                        <h3 class="fw-bold mb-4 text-center">สมัครเข้าร่วมการแข่งขัน</h3>

                        <form class="needs-validation" novalidate method="POST"
                            action="/index.php?controller=registration&action=store">

                            <!-- ข้อมูลส่วนตัว -->
                            <h6 class="fw-semibold mb-3">ข้อมูลผู้สมัคร</h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">ชื่อ</label>
                                    <input type="text" name="first_name" class="form-control" required>
                                    <div class="invalid-feedback">กรุณากรอกชื่อ</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">นามสกุล</label>
                                    <input type="text" name="last_name" class="form-control" required>
                                    <div class="invalid-feedback">กรุณากรอกนามสกุล</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">วันเกิด</label>
                                    <input type="date" name="date_of_birth" class="form-control" required>
                                    <div class="invalid-feedback">กรุณาเลือกวันเกิด</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">เพศ</label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">-- เลือก --</option>
                                        <option value="Male">ชาย</option>
                                        <option value="Female">หญิง</option>
                                        <option value="Other">อื่น ๆ</option>
                                    </select>
                                    <div class="invalid-feedback">กรุณาเลือกเพศ</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">เลขบัตรประชาชน</label>
                                    <input type="text" name="citizen_id" class="form-control" required>
                                    <div class="invalid-feedback">กรุณากรอกเลขบัตรประชาชน</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">เบอร์โทร</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">อีเมล</label>
                                    <input type="email" name="email" class="form-control" required>
                                    <div class="invalid-feedback">กรุณากรอกอีเมลให้ถูกต้อง</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">ที่อยู่</label>
                                    <input type="text" name="address" class="form-control">
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_disabled" value="1">
                                        <label class="form-check-label">
                                            เป็นผู้พิการ
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- ข้อมูลการแข่งขัน -->
                            <h6 class="fw-semibold mb-3">ข้อมูลการแข่งขัน</h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">ประเภทการแข่งขัน</label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">-- เลือก --</option>
                                        <!-- ดึงจาก DB จริงภายหลัง -->
                                        <option value="1">Mini Marathon 10K</option>
                                        <option value="2">Half Marathon 21K</option>
                                    </select>
                                    <div class="invalid-feedback">กรุณาเลือกประเภท</div>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">ไซส์เสื้อ</label>
                                    <select name="shirt_size" class="form-select">
                                        <option value="">-- เลือก --</option>
                                        <option>S</option>
                                        <option>M</option>
                                        <option>L</option>
                                        <option>XL</option>
                                        <option>XXL</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">การจัดส่ง</label>
                                    <select name="shipping_id" class="form-select" required>
                                        <option value="">-- เลือก --</option>
                                        <option value="1">รับหน้างาน</option>
                                        <option value="2">จัดส่งไปรษณีย์</option>
                                    </select>
                                    <div class="invalid-feedback">กรุณาเลือกการจัดส่ง</div>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button class="btn btn-dark btn-lg rounded-pill">
                                    สมัครเข้าร่วมการแข่งขัน
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap validation -->
    <script>
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>

</body>

</html>