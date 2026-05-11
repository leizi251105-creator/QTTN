<?php
include "../config/db.php"; 

// Truy vấn lấy danh sách thuốc mới nhất
$sql = "SELECT * FROM thuoc ORDER BY id DESC"; 
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        // Lấy dữ liệu và xử lý giá hiển thị
        $ten_thuoc = $row['ten_thuoc'];
        $gia_ban = isset($row['gia_ban']) ? number_format($row['gia_ban']) : '0';
        $hinh = $row['hinh'];
?>
        <!-- Cấu trúc Card sản phẩm từ giao diện  -->
        <div class="bg-white p-6 rounded-2xl shadow-[0_16px_32px_-12px_rgba(0,0,0,0.05)] hover:shadow-xl transition-all group">
            <div class="relative mb-6 rounded-xl overflow-hidden aspect-square bg-slate-50">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform" 
                     src="../images/<?php echo $hinh; ?>" 
                     alt="<?php echo $ten_thuoc; ?>">
                
                <span class="absolute top-3 left-3 bg-secondary text-white text-[12px] px-3 py-1 rounded-full">Sản phẩm</span>
            </div>
            <h3 class="font-semibold text-[16px] mb-2 line-clamp-1"><?php echo $ten_thuoc; ?></h3>
            <p class="text-emerald-600 font-bold text-lg mb-4"><?php echo $gia_ban; ?>đ</p>
            <button class="w-full py-3 rounded-lg border border-emerald-600 text-emerald-600 font-semibold hover:bg-emerald-600 hover:text-white active:scale-95 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                Thêm vào giỏ
            </button>
        </div>
<?php
    }
} else {
    echo "<p class='col-span-4 text-center text-slate-500'>Chưa có sản phẩm nào.</p>";
}
?>