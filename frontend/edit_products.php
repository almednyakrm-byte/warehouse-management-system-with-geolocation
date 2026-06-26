<?php
// edit_products.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_products.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-indigo-500">Edit Product</h2>
        <form id="edit-product-form">
            <div class="mt-4">
                <label for="name" class="block text-gray-300">Name:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-gray-700 bg-gray-50 border border-gray-300 rounded-md">
            </div>
            <div class="mt-4">
                <label for="description" class="block text-gray-300">Description:</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-gray-700 bg-gray-50 border border-gray-300 rounded-md"></textarea>
            </div>
            <div class="mt-4">
                <label for="price" class="block text-gray-300">Price:</label>
                <input type="number" id="price" name="price" class="block w-full p-2 mt-1 text-gray-700 bg-gray-50 border border-gray-300 rounded-md">
            </div>
            <button type="submit" class="mt-4 py-2 px-4 bg-indigo-500 text-white rounded-md hover:bg-indigo-700">Update Product</button>
        </form>
    </div>

    <script>
        // Fetch existing record details
        fetch('../backend/products.php?id=<?= $id ?>')
            .then(response => response.json())
            .then(data => {
                document.getElementById('name').value = data.name;
                document.getElementById('description').value = data.description;
                document.getElementById('price').value = data.price;
            });

        // Submit form using AJAX PUT request
        document.getElementById('edit-product-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch('../backend/products.php', {
                method: 'PUT',
                body: JSON.stringify({
                    id: <?= $id ?>,
                    name: formData.get('name'),
                    description: formData.get('description'),
                    price: formData.get('price')
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_products.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>