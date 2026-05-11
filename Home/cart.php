<?php
session_start();

// 1. Giả lập dữ liệu giỏ hàng (Trong thực tế bạn sẽ lấy từ $_SESSION['cart'] hoặc Database)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [
        [
            'id' => '1',
            'name' => 'Viên sủi Berocca Performance vị Cam (Hộp 45 viên)',
            'price' => 435000,
            'quantity' => 1,
            'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?q=80&w=800&auto=format&fit=crop',
            'brand' => 'Bayer'
        ],
        [
            'id' => '2',
            'name' => 'Kem chống nắng La Roche-Posay Anthelios Invisible Fluid 50ml',
            'price' => 495000,
            'quantity' => 2,
            'image' => 'https://images.unsplash.com/photo-1617462137930-cfeb40d04847?q=80&w=800&auto=format&fit=crop',
            'brand' => 'La Roche-Posay'
        ]
    ];
}

$items = $_SESSION['cart'];

// 2. Tính tiền
$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = $subtotal > 500000 ? 0 : 30000;
$total = $subtotal + $shipping;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - TN Pharmacy</title>
    <!-- Sử dụng Tailwind CSS qua CDN để giữ nguyên style như bản React -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        .clinical-shadow { box-shadow: 0 10px 50px -12px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

<div class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-3xl font-bold text-slate-900">Giỏ hàng của bạn</h1>
            <a href="index.php" class="text-sm font-semibold text-emerald-600 hover:underline flex items-center space-x-1">
                <span>&larr; Tiếp tục mua hàng</span>
            </a>
        </div>

        <?php if (count($items) > 0): ?>
            <div class="grid lg:grid-cols-3 gap-10">
                <!-- Danh sách sản phẩm -->
                <div class="lg:col-span-2 space-y-4">
                    <?php foreach ($items as $item): ?>
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center clinical-shadow">
                            <div class="w-24 h-24 bg-slate-50 rounded-xl overflow-hidden shrink-0 border border-slate-100">
                                <img src="<?php echo $item['image']; ?>" alt="Product" class="w-full h-full object-contain p-2" />
                            </div>
                            
                            <div class="ml-5 flex-grow">
                                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mb-1"><?php echo $item['brand']; ?></p>
                                <h3 class="text-sm font-bold text-slate-900 mb-1"><?php echo $item['name']; ?></h3>
                                <p class="text-emerald-600 font-bold">
                                    <?php echo number_format($item['price'], 0, ',', '.'); ?>₫
                                </p>
                            </div>
                            
                            <div class="flex flex-col items-end space-y-3 ml-4">
                                <a href="remove_item.php?id=<?php echo $item['id']; ?>" class="text-slate-400 hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined">close</span>
                                </a>
                                <div class="flex items-center border border-slate-200 rounded-lg bg-slate-50 overflow-hidden">
                                    <a href="update_cart.php?id=<?php echo $item['id']; ?>&action=minus" class="p-1 px-2 hover:bg-white">-</a>
                                    <span class="w-8 text-center font-bold text-xs"><?php echo $item['quantity']; ?></span>
                                    <a href="update_cart.php?id=<?php echo $item['id']; ?>&action=plus" class="p-1 px-2 hover:bg-white">+</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Chính sách -->
                    <div class="p-6 bg-white rounded-2xl border border-slate-200 mt-8">
                        <div class="flex items-center space-x-3 mb-6">
                            <span class="material-symbols-outlined text-blue-500">shield_with_heart</span>
                            <div>
                                <h4 class="font-bold text-sm">Chính sách an tâm mua sắm</h4>
                                <p class="text-xs text-slate-500">Đổi trả dễ dàng, hoàn tiền nếu không đúng chất lượng.</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="material-symbols-outlined text-emerald-500">local_shipping</span>
                            <div>
                                <h4 class="font-bold text-sm">Giao hàng miễn phí</h4>
                                <p class="text-xs text-slate-500">Miễn phí giao hàng cho đơn hàng từ 500.000₫</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tổng kết đơn hàng -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-[2rem] border border-slate-200 p-8 clinical-shadow sticky top-24">
                        <h3 class="text-xl font-bold text-slate-900 mb-6">Tổng cộng</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500">Tạm tính (<?php echo count($items); ?> món)</span>
                                <span class="font-bold"><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500">Phí vận chuyển</span>
                                <span class="font-bold <?php echo $shipping == 0 ? 'text-blue-500' : ''; ?>">
                                    <?php echo $shipping == 0 ? 'Miễn phí' : number_format($shipping, 0, ',', '.') . '₫'; ?>
                                </span>
                            </div>
                            <hr />
                            <div class="flex justify-between items-center">
                                <span class="font-bold">Thành tiền</span>
                                <span class="text-2xl font-bold text-emerald-600"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                            </div>
                        </div>

                        <a href="checkout.php" class="w-full bg-emerald-600 text-white py-4 rounded-xl font-bold flex items-center justify-center space-x-2 hover:bg-emerald-700 transition-all uppercase tracking-wider text-sm">
                            <span>Tiến hành đặt hàng</span>
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Giỏ hàng trống -->
            <div class="bg-white rounded-[2rem] border border-slate-200 p-20 text-center flex flex-col items-center">
                <h2 class="text-2xl font-bold mb-2">Giỏ hàng đang trống</h2>
                <a href="index.php" class="bg-emerald-600 text-white px-10 py-4 rounded-xl font-bold mt-5">Về trang chủ</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>