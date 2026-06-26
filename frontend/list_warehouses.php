<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouses</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-indigo-500 text-white p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-white hover:text-gray-300">Back to Index</a>
            <span>Welcome, <?php echo $_SESSION['username']; ?></span>
            <a href="logout.php" class="text-white hover:text-gray-300">Logout</a>
        </nav>
    </header>
    <main class="p-4">
        <h1 class="text-2xl mb-4">Warehouses</h1>
        <input type="search" id="search" placeholder="Search..." class="w-full p-2 mb-4 border border-gray-300 rounded">
        <table id="warehouse-table" class="w-full table-auto border border-gray-300">
            <thead class="bg-gray-300">
                <tr>
                    <th class="p-2">ID</th>
                    <th class="p-2">Name</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody id="warehouse-table-body">
                <!-- Table content will be populated via AJAX -->
            </tbody>
        </table>
        <button id="add-new-item" class="bg-indigo-500 text-white p-2 mt-4 rounded hover:bg-indigo-700">
            <a href="create_warehouses.php" class="text-white">Add New Item</a>
        </button>
    </main>

    <script>
        // Fetch API to get warehouse list
        fetch('../backend/warehouses.php', {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            const tableBody = document.getElementById('warehouse-table-body');
            data.forEach(warehouse => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="p-2">${warehouse.id}</td>
                    <td class="p-2">${warehouse.name}</td>
                    <td class="p-2">
                        <a href="edit_warehouses.php?id=${warehouse.id}" class="text-indigo-500 hover:text-indigo-700">Edit</a>
                        <button class="text-indigo-500 hover:text-indigo-700" onclick="deleteWarehouse(${warehouse.id})">Delete</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        });

        // Delete warehouse via AJAX
        function deleteWarehouse(id) {
            fetch('../backend/warehouses.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the deleted row from the table
                    const tableBody = document.getElementById('warehouse-table-body');
                    const rows = tableBody.children;
                    for (let i = 0; i < rows.length; i++) {
                        if (rows[i].children[0].textContent == id) {
                            tableBody.removeChild(rows[i]);
                            break;
                        }
                    }
                }
            });
        }

        // Search bar filtering
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const filter = searchInput.value.toUpperCase();
            const tableBody = document.getElementById('warehouse-table-body');
            const rows = tableBody.children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const nameCell = row.children[1];
                if (nameCell.textContent.toUpperCase().indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>