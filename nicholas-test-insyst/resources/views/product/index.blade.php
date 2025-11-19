@extends('layouts.app')
@section('title', 'Product List')
@section('content')
<h2 class="mb-3">Product List</h2>
<!-- Tombol Tambah Produk -->
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addProductModal">
    Tambah Produk
</button>
<!-- Tabel Produk -->
<div class="card p-3 shadow-sm">
    <table id="productTable" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price (Rp)</th>
                <th>Stock</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            {{-- Dummy data --}}
            <tr>
                <td>1</td>
                <td>Product A</td>
                <td>15000</td>
                <td>20</td>
                <td>2025-01-01</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Product B</td>
                <td>32000</td>
                <td>10</td>
                <td>2025-01-02</td>
            </tr>
        </tbody>
    </table>
</div>

@include('product.modal')

@endsection
