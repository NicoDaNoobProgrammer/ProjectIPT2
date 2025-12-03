<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit & Delete Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        button { padding: 10px 20px; margin: 5px; }
    </style>
</head>
<body>
    <h1>Edit & Delete Functionality Test</h1>
    
    <div class="test-section">
        <h2>API Status Check</h2>
        <p id="status">Loading...</p>
    </div>

    <div class="test-section">
        <h2>Products List</h2>
        <div id="products-list"></div>
    </div>

    <script>
        // Test API endpoints
        async function testAPI() {
            try {
                // Check if we can GET products
                const response = await fetch('/api/products');
                const products = await response.json();
                
                document.getElementById('status').innerHTML = 
                    `<span class="success">✓ API is working! Found ${products.length} products</span>`;
                
                // Display products with test buttons
                let html = '<table style="border-collapse: collapse; width: 100%;">';
                html += '<tr style="background: #f0f0f0;"><th style="border: 1px solid #ddd; padding: 10px;">Name</th><th style="border: 1px solid #ddd; padding: 10px;">Qty</th><th style="border: 1px solid #ddd; padding: 10px;">Price</th><th style="border: 1px solid #ddd; padding: 10px;">Actions</th></tr>';
                
                products.forEach(product => {
                    html += `<tr style="border: 1px solid #ddd;">
                        <td style="border: 1px solid #ddd; padding: 10px;">${product.name}</td>
                        <td style="border: 1px solid #ddd; padding: 10px;">${product.quantity}</td>
                        <td style="border: 1px solid #ddd; padding: 10px;">$${product.price}</td>
                        <td style="border: 1px solid #ddd; padding: 10px;">
                            <button onclick="testEdit(${product.id}, '${product.name}')">Test Edit</button>
                            <button onclick="testDelete(${product.id}, '${product.name}')">Test Delete</button>
                        </td>
                    </tr>`;
                });
                html += '</table>';
                
                document.getElementById('products-list').innerHTML = html;
            } catch (error) {
                document.getElementById('status').innerHTML = 
                    `<span class="error">✗ API Error: ${error.message}</span>`;
            }
        }

        async function testEdit(id, name) {
            const newName = prompt(`Edit product "${name}":`, name + ' (EDITED)');
            if (!newName) return;

            try {
                const response = await fetch(`/api/products/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        name: newName,
                        quantity: 50,
                        price: 99.99
                    })
                });

                if (response.ok) {
                    alert('✓ Product updated successfully!');
                    testAPI();
                } else {
                    alert('✗ Update failed with status: ' + response.status);
                }
            } catch (error) {
                alert('✗ Error: ' + error.message);
            }
        }

        async function testDelete(id, name) {
            if (!confirm(`Delete product "${name}"?`)) return;

            try {
                const response = await fetch(`/api/products/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });

                if (response.ok || response.status === 204) {
                    alert('✓ Product deleted successfully!');
                    testAPI();
                } else {
                    alert('✗ Delete failed with status: ' + response.status);
                }
            } catch (error) {
                alert('✗ Error: ' + error.message);
            }
        }

        // Run test on page load
        testAPI();
    </script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>
