<?php require __DIR__ . "/includes/header.php"; ?> 
<?php require_once __DIR__ . "/classes/student.php"; ?>
<?php 
$students = [
    new Student("SV001", "Nguyễn Văn A", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Trần Thị B", "Nữ", 2004, 9.0, 8.0, 9.5),
    new Student("SV003", "Lê Văn C", "Nam", 2005, 7.5, 8.0, 8.5),
];
?>

<main class="container my-5">
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Mã SV</th>
                    <th>Họ Tên</th>
                    <th>Giới tính</th>
                    <th>Năm sinh</th>
                    <th>Điểm HTML</th>
                    <th>Điểm CSS</th>
                    <th>Điểm PHP</th>
                    <th>Tổng điểm</th>
                    <th>Tuổi</th>
                    <th>Xếp Loại</th>
                    <th>Học Bổng</th>
                </tr>
            </thead>

            <tbody>
                <?php
                foreach ($students as $student){
                    $student -> showInfor();
                }
                ?>
            </tbody>
        </table>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?> 