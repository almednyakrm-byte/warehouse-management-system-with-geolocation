<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'shipments';

// Get current user
$current_user = $_SESSION['username'];

// Page title
$page_title = 'Create Shipment';

// Include header
include 'header.php';
?>

<main class="flex-1 overflow-x-hidden overflow-y-auto">
    <div class="container mx-auto px-6 py-8">
        <h3 class="text-indigo-500 text-3xl font-bold mb-4">Create Shipment</h3>
        <form id="create-shipment-form">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-300 text-xs font-bold mb-2" for="shipment_id">
                        Shipment ID
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="shipment_id" type="text" placeholder="Shipment ID">
                </div>
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-300 text-xs font-bold mb-2" for="customer_name">
                        Customer Name
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="customer_name" type="text" placeholder="Customer Name">
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-300 text-xs font-bold mb-2" for="shipment_date">
                        Shipment Date
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="shipment_date" type="date" placeholder="Shipment Date">
                </div>
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-300 text-xs font-bold mb-2" for="shipment_status">
                        Shipment Status
                    </label>
                    <select class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="shipment_status">
                        <option value="pending">Pending</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-300 text-xs font-bold mb-2" for="package_type">
                        Package Type
                    </label>
                    <select class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="package_type">
                        <option value="box">Box</option>
                        <option value="envelope">Envelope</option>
                        <option value="package">Package</option>
                    </select>
                </div>
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-300 text-xs font-bold mb-2" for="weight">
                        Weight
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="weight" type="number" placeholder="Weight">
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-300 text-xs font-bold mb-2" for="shipping_address">
                        Shipping Address
                    </label>
                    <textarea class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="shipping_address" placeholder="Shipping Address"></textarea>
                </div>
            </div>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" type="submit">
                Create Shipment
            </button>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-shipment-form').submit(function(e) {
            e.preventDefault();
            var formData = {
                'shipment_id': $('#shipment_id').val(),
                'customer_name': $('#customer_name').val(),
                'shipment_date': $('#shipment_date').val(),
                'shipment_status': $('#shipment_status').val(),
                'package_type': $('#package_type').val(),
                'weight': $('#weight').val(),
                'shipping_address': $('#shipping_address').val()
            };
            $.ajax({
                type: 'POST',
                url: '../backend/shipments.php',
                data: formData,
                success: function(data) {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                }
            });
        });
    });
</script>