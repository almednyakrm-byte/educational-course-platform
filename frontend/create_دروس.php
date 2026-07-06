**create_دروس.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include Tailwind CSS
?>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<?php
// Include premium Tailwind UI form
?>
<div class="container mx-auto p-4 mt-10">
    <h1 class="text-3xl font-bold text-emerald-600">إضافة دروس جديد</h1>
    <form id="create-drus-form" class="bg-white p-4 rounded shadow-md">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم الدرس</label>
                <input type="text" id="name" name="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-500 focus:ring-opacity-50" required>
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">وصف الدرس</label>
                <textarea id="description" name="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-500 focus:ring-opacity-50" required></textarea>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">سعر الدرس</label>
                <input type="number" id="price" name="price" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-500 focus:ring-opacity-50" required>
            </div>
            <div>
                <label for="duration" class="block text-sm font-medium text-gray-700">مدة الدرس</label>
                <input type="number" id="duration" name="duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-500 focus:ring-opacity-50" required>
            </div>
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
    </form>
</div>

<?php
// Include AJAX script
?>
<script>
    $(document).ready(function() {
        $('#create-drus-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/دروس.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_دروس.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**Note:** This code assumes you have jQuery and Tailwind CSS installed. Also, make sure to replace `../backend/دروس.php` with the actual URL of your backend script.