document.addEventListener('DOMContentLoaded', () => {
    const productsTableBody = document.getElementById('products-table-body');
    const addProductForm = document.getElementById('add-product-form');

    const fetchProducts = async () => {
        const response = await fetch('../api/products.php');
        const products = await response.json();

        productsTableBody.innerHTML = '';

        products.forEach(product => {
            const row = document.createElement('tr');
            const imageUrl = product.image_path.startsWith('http') ? product.image_path : `../${product.image_path}`;

            row.innerHTML = `
                <td class="border px-4 py-2"><img src="${imageUrl}" alt="${product.name}" class="h-16 w-16 object-cover"></td>
                <td class="border px-4 py-2">${product.name}</td>
                <td class="border px-4 py-2">${product.price}</td>
                <td class="border px-4 py-2">${product.added_by}</td>
                <td class="border px-4 py-2">${product.date_added}</td>
            `;

            productsTableBody.appendChild(row);
        });
    };

    if (addProductForm) {
        addProductForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const price = document.getElementById('price').value;
            const imageUrl = document.getElementById('image_url').value;
            const imageUpload = document.getElementById('image_upload').files[0];

            const formData = new FormData();
            formData.append('name', name);
            formData.append('price', price);
            formData.append('image_url', imageUrl);
            if (imageUpload) {
                formData.append('image_upload', imageUpload);
            }

            const response = await fetch('../api/products.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message
                });
                fetchProducts();
                addProductForm.reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: data.message
                });
            }
        });
    }

    fetchProducts();
});