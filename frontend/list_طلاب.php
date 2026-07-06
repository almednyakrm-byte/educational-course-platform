**list_طلاب.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلاب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #0d6efd;
        }
        .text-teal-500 {
            color: #0fc2c9;
        }
        .bg-teal-500 {
            background-color: #0fc2c9;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 md:p-6 lg:p-8">
        <header class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-white mr-2">مرحباً, <?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="text-white hover:text-teal-500">تسجيل الخروج</a>
            </div>
        </header>
        <div class="bg-white rounded-lg shadow-md p-4">
            <h2 class="text-lg font-bold mb-2">قائمة الطلاب</h2>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mb-2" onclick="location.href='create_طلاب.php'">إضافة جديد</button>
            <div class="flex justify-between items-center mb-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="بحث...">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
            </div>
            <table class="w-full border-collapse border border-gray-200">
                <thead>
                    <tr>
                        <th class="border border-gray-200 px-4 py-2">الاسم</th>
                        <th class="border border-gray-200 px-4 py-2">البريد الإلكتروني</th>
                        <th class="border border-gray-200 px-4 py-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const recordsContainer = document.getElementById('records');

        function searchRecords() {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/طلاب.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                })
                .then(response => response.json())
                .then(data => {
                    const records = data.records;
                    const html = records.map(record => `
                        <tr>
                            <td class="border border-gray-200 px-4 py-2">${record.name}</td>
                            <td class="border border-gray-200 px-4 py-2">${record.email}</td>
                            <td class="border border-gray-200 px-4 py-2">
                                <a href="edit_طلاب.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        </tr>
                    `).join('');
                    recordsContainer.innerHTML = html;
                })
                .catch(error => console.error(error));
            } else {
                loadRecords();
            }
        }

        function loadRecords() {
            fetch('../backend/طلاب.php', {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                const records = data.records;
                const html = records.map(record => `
                    <tr>
                        <td class="border border-gray-200 px-4 py-2">${record.name}</td>
                        <td class="border border-gray-200 px-4 py-2">${record.email}</td>
                        <td class="border border-gray-200 px-4 py-2">
                            <a href="edit_طلاب.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                            <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    </tr>
                `).join('');
                recordsContainer.innerHTML = html;
            })
            .catch(error => console.error(error));
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                fetch('../backend/طلاب.php', {
                    method: 'DELETE',
                    params: { id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadRecords();
                    } else {
                        alert('حدث خطأ أثناء الحذف');
                    }
                })
                .catch(error => console.error(error));
            }
        }

        loadRecords();
    </script>
</body>
</html>

**backend/طلاب.php**

<?php
// Assuming you have a database connection established
$db = new PDO('mysql:host=localhost;dbname=database_name', 'username', 'password');

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $stmt = $db->prepare('SELECT * FROM students WHERE name LIKE :search OR email LIKE :search');
    $stmt->bindParam(':search', $searchQuery);
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $db->prepare('SELECT * FROM students');
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare('DELETE FROM students WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['records' => $records]);
}

Note: This is a basic implementation and you should adapt it to your specific needs and database schema.