@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')

<div class="dashboard-stats">

```
<div class="stat-box blue">
    <div>
        <span>Total Produk</span>
        <h2>{{ $stats['products'] }}</h2>
    </div>
    <div class="stat-icon">📦</div>
</div>

<div class="stat-box purple">
    <div>
        <span>Total Pembeli</span>
        <h2>{{ $stats['buyers'] }}</h2>
    </div>
    <div class="stat-icon">👥</div>
</div>

<div class="stat-box orange">
    <div>
        <span>Total Pesanan</span>
        <h2>{{ $stats['orders'] }}</h2>
    </div>
    <div class="stat-icon">🛒</div>
</div>

<div class="stat-box green">
    <div>
        <span>Pendapatan</span>
        <h2>Rp{{ number_format($stats['revenue'],0,',','.') }}</h2>
    </div>
    <div class="stat-icon">💰</div>
</div>
```

</div>

<div class="admin-dashboard-grid">

```
<div class="admin-card">

    <div class="admin-card-title">
        <div>
            <h2>Pesanan Terbaru</h2>
            <span class="muted">Order masuk yang perlu dipantau admin</span>
        </div>

        <a class="btn btn-outline" href="{{ route('admin.orders.index') }}">
            Semua
        </a>
    </div>

    <div class="admin-table-wrap">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>No Order</th>
                    <th>Pembeli</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($latestOrders as $order)

                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                        </td>

                        <td>{{ $order->buyer_name }}</td>

                        <td>
                            <span class="badge badge-{{ $order->status }}">
                                {{ $order->statusLabel() }}
                            </span>
                        </td>

                        <td>
                            Rp{{ number_format($order->grand_total,0,',','.') }}
                        </td>

                        <td>
                            <a href="{{ route('admin.orders.show',$order) }}"
                               class="btn btn-outline">
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada pesanan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="admin-card">

    <div class="admin-card-title">
        <div>
            <h2>Stok Menipis</h2>
            <span class="muted">
                Produk dengan stok kurang dari 5
            </span>
        </div>
    </div>

    @forelse($lowStockProducts as $product)

        <div class="stock-item">

            <div class="mini-product">

                <div class="mini-thumb">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}"
                             alt="{{ $product->name }}">
                    @else
                        📦
                    @endif
                </div>

                <div>
                    <strong>{{ $product->name }}</strong>
                </div>

            </div>

            <span class="badge badge-cancelled">
                {{ $product->stock }}
            </span>

        </div>

    @empty

        <p class="muted">
            Tidak ada produk dengan stok menipis.
        </p>

    @endforelse

</div>
```

</div>

<style>

.dashboard-stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:25px;
}

.stat-box{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:25px;
    border-radius:20px;
    color:#fff;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
    transition:.3s;
}

.stat-box:hover{
    transform:translateY(-5px);
}

.stat-box span{
    font-size:14px;
    opacity:.9;
}

.stat-box h2{
    margin-top:8px;
    font-size:32px;
    font-weight:800;
}

.stat-icon{
    font-size:42px;
}

.blue{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
}

.purple{
    background:linear-gradient(135deg,#7c3aed,#a855f7);
}

.orange{
    background:linear-gradient(135deg,#ea580c,#f97316);
}

.green{
    background:linear-gradient(135deg,#059669,#10b981);
}

.admin-card{
    background:#fff;
    border-radius:20px;
    padding:24px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.admin-card-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.admin-card-title h2{
    margin:0;
    font-size:22px;
}

.admin-table-wrap{
    overflow-x:auto;
}

.admin-table{
    width:100%;
    border-collapse:collapse;
}

.admin-table th,
.admin-table td{
    padding:14px;
    border-bottom:1px solid #e5e7eb;
}

.admin-table th{
    background:#f8fafc;
    font-weight:700;
}

.admin-table tbody tr:hover{
    background:#f8fafc;
}

.stock-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid #e5e7eb;
}

.mini-product{
    display:flex;
    align-items:center;
    gap:12px;
}

.mini-thumb{
    width:55px;
    height:55px;
    border-radius:12px;
    overflow:hidden;
    background:#f1f5f9;
    display:flex;
    align-items:center;
    justify-content:center;
}

.mini-thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.text-center{
    text-align:center;
}

@media(max-width:1200px){

    .dashboard-stats{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:768px){

    .dashboard-stats{
        grid-template-columns:1fr;
    }

    .admin-dashboard-grid{
        grid-template-columns:1fr;
    }

    .admin-card-title{
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
    }

}

</style>

@endsection
