<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مستودعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-300 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4">
            <h1 class="text-3xl text-indigo-500 font-bold mb-4">مرحباً!</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
                <div class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4">
                    <h2 class="text-2xl text-indigo-500 font-bold mb-2">إجمالي المنتجات</h2>
                    <p id="total-products" class="text-4xl font-bold"></p>
                </div>
                <div class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4">
                    <h2 class="text-2xl text-indigo-500 font-bold mb-2">إجمالي المستودعات</h2>
                    <p id="total-warehouses" class="text-4xl font-bold"></p>
                </div>
                <div class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4">
                    <h2 class="text-2xl text-indigo-500 font-bold mb-2">إجمالي الشحنات</h2>
                    <p id="total-shipments" class="text-4xl font-bold"></p>
                </div>
                <div class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4">
                    <h2 class="text-2xl text-indigo-500 font-bold mb-2">إجمالي الطلبات</h2>
                    <p id="total-orders" class="text-4xl font-bold"></p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-8">
                <a href="products.php" class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4 text-center">
                    <h2 class="text-2xl text-indigo-500 font-bold mb-2">إدارة المنتجات</h2>
                </a>
                <a href="warehouses.php" class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4 text-center">
                    <h2 class="text-2xl text-indigo-500 font-bold mb-2">إدارة المستودعات</h2>
                </a>
                <a href="shipments.php" class="glassmorphism-card bg-white bg-opacity-10 rounded-2xl shadow-2xl p-4 text-center">
                    <h2 class="text-2xl text-indigo-500 font-bold mb-2">إدارة الشحنات</h2>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-products').innerText = data.totalProducts;
                document.getElementById('total-warehouses').innerText = data.totalWarehouses;
                document.getElementById('total-shipments').innerText = data.totalShipments;
                document.getElementById('total-orders').innerText = data.totalOrders;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>
</body>
</html>