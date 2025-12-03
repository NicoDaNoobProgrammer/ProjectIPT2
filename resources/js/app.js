import './bootstrap';

const app = {
    products: [],
    editingId: null,
    searchTerm: '',

    async init() {
        this.cacheElements();
        this.bindEvents();
        await this.loadProducts();
    },

    cacheElements() {
        this.productList = document.getElementById('product-list');
        this.productForm = document.getElementById('product-form');
        this.searchInput = document.getElementById('search-input');
        this.nameInput = document.getElementById('name');
        this.quantityInput = document.getElementById('quantity');
        this.priceInput = document.getElementById('price');
        this.submitBtn = document.getElementById('submit-btn');
        this.formTitle = document.getElementById('form-title');
    },

    bindEvents() {
        this.productForm.addEventListener('submit', (e) => this.handleSubmit(e));
        this.searchInput.addEventListener('input', (e) => this.handleSearch(e));
    },

    async loadProducts() {
        try {
            const url = this.searchTerm 
                ? `/api/products?search=${encodeURIComponent(this.searchTerm)}`
                : '/api/products';
            const response = await window.axios.get(url);
            this.products = response.data;
            this.render();
        } catch (error) {
            console.error('Error loading products:', error);
            alert('Failed to load products');
        }
    },

    render() {
        this.productList.innerHTML = this.products
            .map(product => `
                <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">${product.name}</h3>
                            <p class="text-gray-600 mt-2">
                                <span class="font-semibold">Quantity:</span> ${product.quantity}
                            </p>
                            <p class="text-gray-600">
                                <span class="font-semibold">Price:</span> $${parseFloat(product.price).toFixed(2)}
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button 
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium transition"
                                onclick="window.app.editProduct(${product.id})"
                            >
                                Edit
                            </button>
                            <button 
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium transition"
                                onclick="window.app.deleteProduct(${product.id})"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            `)
            .join('');
    },

    async handleSubmit(e) {
        e.preventDefault();

        const formData = {
            name: this.nameInput.value.trim(),
            quantity: parseInt(this.quantityInput.value),
            price: parseFloat(this.priceInput.value),
        };

        if (!formData.name || isNaN(formData.quantity) || isNaN(formData.price)) {
            alert('Please fill in all fields correctly');
            return;
        }

        try {
            if (this.editingId) {
                const response = await window.axios.put(`/api/products/${this.editingId}`, formData);
                console.log('Product updated successfully:', response.data);
                alert('Product updated successfully');
                this.editingId = null;
            } else {
                const response = await window.axios.post('/api/products', formData);
                console.log('Product added successfully:', response.data);
                alert('Product added successfully');
            }
            this.resetForm();
            await this.loadProducts();
        } catch (error) {
            console.error('Error saving product:', error);
            if (error.response && error.response.data) {
                console.error('Server error details:', error.response.data);
                alert(`Failed to save product: ${JSON.stringify(error.response.data)}`);
            } else {
                alert('Failed to save product: ' + error.message);
            }
        }
    },

    editProduct(id) {
        const product = this.products.find(p => p.id === id);
        if (!product) return;

        this.editingId = id;
        this.nameInput.value = product.name;
        this.quantityInput.value = product.quantity;
        this.priceInput.value = product.price;
        this.formTitle.textContent = 'Edit Product';
        this.submitBtn.textContent = 'Update Product';
        this.productForm.scrollIntoView({ behavior: 'smooth' });
    },

    async deleteProduct(id) {
        if (!confirm('Are you sure you want to delete this product?')) return;

        try {
            const response = await window.axios.delete(`/api/products/${id}`);
            console.log('Product deleted successfully, response:', response.status);
            alert('Product deleted successfully');
            await this.loadProducts();
        } catch (error) {
            console.error('Error deleting product:', error);
            if (error.response && error.response.data) {
                console.error('Server error details:', error.response.data);
                alert(`Failed to delete product: ${JSON.stringify(error.response.data)}`);
            } else {
                alert('Failed to delete product: ' + error.message);
            }
        }
    },

    handleSearch(e) {
        this.searchTerm = e.target.value;
        this.loadProducts();
    },

    resetForm() {
        this.productForm.reset();
        this.editingId = null;
        this.formTitle.textContent = 'Add New Product';
        this.submitBtn.textContent = 'Add Product';
    }
};

// Make app globally accessible
window.app = app;

document.addEventListener('DOMContentLoaded', () => app.init());
