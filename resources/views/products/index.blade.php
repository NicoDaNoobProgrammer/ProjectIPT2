@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-6">Product Inventory</h1>

    <!-- Search form -->
    <form action="{{ route('products.index') }}" method="GET" class="mb-4 flex space-x-2">
        <input type="text" name="search" placeholder="Search by name" value="{{ request('search') }}" 
               class="border rounded px-2 py-1 flex-1">
        <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded">Search</button>
        <a href="{{ route('products.create') }}" class="bg-green-500 text-white px-4 py-1 rounded">Add Product</a>
    </form>

    <!-- Success message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Product table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="text-left px-4 py-2 border-r">ID</th>
                    <th class="text-left px-4 py-2 border-r">Name</th>
                    <th class="text-left px-4 py-2 border-r">Quantity</th>
                    <th class="text-left px-4 py-2 border-r">Price</th>
                    <th class="text-left px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2 border-r">{{ $product->id }}</td>
                        <td class="px-4 py-2 border-r">{{ $product->name }}</td>
                        <td class="px-4 py-2 border-r">{{ $product->quantity }}</td>
                        <td class="px-4 py-2 border-r">${{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('products.edit', $product->id) }}" 
                               class="bg-yellow-400 px-2 py-1 rounded text-white mr-2">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Are you sure?')" 
                                        class="bg-red-500 px-2 py-1 rounded text-white">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-4 py-6">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
