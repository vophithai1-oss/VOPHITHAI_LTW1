<?php 
function formatPrice($price, $currency = ' VNĐ')
{
    return number_format($price, 0, ',', '.') . $currency;
}
function getTotalQuantity($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total +=$product['quantity'];
    }
    return $total;
}
function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total +=$product['quantity'] * $product['price'];
    }
    return $total;
}
function showproductTable($products,$tableTitle = 'Danh sách sản phẩm')
{
    echo "<h3 class='mt-4 mb-3'>$tableTitle</h3>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
    <thead class='table-dark'>
        <tr>
            <th width='60'>STT</th>
            <th width='120'>Mã SP</th>
            <th>Tên sản phẩm</th>
            <th width='120'>Số lượng</th>
            <th width='180' class='text-end'>Giá Nhập</th>
        </tr>
    </thead>
    <tbody>
    ";
    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td> {$product['id']}</td>";
        echo "<td> {$product['proname']}</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price']) . "</td>";
        echo "</tr>";
    }
    echo "
        </tbody>
        <tfoot class='table-warning fw-bold'>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>" . getTotalQuantity($products) . "</td>
                <td></td>
            </tr>
        |</tfoot>
    ";
    echo "</table>";
}
$products_C1 = [
    ["id"=>"LT001","proname"=>"Laptop Dell XPS 13","quantity"=>5,"price"=>30000000],
    ["id"=>"LT002","proname"=>"Laptop MacBook Pro 16","quantity"=>3,"price"=>60000000],
    ["id"=>"LT003","proname"=>"Laptop HP Spectre x360","quantity"=>7,"price"=>35000000],
    ["id"=>"LT004","proname"=>"Laptop Lenovo ThinkPad X1 Carbon","quantity"=>4,"price"=>40000000],
    ["id"=>"LT005","proname"=>"Laptop Asus ROG Zephyrus G14","quantity"=>6,"price"=>45000000],
    ["id"=>"LT006","proname"=>"Laptop Acer Swift 3","quantity"=>8,"price"=>25000000],
    ["id"=>"LT007","proname"=>"Laptop Microsoft Surface Laptop 4","quantity"=>2,"price"=>55000000],
    ["id"=>"LT008","proname"=>"Laptop Razer Blade 15","quantity"=>5,"price"=>70000000],
    ["id"=>"LT009","proname"=>"Laptop MSI GS66 Stealth","quantity"=>3,"price"=>65000000],
    ["id"=>"LT010","proname"=>"Laptop Samsung Galaxy Book Pro 360","quantity"=>4,"price"=>50000000]
];
$products_C2 = [
    ["id"=>"PK001","proname"=>"Chuột Logitech MX Master 3","quantity"=>10,"price"=>2000000],
    ["id"=>"PK002","proname"=>"Bàn phím cơ Corsair K95 RGB Platinum","quantity"=>5,"price"=>4000000],
    ["id"=>"PK003","proname"=>"Tai nghe không dây Sony WH-1000XM4","quantity"=>8,"price"=>6000000],
    ["id"=>"PK004","proname"=>"Ổ cứng SSD Samsung 970 EVO Plus 1TB","quantity"=>6,"price"=>3000000],
    ["id"=>"PK005","proname"=>"Màn hình Dell UltraSharp U2720Q 27 inch 4K","quantity"=>4,"price"=>12000000],
    ["id"=>"PK006","proname"=>"Webcam Logitech C920 HD Pro","quantity"=>7,"price"=>2500000],
    ["id"=>"PK007","proname"=>"Loa Bluetooth JBL Flip 5","quantity"=>9,"price"=>1500000],
    ["id"=>"PK008","proname"=>"Bộ sạc không dây Anker PowerWave Pad Qi-Certified 10W Max","quantity"=>12,"price"=>500000],
    ["id"=>"PK009","proname"=>"Bàn di chuột Razer Goliathus Extended Chroma","quantity"=>3,"price"=>1000000],
    ["id"=>"PK010","proname"=>"Tay cầm chơi game Xbox Wireless Controller","quantity"=>6,"price"=>2000000],
];
?>
<main class="container my-5">
    <section class="mb-5">
        <?php showproductTable($products_C1, "Danh sách sản phẩm C1"); ?>
    </section>
    <section class="mb-5">
        <?php showproductTable($products_C2, "Danh sách sản phẩm C2"); ?>
    </section>
    <section class="mb-5">
        <h2>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ducimus qui, voluptatum atque minus architecto in sapiente nulla alias eius nisi animi commodi incidunt voluptatem quaerat possimus! Modi earum iusto tempore.</h2>
    </section>
</main>