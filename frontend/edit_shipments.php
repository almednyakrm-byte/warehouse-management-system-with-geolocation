<?php
// edit_shipments.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_shipments.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Shipment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 mt-10 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl text-indigo-500 font-bold mb-4">Edit Shipment</h2>
        <form id="edit-shipment-form">
            <div class="mb-4">
                <label for="shipment-name" class="block text-gray-300 text-sm font-bold mb-2">Shipment Name</label>
                <input type="text" id="shipment-name" name="name" class="block w-full p-2 border border-gray-300 rounded-lg">
            </div>
            <div class="mb-4">
                <label for="shipment-description" class="block text-gray-300 text-sm font-bold mb-2">Shipment Description</label>
                <textarea id="shipment-description" name="description" class="block w-full p-2 border border-gray-300 rounded-lg"></textarea>
            </div>
            <div class="mb-4">
                <label for="shipment-status" class="block text-gray-300 text-sm font-bold mb-2">Shipment Status</label>
                <select id="shipment-status" name="status" class="block w-full p-2 border border-gray-300 rounded-lg">
                    <option value="pending">Pending</option>
                    <option value="in-transit">In Transit</option>
                    <option value="delivered">Delivered</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Update Shipment</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            const id = '<?php echo $id; ?>';
            $.ajax({
                type: 'GET',
                url: '../backend/shipments.php?id=' + id,
                dataType: 'json',
                success: function(data) {
                    $('#shipment-name').val(data.name);
                    $('#shipment-description').val(data.description);
                    $('#shipment-status').val(data.status);
                }
            });

            $('#edit-shipment-form').submit(function(e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/shipments.php',
                    data: formData,
                    success: function() {
                        window.location.href = 'list_shipments.php';
                    }
                });
            });
        });
    </script>
</body>
</html>