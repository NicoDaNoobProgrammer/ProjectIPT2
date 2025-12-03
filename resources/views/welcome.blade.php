<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Inventory Manager</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-md">
            <div class="max-w-6xl mx-auto px-6 py-8">
                <h1 class="text-4xl font-bold text-gray-900">Product Inventory Manager</h1>
                <p class="text-gray-600 mt-2">Manage your product inventory efficiently</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-6xl mx-auto px-6 py-12">
            <!-- Form Section -->
            <div class="bg-white rounded-lg shadow-md p-8 mb-12">
                <h2 id="form-title" class="text-2xl font-bold text-gray-900 mb-6">Add New Product</h2>
                <form id="product-form" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                            <input 
                                type="text" 
                                id="name" 
                                required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Enter product name"
                            >
                        </div>
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                            <input 
                                type="number" 
                                id="quantity" 
                                min="0" 
                                required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Enter quantity"
                            >
                        </div>
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price *</label>
                            <input 
                                type="number" 
                                id="price" 
                                min="0" 
                                step="0.01" 
                                required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Enter price"
                            >
                        </div>
                    </div>
                    <button 
                        id="submit-btn"
                        type="submit" 
                        class="w-full md:w-auto bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-lg transition duration-200"
                    >
                        Add Product
                    </button>
                </form>
            </div>

            <!-- Search Section -->
            <div class="mb-8">
                <input 
                    type="text" 
                    id="search-input" 
                    placeholder="Search products by name..." 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg"
                >
            </div>

            <!-- Products Grid -->
            <div id="product-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Products will be rendered here by JavaScript -->
            </div>
        </main>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
