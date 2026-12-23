<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student = new Student(
        $_POST["studentCode"],
        $_POST["fullName"],
        $_POST["phone"],
        $_POST["gender"]
    );
    if ($studentDAO->insert($student)) {
        header("Location: student_index.php");
        exit;
    }
    else {
        $message = "Thêm sinh viên thất bại!";
    }
}
?>
<div class="container mt-4">
<h2>Thêm sinh viên</h2>
<?php if(isset($message)){?>
<div class="alert alert-danger">
    <?=$message?>
</div>
<?php } ?>
<form method="post">
    <div class="mb-3">
        <label>Mã sinh viên</label>
        <input type="text"
        name="studentCode"
        class="form-control"
        required>
    </div>
    <div class="mb-3">
        <label>Giới tính</label>
        <div class="form-check">
            <input 
            class="form-check-input"
            type="radio"
            name="gender"
            value="Nam"
            required>

        </div>
    </div>
</form>
</div>