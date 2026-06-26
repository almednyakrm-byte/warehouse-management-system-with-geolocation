<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Fetch shipments data from backend
$shipments = json_decode(file_get_contents('../backend/shipments.php'), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipments Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-indigo-500 text-white p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">Back to Index</a>
            <div class="flex items-center">
                <span class="mr-2">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="bg-gray-300 hover:bg-gray-400 text-indigo-500 font-bold py-2 px-4 rounded">Logout</a>
            </div>
        </nav>
    </header>
    <main class="p-4">
        <h1 class="text-3xl font-bold mb-4">Shipments Management</h1>
        <div class="flex justify-between mb-4">
            <a href="create_shipments.php" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            <input type="search" id="search" placeholder="Search shipments" class="py-2 pl-10 text-sm text-gray-700">
        </div>
        <table id="shipments-table" class="w-full table-auto border border-gray-300">
            <thead class="bg-gray-300">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Description</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($shipments as $shipment) { ?>
                <tr>
                    <td class="px-4 py-2 border border-gray-300"><?php echo $shipment['id']; ?></td>
                    <td class="px-4 py-2 border border-gray-300"><?php echo $shipment['name']; ?></td>
                    <td class="px-4 py-2 border border-gray-300"><?php echo $shipment['description']; ?></td>
                    <td class="px-4 py-2 border border-gray-300">
                        <a href="edit_shipments.php?id=<?php echo $shipment['id']; ?>" class="text-indigo-500 hover:text-indigo-600">Edit</a>
                        <button class="text-red-500 hover:text-red-600 ml-2" onclick="deleteShipment(<?php echo $shipment['id']; ?>)">Delete</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <script>
        const searchInput = document.getElementById('search');
        const table = document.getElementById('shipments-table');

        searchInput.addEventListener('input', () => {
            const filter = searchInput.value.toLowerCase();
            const rows = table.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const td = row.getElementsByTagName('td');

                let match = false;
                for (let j = 0; j < td.length; j++) {
                    if (td[j].textContent.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }

                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        function deleteShipment(id) {
            fetch('../backend/shipments.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting shipment');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>