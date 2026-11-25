<?php
    $menus=["Trang chủ","Tin tức","Liên hệ","Giới thiệu"];
    $subjects = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
    $students = [ ["id" => "SV001", "name" => "Nguyễn Văn An", "gender" => "Nam", "class" => "CNTT1"],
                  ["id" => "SV002", "name" => "Trần Thị Bình", "gender" => "Nữ", "class" => "CNTT2"],
                  ["id" => "SV003", "name" => "Lê Văn Cường", "gender" => "Nam", "class" => "CNTT1"],
                  ["id" => "SV004", "name" => "Phạm Thị Dung", "gender" => "Nữ", "class" => "CNTT3"]
                ];
    $faculties = [
                    "Công nghệ thông tin",
                    "Quản trị kinh doanh",
                    "Kế toán",
                    "Ngôn ngữ Anh"
                 ];
    $classes = [
                    "A1" => "CNTT1",
                    "A2" => "CNTT2",
                    "A3" => "CNTT3",
                    "A4" => "CNTT4"
                ];
    $genders = ["Nam", "Nữ", "Khác"];
    $hobbies = [
                    "LT" => "Lập trình",
                    "DS" => "Đọc sách",
                    "AN" => "Âm nhạc",
                    "DL" => "Du lịch",
                    "TT" => "Thể thao"
                ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        /* === menus === */
        nav{
            background: blue;
        }
        nav ul{
            display: flex;
            list-style: none;
        }
        nav li{
            flex: 1;
        }
        nav a{
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px;
            text-align: center;
        }
        nav ul li:hover{
            background: #084298;
        }
        /* === danh sach === */
        .s1{
            max-width: 500px;
            margin: 20px auto;
            padding: 15px;
            background: white;
            box-shadow: 0 0 10px gray;
        }
        .s1 h3{
            text-align: center;
            color: #0d6efd;
            margin-bottom: 10px; 
        }
        .s1 ul{
            list-style: none;
        }
        .s1 li{
            margin: 10px;
            padding: 10px;
            background: #e7f1ff;
            border-left: solid 5px #0d6efd;
            border-radius: 5px;
            transition: .3s;
        }
        .s1 li:hover{
            background: #cfe2ff;
            transform: translateX(8px);
        }
        /* === table === */
        .s2{
            max-width: 1000px;
            margin: 20px auto;
            padding: 15px;
            background: white;
            box-shadow: 0 0 10px gray;
        }
        .s2 table{
            width: 100%;
            text-align: center;
            border-collapse: collapse;
        }
        .s2 table th{
            padding: 10px;
            margin: 10px;
            background: #0d6efd;
            color: #e7f1ff;
            border: 1px solid black;
        }
        .s2 table td{
            padding: 10px;
            margin: 10px;
            border: 1px solid black;
        }
        .s2 table tr:nth-child(even){
            background-color: #e3ecf8;
        }
        .s2 table tr:hover{
            background-color: #9abff8;
        }
    </style>
</head>
<body>
    <!-- menus -->
    <nav>
        <ul>
            <?php foreach ($menus as $menus) { ?>
                <li>
                    <a href=""><?php echo $menus ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>

    <!-- Danh sach -->
    <section class = "s1">
        <h3>Danh sách ngôn ngữ sử dụng trong môn học</h3>
        <ul>
            <?php foreach ($subjects as $subjects) { ?>
                <li><?php echo $subjects ?></li>
            <?php } ?>
        </ul>
    </section>

    <!-- table -->
    <section class = "s2">
        <h3>Danh sách sinh viên</h3>
        <table>
        <tr>
            <th>STT</th>
            <th>Mã sinh viên</th>
            <th>Họ và tên</th>
            <th>Giới tính</th>
            <th>Lớp</th>
        </tr>
        <?php foreach ($students as $index => $students) { ?>
        <tr>
            <td><?php echo $index + 1?></td>
            <td><?php echo $students["id"]?></td>
            <td><?php echo $students["name"]?></td>
            <td><?php echo $students["gender"]?></td>
            <td><?php echo $students["class"]?></td>
        </tr>
        <?php } ?>
        </table>
    </section>

    <!-- Form -->
     <section class = "s3">
        <form action="#">
            <div>
                <label>Họ và tên</label>
                <input type="text">
            </div>
            <div>
                <label>Khoa</label>
                <select name="Khoa">
                    <?php foreach ($faculties as $faculties) { ?>
                        <option><?php echo $faculties?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label>Lớp</label>
                <select name="Lop">
                    <!--  -->
                    <?php foreach ($classes as $key => $class) { ?>
                        <option value="<?php echo $key ?>">
                            <?php echo $class ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label>Giới tính</label>
                <?php foreach($genders as $genders) {?>
                    <label>
                        <input type="radio" name="gender" values="<?php echo $genders ?>">
                        <?php echo $genders ?>
                    </label>
                <?php } ?>
            </div>
            <div>
                <label>Sở thích</label>
                <?php foreach($hobbies as $key => $hobbies) {?>
                    <label>
                        <input type="checkbox" name="hobbies[]" values="<?php echo $key ?>">
                        <?php echo $hobbies ?>
                    </label>
                <?php } ?>
            </div>
        </form>
     </section>
</body>
</html>
