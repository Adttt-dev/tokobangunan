
@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h2>Edit Produk</h2>

    <div class="card shadow-sm border-0 mt-3">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.products._form')
            </form>
        </div>
    </div>
</div>
@endsection
