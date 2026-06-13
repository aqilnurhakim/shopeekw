<?php $__env->startSection('title', 'MallKita - Belanja Online Modern'); ?>

<?php $__env->startSection('content'); ?>

<section class="market-hero">

```
<div class="market-hero-main">

    <span class="hero-badge">
        🔥 Marketplace Laravel 12
    </span>

    <h1>
        Belanja Mudah, Cepat & Aman di MallKita
    </h1>

    <p>
        Temukan berbagai produk pilihan dengan harga terbaik.
        Tambahkan ke keranjang, checkout dengan mudah,
        dan pantau status pesanan secara real-time.
    </p>

    <div class="actions">
        <a href="#produk" class="btn btn-primary">
            🛒 Mulai Belanja
        </a>

        <?php if(auth()->guard()->guest()): ?>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-light">
                👤 Daftar Sekarang
            </a>
        <?php endif; ?>
    </div>

    <div class="hero-metrics">

        <div class="hero-metric">
            <strong><?php echo e($products->total()); ?></strong>
            <span>Produk Aktif</span>
        </div>

        <div class="hero-metric">
            <strong><?php echo e($categories->count()); ?></strong>
            <span>Kategori</span>
        </div>

        <div class="hero-metric">
            <strong>24/7</strong>
            <span>Layanan</span>
        </div>

    </div>

</div>

<div class="market-promo-stack">

    <div class="promo-card orange">
        <h3>⚡ Checkout Cepat</h3>
        <p>
            Checkout lebih mudah dengan ringkasan pesanan,
            alamat pengiriman, dan metode pembayaran.
        </p>
    </div>

    <div class="promo-card dark">
        <h3>📦 Kelola Pesanan</h3>
        <p>
            Pantau status pesanan mulai dari diproses,
            dikirim hingga selesai.
        </p>
    </div>

</div>
```

</section>

<div class="section-title">

```
<div>
    <h2>📂 Kategori Produk</h2>
    <span class="muted">
        Pilih kategori yang ingin Anda lihat
    </span>
</div>
```

</div>

<div class="category-row">

```
<a
    href="<?php echo e(route('store.home')); ?>"
    class="category-chip <?php echo e(request('category') ? '' : 'active'); ?>"
>
    Semua Produk
</a>

<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <a
        href="<?php echo e(route('store.home',['category'=>$category->slug])); ?>"
        class="category-chip <?php echo e(request('category') === $category->slug ? 'active' : ''); ?>"
    >
        <?php echo e($category->name); ?>

    </a>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
```

</div>

<div id="produk" class="section-title">

```
<div>
    <h2>🛍 Produk Pilihan</h2>
    <span class="muted">
        Produk terbaik untuk kebutuhan Anda
    </span>
</div>

<span class="badge badge-pending">
    <?php echo e($products->total()); ?> Produk
</span>
```

</div>

<div class="grid grid-4">

```
<?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

    <?php echo $__env->make('store.partials.product-card', [
        'product' => $product
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

    <div class="card empty-product">
        <h3>📭 Produk Tidak Ditemukan</h3>
        <p>
            Coba pilih kategori lain atau ubah kata kunci pencarian.
        </p>
    </div>

<?php endif; ?>
```

</div>

<?php if($products->hasPages()): ?>

<div class="pagination-wrap">
    <?php echo e($products->links()); ?>

</div>

<?php endif; ?>

<style>

.market-hero{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
    margin-bottom:40px;
}

.market-hero-main{
    padding:50px;
    border-radius:24px;
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:#fff;
}

.hero-badge{
    display:inline-block;
    background:rgba(255,255,255,.15);
    padding:8px 16px;
    border-radius:999px;
    margin-bottom:18px;
}

.market-hero-main h1{
    font-size:48px;
    line-height:1.2;
    margin-bottom:18px;
}

.market-hero-main p{
    font-size:17px;
    opacity:.95;
}

.actions{
    display:flex;
    gap:12px;
    margin-top:25px;
}

.hero-metrics{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
    margin-top:35px;
}

.hero-metric{
    background:rgba(255,255,255,.12);
    padding:18px;
    border-radius:18px;
    text-align:center;
}

.hero-metric strong{
    display:block;
    font-size:24px;
}

.market-promo-stack{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.promo-card{
    border-radius:24px;
    padding:25px;
    color:#fff;
}

.promo-card.orange{
    background:linear-gradient(135deg,#f97316,#fb923c);
}

.promo-card.dark{
    background:linear-gradient(135deg,#111827,#374151);
}

.section-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin:35px 0 20px;
}

.section-title h2{
    margin:0;
}

.category-row{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:30px;
}

.category-chip{
    padding:12px 20px;
    border-radius:999px;
    background:#f1f5f9;
    text-decoration:none;
    color:#334155;
    font-weight:600;
    transition:.3s;
}

.category-chip:hover{
    background:#e2e8f0;
}

.category-chip.active{
    background:#2563eb;
    color:#fff;
}

.empty-product{
    grid-column:1/-1;
    text-align:center;
    padding:50px;
}

.pagination-wrap{
    margin-top:30px;
    display:flex;
    justify-content:center;
}

@media(max-width:1024px){

    .market-hero{
        grid-template-columns:1fr;
    }

}

@media(max-width:768px){

    .market-hero-main{
        padding:30px;
    }

    .market-hero-main h1{
        font-size:34px;
    }

    .hero-metrics{
        grid-template-columns:1fr;
    }

    .actions{
        flex-direction:column;
    }

}

</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mallkita-laravel12-marketplace\resources\views/store/home.blade.php ENDPATH**/ ?>