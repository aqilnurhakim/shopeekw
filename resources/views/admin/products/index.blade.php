@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk')

@section('content')
    <div class="admin-toolbar">
        <form method="GET" class="admin-search">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk berdasarkan nama...">
            <button>Cari</button>
        </form>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="mini-product">
                                <div class="mini-thumb">
                                    @if($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                    @else
                                        📦
                                    @endif
                                </div>
                                <div><strong>{{ $product->name }}</strong><br><span class="muted">{{ Str::limit($product->description, 65) }}</span></div>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="badge {{ $product->is_active ? 'badge-completed' : 'badge-cancelled' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="actions">
                            <a class="btn btn-outline" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:18px">{{ $products->links() }}</div>
@endsection
