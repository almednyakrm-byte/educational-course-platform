<?php
session_start();

// Check if user is authenticated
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
    <title>منصة لتسجيل الدروس التعليمية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-white shadow-md">
        <h1 class="text-3xl font-bold text-emerald-600">منصة لتسجيل الدروس التعليمية</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-white shadow-md">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً</h2>
            <p class="text-lg text-gray-600">منصة لتسجيل الدروس التعليمية</p>
        </div>
    </div>
    <div class="flex justify-center items-center p-4 bg-white shadow-md">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white shadow-md p-4 rounded">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الدروس</h3>
                    <p id="lessons-count" class="text-lg text-gray-600"></p>
                </div>
                <div class="bg-white shadow-md p-4 rounded">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الطلاب</h3>
                    <p id="students-count" class="text-lg text-gray-600"></p>
                </div>
                <div class="bg-white shadow-md p-4 rounded">
                    <h3 class="text-lg font-bold text-emerald-600">عدد المعلمين</h3>
                    <p id="teachers-count" class="text-lg text-gray-600"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4 bg-white shadow-md">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="mb-2">
                    <a href="lessons.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">دروس</a>
                </li>
                <li class="mb-2">
                    <a href="students.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">طلاب</a>
                </li>
                <li class="mb-2">
                    <a href="teachers.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">معلمين</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('lessons-count').textContent = data.lessonsCount;
                document.getElementById('students-count').textContent = data.studentsCount;
                document.getElementById('teachers-count').textContent = data.teachersCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats data in JSON format. You'll need to replace `/api/stats` with the actual URL of your API endpoint.

The JavaScript code fetches the stats data from the API and updates the corresponding HTML elements with the received data.

Note that this code uses the `fetch` API, which is supported by modern browsers. If you need to support older browsers, you may need to use a polyfill or a different approach.