@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-10 max-w-lg">
    <h1 class="text-2xl font-bold mb-6">Edit Product</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="bg-white p-6 rounded shadow-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block mb-1 font-semibold">Product Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" 
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label for="quantity" class="block mb-1 font-semibold">Quantity</label>
            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity) }}" 
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label for="price" class="block mb-1 font-semibold">Price</label>
            <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" 
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="flex justify-between">
            <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</a>
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update Product</button>
        </div>
    </form>
</div>
@endsection
