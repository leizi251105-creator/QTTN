<!-- Thêm Bootstrap để có giao diện đẹp -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .product-card { border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: 0.3s; border: none; }
    .product-card:hover { transform: translateY(-5px); }
    .product-img { border-radius: 15px 15px 0 0; height: 200px; object-fit: cover; }
    .price { color: #198754; font-weight: bold; font-size: 1.2rem; }
    .btn-cart { border: 1px solid #198754; color: #198754; border-radius: 10px; }
    .btn-cart:hover { background-color: #198754; color: white; }
</style>

<?php
include "../config/db.php"; // Kết nối CSDL

$sql = "SELECT * FROM thuoc ORDER BY id DESC"; 
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
    <div class="row">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <!-- Kiểm tra và hiển thị ảnh -->
                    <img src="../img/<?php echo $row['hinh_anh']; ?>" class="card-img-top product-img" alt="Thuốc">
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['ten_thuoc']; ?></h5>
                        
                        <!-- Lưu ý: Kiểm tra đúng tên cột 'gia' trong DB của bạn -->
                        <p class="price">
                            <?php echo isset($row['gia_ban']) ? number_format($row['gia_ban']) : '0'; ?>đ
                        </p>
                        
                        <div class="d-grid">
                            <a href="#" class="btn btn-cart">
                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!DOCTYPE html>

<html class="light" lang="vi"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Manrope:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "tertiary-fixed-dim": "#bccac5",
                    "inverse-on-surface": "#ebf1ff",
                    "on-tertiary-fixed": "#121e1b",
                    "on-tertiary": "#ffffff",
                    "surface-tint": "#006d43",
                    "on-primary": "#ffffff",
                    "surface-container-highest": "#d8e3fa",
                    "on-secondary": "#ffffff",
                    "on-secondary-container": "#003370",
                    "surface-container-lowest": "#ffffff",
                    "surface-dim": "#cfdaf1",
                    "tertiary-fixed": "#d8e6e1",
                    "on-tertiary-container": "#222e2b",
                    "tertiary": "#54615d",
                    "inverse-surface": "#263142",
                    "on-surface-variant": "#3d4a41",
                    "on-primary-container": "#00331d",
                    "tertiary-container": "#889692",
                    "surface": "#f9f9ff",
                    "on-primary-fixed": "#002111",
                    "primary-fixed": "#78fbb6",
                    "on-error": "#ffffff",
                    "on-secondary-fixed": "#001a40",
                    "on-surface": "#111c2c",
                    "surface-variant": "#d8e3fa",
                    "inverse-primary": "#59de9b",
                    "background": "#f9f9ff",
                    "surface-container-high": "#dee8ff",
                    "surface-container-low": "#f0f3ff",
                    "on-secondary-fixed-variant": "#004491",
                    "secondary-container": "#659dfe",
                    "on-background": "#111c2c",
                    "secondary-fixed-dim": "#acc7ff",
                    "outline": "#6d7a70",
                    "secondary-fixed": "#d7e2ff",
                    "on-tertiary-fixed-variant": "#3d4946",
                    "primary-fixed-dim": "#59de9b",
                    "on-primary-fixed-variant": "#005232",
                    "error-container": "#ffdad6",
                    "secondary": "#115cb9",
                    "error": "#ba1a1a",
                    "primary-container": "#00a86b",
                    "surface-bright": "#f9f9ff",
                    "on-error-container": "#93000a",
                    "outline-variant": "#bccabe",
                    "primary": "#006d43",
                    "surface-container": "#e7eeff"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "sm": "12px",
                    "xl": "80px",
                    "md": "24px",
                    "xs": "4px",
                    "base": "8px",
                    "margin": "32px",
                    "lg": "48px",
                    "gutter": "24px"
            },
            "fontFamily": {
                    "label-sm": ["Inter"],
                    "h2": ["Manrope"],
                    "h1": ["Manrope"],
                    "h3": ["Manrope"],
                    "body-md": ["Inter"],
                    "body-lg": ["Inter"],
                    "caption": ["Inter"]
            },
            "fontSize": {
                    "label-sm": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.01em", "fontWeight": "500"}],
                    "h2": ["32px", {"lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "h1": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "h3": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bg-hero-pattern {
            background-color: #f9f9ff;
            background-image: radial-gradient(at 100% 0%, #d7e2ff 0px, transparent 50%), radial-gradient(at 0% 100%, #78fbb6 0px, transparent 50%);
            background-opacity: 0.1;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md antialiased">
<!-- TopAppBar -->
<header class="w-full sticky top-0 z-50 bg-white dark:bg-slate-950 border-b border-slate-100 dark:border-slate-800 shadow-[0_16px_32px_-12px_rgba(0,168,107,0.08)] font-manrope">
<div class="max-w-[1280px] mx-auto px-8 h-20 flex items-center justify-between">
<div class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 tracking-tight">TN Pharmacy</div>
<nav class="hidden md:flex items-center space-x-8">
<a class="text-emerald-600 dark:text-emerald-400 border-b-2 border-emerald-600 pb-1 font-semibold transition-all duration-200" href="#">Medicine</a>
<a class="text-slate-600 dark:text-slate-400 font-medium hover:text-emerald-500 dark:hover:text-emerald-300 transition-all duration-200" href="#">Supplements</a>
<a class="text-slate-600 dark:text-slate-400 font-medium hover:text-emerald-500 dark:hover:text-emerald-300 transition-all duration-200" href="#">Personal Care</a>
<a class="text-slate-600 dark:text-slate-400 font-medium hover:text-emerald-500 dark:hover:text-emerald-300 transition-all duration-200" href="#">Medical Equipment</a>
</nav>
<div class="flex items-center space-x-6">
<a href="code.php?page=cart" class="text-slate-600 hover:text-emerald-600 active:scale-95 transition-transform">
        <span class="material-symbols-outlined">shopping_cart</span>
    </a>
<button class="text-slate-600 hover:text-emerald-600 active:scale-95 transition-transform">
<span class="material-symbols-outlined">account_circle</span>
</button>
</div>
</div>
</header>
<main class="content">
    <?php
    // Kiểm tra nếu người dùng nhấn vào giỏ hàng
    if (isset($_GET['page']) && $_GET['page'] === 'cart') {
        include "cart.php";
    } else{
      
    ?>


<!-- Hero Section -->
<section class="relative overflow-hidden bg-hero-pattern py-20 md:py-32">
<div class="max-w-[1280px] mx-auto px-8 grid md:grid-cols-2 gap-12 items-center">
<div class="z-10">
<span class="inline-block px-4 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm mb-6">
                        Tin cậy &amp; Chính xác
                    </span>
<h1 class="font-h1 text-h1 text-on-surface mb-6 leading-tight">
                        Chăm sóc sức khỏe <br/>
<span class="text-primary">gia đình bạn</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-lg">
                        Cung cấp dược phẩm chính hãng, tư vấn chuyên môn từ dược sĩ giàu kinh nghiệm. Sức khỏe của bạn là ưu tiên hàng đầu của chúng tôi.
                    </p>
<div class="flex flex-wrap gap-4">
<button class="bg-primary-container text-on-primary px-8 py-4 rounded-xl font-semibold shadow-lg hover:brightness-110 active:scale-95 transition-all flex items-center gap-2">
<span class="material-symbols-outlined">shopping_bag</span>
                            Mua ngay
                        </button>
<button class="border border-secondary text-secondary px-8 py-4 rounded-xl font-semibold hover:bg-secondary-fixed transition-all">
                            Xem danh mục
                        </button>
</div>
</div>
<div class="relative">
<div class="absolute -inset-4 bg-primary/10 rounded-full blur-3xl"></div>
<img alt="Healthcare Professional" class="relative z-10 rounded-3xl shadow-2xl w-full object-cover aspect-[4/3]" data-alt="A professional and friendly female pharmacist in a clean, brightly lit modern pharmacy setting, holding a digital tablet and smiling warmly. The environment is clinical yet welcoming with organized medicine shelves in a soft bokeh background. The lighting is high-key and airy, reflecting a trust-worthy healthcare atmosphere with a dominant palette of soft whites and medical greens." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSgmORvW31-vZrgiAC2-gDhZyPjHCE5GgOMyfHY3f09cjT1vacgJQYhflXIIaPD9LTKqUVO5FsCsoOF0dJePP9-_SZtxkkpvgE-YTX6Y0GgLP3xj0wfTkeg2y6YT58vMNMv9H4SJcGjmNQTOvKuXFMeiPwRAhWRLfQKGBX01GvxgxG0N1kFA64wf9bTwZedd8TVB-2zgZKiJdj1L4Caan6tsMborVTqu8MX8E7NWwVNkBUoGIrMfpVYh_KurHSj0h3cvjXUnBSELJp"/>
</div>
</div>
</section>
<section class="products-list">
             <?php include "hienthi.php"; ?>
        </section>

        <?php
    } 
    ?>
</main>
<!-- Commitments Section -->
<section class="py-12 bg-white">
<div class="max-w-[1280px] mx-auto px-8">
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 bg-surface-container-low p-8 rounded-3xl">
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">verified_user</span>
</div>
<div>
<h4 class="font-h3 text-body-md font-bold">100% chính hãng</h4>
<p class="text-caption text-on-surface-variant">Nguồn gốc rõ ràng, kiểm định nghiêm ngặt</p>
</div>
</div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
</div>
<div>
<h4 class="font-h3 text-body-md font-bold">Giao hàng nhanh</h4>
<p class="text-caption text-on-surface-variant">Giao trong 2h tại khu vực nội thành</p>
</div>
</div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">support_agent</span>
</div>
<div>
<h4 class="font-h3 text-body-md font-bold">Tư vấn tận tâm</h4>
<p class="text-caption text-on-surface-variant">Dược sĩ trực tuyến hỗ trợ 24/7</p>
</div>
</div>
</div>
</div>
</section>
<!-- Categories Bento -->
<section class="py-xl">
<div class="max-w-[1280px] mx-auto px-8">
<h2 class="font-h2 text-h2 text-center mb-12">Danh mục sản phẩm</h2>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="md:col-span-2 md:row-span-2 group relative overflow-hidden rounded-3xl bg-surface-container-highest min-h-[400px] cursor-pointer">
<img class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A clean, clinical close-up of various professional medicine packaging and blister packs arranged neatly on a white medical surface. The lighting is bright and sterile, emphasizing precision and safety. The color palette is composed of clinical whites, soft blues, and medicinal greens, creating a sense of reliability and pharmaceutical excellence." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBeBx3MdrnuKVY3M9FLg5XIZf1oFz6UMnZWYZETAoQbMIVBfiyGL8FXmIQo-KBuG_TpBIz5VwHbyQbZyfIIMUKh88GjGLVLt3corQbo1HE9eqAdiz3vZ3RNi-5wyRlnTW9HHfEXh-Vxip64Ev6RwhItUniGmKbJU8pXHlbmuWIuW8psVLWA8X2vGabA-w_JKiAIme8Aww8R-3rgF5HP_xfDzVMwGsWE1Vd_uYZu2MUtcRWBL10BZIqZw-xFHvNmLxV7PgWRgBy0byzM"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 via-transparent to-transparent"></div>
<div class="absolute bottom-0 left-0 p-8">
<h3 class="text-white font-h2 text-h3 mb-2">Thuốc kê đơn</h3>
<p class="text-white/80 font-body-md">Đáp ứng đầy đủ các loại thuốc điều trị chuyên sâu</p>
</div>
</div>
<div class="group relative overflow-hidden rounded-3xl bg-surface-container-highest aspect-square cursor-pointer">
<img class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A vibrant and healthy assortment of nutritional supplements, vitamins, and minerals displayed in a modern, lifestyle-oriented setting. Natural morning sunlight creates soft shadows, highlighting the clean design of the bottles. The aesthetic is wellness-focused, featuring fresh citrus accents and a bright, clean-room atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAkiusD3Siw6I2HvC71OPJVRBWlDaA-VPOni3H5ydsoYfhUQ88naFW2kIH_kvD_3ExgI1z53WFi_7L-aD-BkkxXL4TDyMRoOdcAlPUa5F7GLbFO7iNO5aspSMGuz4-dmC0fKnheOf-H4aMxQ4dPgBfwB6FSJhBmgZ9eMblIciGSXhp3c0P1Iln5323zU-baNDuPmg3e3fJ1VAS__idsC0yPk6Jv-QtwlPhXR5FsGMWZm5-4HlOnvb2AVey55SCuOkrA6YVBN1IGxbBX"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 via-transparent to-transparent"></div>
<div class="absolute bottom-0 left-0 p-6">
<h3 class="text-white font-h2 text-label-sm">Thực phẩm chức năng</h3>
</div>
</div>
<div class="group relative overflow-hidden rounded-3xl bg-surface-container-highest aspect-square cursor-pointer">
<img class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A serene display of premium personal care and skincare products including organic lotions and serums on a minimalist bathroom shelf. The lighting is soft and diffused, creating a spa-like, calming atmosphere. The focus is on purity and gentle care, with a neutral color palette and subtle green plant leaf shadows." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCouYOI7GJ9z-5VAYGh1ZjWNdDZVaPUaN2jCDwJo1phZ9AzR1h87t0xgo7RKlRFvfGgr0KgfBQW4KNGAAOmvQOQ8GN-XPL9iUJr6nCCCghNfLf5JRxL2dSqni0bHPqUifAAXkH8sOVn_yPkpCdW-bVvE48dXrvYKEg5P44C_-LdW3JBZOWGO6hWq0stdkEgR757fhdx4seXCUqZ0F1ZNi5daY7pOt5CN9EfPeqoj5Sw72g_ikSG1NLLjX8WEyecB9feeBYjBLAJFac1"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 via-transparent to-transparent"></div>
<div class="absolute bottom-0 left-0 p-6">
<h3 class="text-white font-h2 text-label-sm">Chăm sóc cá nhân</h3>
</div>
</div>
<div class="md:col-span-2 group relative overflow-hidden rounded-3xl bg-surface-container-highest h-[200px] cursor-pointer">
<img class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="Modern high-tech medical equipment including a digital blood pressure monitor and a stethoscope on a clean medical desk. The image emphasizes technological precision and health monitoring. The aesthetic is professional and modern, with a focus on trust blue and clinical white tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAwWnSBIASOwKApbepC5a27rbQHh-erttwPjDJywmeqrMZ7S-tOjZlPCNMS_7gI1A_fY8gK6fz1f8fuukx8Yx-xAb8mEMZK_QoNZEn83ZnVbAYoSJgPYiG7w0bMj6QaVKLGzuTov9lRWFpd--nn2l3F8oP11UrPqc3cLtgrcTJJW0YoEL7Beyade8QH6Y2axwIh8q-_mM5HF_Nk5ShV1nwM5iUkOoTd6aXX4sVtjUwrFU3dYzGwuY-7re-lNH_XnIUaH1iANzP8IQzM"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 via-transparent to-transparent"></div>
<div class="absolute bottom-0 left-0 p-8">
<h3 class="text-white font-h2 text-h3 mb-2">Thiết bị y tế</h3>
</div>
</div>
</div>
</div>
</section>
<!-- Featured Products -->
<section class="py-xl bg-surface-container-lowest">
<div class="max-w-[1280px] mx-auto px-8">
<div class="flex items-end justify-between mb-12">
<div>
<h2 class="font-h2 text-h2 mb-4">Sản phẩm nổi bật</h2>
<p class="text-on-surface-variant font-body-md">Các dòng dược phẩm được tin dùng nhất</p>
</div>
<a class="text-primary font-semibold flex items-center gap-1 hover:underline" href="#">
                        Xem tất cả <span class="material-symbols-outlined">chevron_right</span>
</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
<?php include "hienthi.php"; ?>
</div>
<!-- Product Card 1 -->
<div class="bg-white p-6 rounded-2xl shadow-[0_16px_32px_-12px_rgba(0,0,0,0.05)] hover:shadow-xl transition-all group">
<div class="relative mb-6 rounded-xl overflow-hidden aspect-square bg-slate-50">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="Close-up of a premium pill bottle with a modern label design sitting on a clinical white surface. Soft ambient shadows and medical green accents define the professional feel. Bright, even lighting highlights the quality and safety of the product." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAS1kwGdcbFkQXPTbfSvuue0Hi7Wa9QwaOPaRTyhlhqPyUTZWSTGtDJJN4KKc_pgxhNZ9jnk6qoJ2CdSNlSIcOhVR9LbcY80UekdKauf2yLy6hwUUSJAPXVnWep1xX6aVG3278EuZLWHp6sM4ttxueEqho2hhV8J8blRH13hZKapT4KCcYVYsjjOI8ftRweJQn3xwDXiXexESUVuNeUnZCu1Kugn_byl-JHJqFn4TIUNcYejX9My7levjxIfgBMzYoHRN22yzZysSsC"/>
<span class="absolute top-3 left-3 bg-primary-container text-white text-caption px-3 py-1 rounded-full">Bán chạy</span>
</div>
<h3 class="font-h3 text-body-md mb-2 line-clamp-1">Vitamin C Premium 1000mg</h3>
<p class="text-primary font-bold text-lg mb-4">350.000đ</p>
<button class="w-full py-3 rounded-lg border border-primary text-primary font-semibold hover:bg-primary hover:text-white active:scale-95 transition-all flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                            Thêm vào giỏ
                        </button>
</div>
<!-- Product Card 2 -->
<div class="bg-white p-6 rounded-2xl shadow-[0_16px_32px_-12px_rgba(0,0,0,0.05)] hover:shadow-xl transition-all group">
<div class="relative mb-6 rounded-xl overflow-hidden aspect-square bg-slate-50">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="A box of allergy relief medicine on a clean surface with a healthcare theme. The branding is modern and clear. Lighting is bright and clinical, emphasizing a sense of relief and professional medical care." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAe_mYDM6jTNNtaHI7uGIoNbvG99iFMl2e8wGRXYR3XMMcpyon9cLWg62yAAnK9gjmc-5wYo6_Z2NJBRa7Cwp94pyWxg_-doYpv1a0HnlGYaXS1qFs8Cww7ktAflY_3Z65MHqKBzgxb9zXsruF-YeoWCP2Gv8MBhZxuuQ4wSNoWnev0r9uP0WNiNifzumQWjd17Zzrlr9yDjP_91S4UetEI5K2F9FY_D5UKYKHz6fcdZTrCJ4Z4RCr5kCl73h4zxLj1ijrCuyQZ4Nqg"/>
<span class="absolute top-3 left-3 bg-secondary text-white text-caption px-3 py-1 rounded-full">Mới về</span>
</div>
<h3 class="font-h3 text-body-md mb-2 line-clamp-1">Thuốc kháng Histamin Fexofen</h3>
<p class="text-primary font-bold text-lg mb-4">120.000đ</p>
<button class="w-full py-3 rounded-lg border border-primary text-primary font-semibold hover:bg-primary hover:text-white active:scale-95 transition-all flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                            Thêm vào giỏ
                        </button>
</div>
<!-- Product Card 3 -->
<div class="bg-white p-6 rounded-2xl shadow-[0_16px_32px_-12px_rgba(0,0,0,0.05)] hover:shadow-xl transition-all group">
<div class="relative mb-6 rounded-xl overflow-hidden aspect-square bg-slate-50">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="Digital thermometer for family healthcare use, presented in its sleek packaging on a white desk with clinical aesthetics. The lighting is high-key and professional, focusing on the precision of the medical instrument." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6rx6EbWhL6u8hTk5_Pu_QyyKad3TWJYprP-rIvhC-Euef18TvLkJghOIOzzub9Mv4n6J1L15JtGeNhhIM9HUii9RDT6xVKNt8eJpFnFBarH7HlUC8t6q8h-aaT_WuXewoB1fGeIsgXxPR3YX7_83YY7VfKThW1t-pnbUkDdvI_0RJpU2jgQKIxP-DUYCZ4WyHbzBN-vEFzcXhBLn5CH2h2qbyjHCsuAzOYKO8y5onN6Ltk8R2H9L6S6XR2GfT3hQs1naHrmdJvEkb"/>
</div>
<h3 class="font-h3 text-body-md mb-2 line-clamp-1">Nhiệt kế điện tử hồng ngoại</h3>
<p class="text-primary font-bold text-lg mb-4">450.000đ</p>
<button class="w-full py-3 rounded-lg border border-primary text-primary font-semibold hover:bg-primary hover:text-white active:scale-95 transition-all flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                            Thêm vào giỏ
                        </button>
</div>
<!-- Product Card 4 -->
<div class="bg-white p-6 rounded-2xl shadow-[0_16px_32px_-12px_rgba(0,0,0,0.05)] hover:shadow-xl transition-all group">
<div class="relative mb-6 rounded-xl overflow-hidden aspect-square bg-slate-50">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform" data-alt="A bottle of organic herbal supplement capsules on a textured light surface. The image uses soft natural lighting and features a sprig of a green plant next to it to emphasize the natural origin. The color scheme is earthy and calming, aligning with high-end wellness branding." src="https://lh3.googleusercontent.com/aida-public/AB6AXuASXwjvUdhRwwoQvtzgeyU_tErybnxR9RIVpcXvjnH_MwaNAOLybu8_IEhKvSLbmY5vSvgqti2nsLKVBS2c8z72x_Kb_dBZ44PnTwX19OcimBRxvrbC-BlPS7FHjDZpSPgY5ofbSXCleYS3IBph7VKxpDBpPFASm_zRJ7oN8g3IRwhIqsXAQg7uC9G5CSDqIBa_Dl-1gsucNz3aPkOyIF6oqCKJb63gC_KgnONlDRr_PT61JPexWEKuNVfDvcUSkh_kZ2c06STYqk82"/>
</div>
<h3 class="font-h3 text-body-md mb-2 line-clamp-1">Thực phẩm hỗ trợ gan Artichoke</h3>
<p class="text-primary font-bold text-lg mb-4">280.000đ</p>
<button class="w-full py-3 rounded-lg border border-primary text-primary font-semibold hover:bg-primary hover:text-white active:scale-95 transition-all flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                            Thêm vào giỏ
                        </button>
</div>
</div>
</div>
</section>
<!-- Pharmacist Consultation -->
<section class="py-xl">
<div class="max-w-[1280px] mx-auto px-8">
<div class="bg-secondary rounded-[40px] overflow-hidden flex flex-col md:flex-row items-center">
<div class="w-full md:w-1/2 p-12 lg:p-20 text-white">
<h2 class="font-h2 text-h1 mb-6">Tư vấn Dược sĩ</h2>
<p class="font-body-lg text-white/90 mb-10">
                            Bạn đang băn khoăn về liều dùng hay cách phối hợp thuốc? Đội ngũ dược sĩ chuyên môn cao của TN Pharmacy luôn sẵn sàng lắng nghe và giải đáp mọi thắc mắc của bạn một cách chính xác nhất.
                        </p>
<div class="flex flex-col gap-6">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined bg-white/20 p-3 rounded-full">call</span>
<div>
<p class="text-caption text-white/70">Hotline tư vấn miễn phí</p>
<p class="font-bold text-xl">1800 1234</p>
</div>
</div>
<button class="bg-white text-secondary px-8 py-4 rounded-xl font-bold hover:bg-secondary-fixed transition-all w-fit active:scale-95">
                                Chat với Dược sĩ ngay
                            </button>
</div>
</div>
<div class="w-full md:w-1/2 relative h-[400px] md:h-full min-h-[500px]">
<img class="absolute inset-0 w-full h-full object-cover" data-alt="A portrait of a highly professional pharmacist in a crisp white lab coat, standing confidently in a modern pharmacy. The background features clean, organized glass shelves with medicinal products. The lighting is bright and soft, creating a trustful and approachable image of healthcare expertise. The color palette emphasizes clean whites and professional medical greens." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBNl0-XfGiYGQdJh7aLSL1xkAhjYZsGhEVNzHVUTCKt_mcXFfQFntInAMtKv5r_bTHPjfgAyTrQEbXcoPENm5pTKyIqzVO22oBV5pyjvuFPpHGe_JiK4o5P6MrS1O5BR1S7LrYZ_DXSElzOu_iN97jCkUYxD6M-kAkmIrd4KfUEaplQm3-Gqp7LGBNY4LEzDGdh1LK1c-fPrpssJaujr1uv0rkljQbjwEHfOcslb1QxXP23ztFVTGIayxIDn4nmt7ORtrIA1pIiFVLq"/>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="w-full mt-20 bg-slate-50 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 font-manrope text-sm">
<div class="max-w-[1280px] mx-auto px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
<div class="space-y-6">
<div class="text-xl font-bold text-slate-800 dark:text-slate-100">TN Pharmacy</div>
<p class="text-slate-500 dark:text-slate-400">© 2024 TN Pharmacy. Reliability and Precision in Healthcare.</p>
<div class="flex space-x-4">
<span class="material-symbols-outlined text-emerald-600 cursor-pointer">social_leaderboard</span>
<span class="material-symbols-outlined text-emerald-600 cursor-pointer">public</span>
</div>
</div>
<div class="grid grid-cols-2 gap-4">
<div class="space-y-4">
<h5 class="font-bold text-slate-800 dark:text-slate-100">Dịch vụ</h5>
<nav class="flex flex-col space-y-2">
<a class="text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 underline decoration-2 underline-offset-4 transition-colors duration-200" href="#">Contact Us</a>
<a class="text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 underline decoration-2 underline-offset-4 transition-colors duration-200" href="#">Our Locations</a>
<a class="text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 underline decoration-2 underline-offset-4 transition-colors duration-200" href="#">Operating Hours</a>
</nav>
</div>
<div class="space-y-4">
<h5 class="font-bold text-slate-800 dark:text-slate-100">Pháp lý</h5>
<nav class="flex flex-col space-y-2">
<a class="text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 underline decoration-2 underline-offset-4 transition-colors duration-200" href="#">Terms of Service</a>
<a class="text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 underline decoration-2 underline-offset-4 transition-colors duration-200" href="#">Privacy Policy</a>
</nav>
</div>
</div>
<div class="space-y-6">
<h5 class="font-bold text-slate-800 dark:text-slate-100">Đăng ký nhận tin</h5>
<p class="text-slate-500 dark:text-slate-400">Nhận thông tin ưu đãi và kiến thức sức khỏe mới nhất.</p>
<div class="flex gap-2">
<input class="flex-1 bg-white border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Email của bạn" type="email"/>
<button class="bg-emerald-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-emerald-700 transition-all">Gửi</button>
</div>
</div>
</div>
</footer>
</body></html>