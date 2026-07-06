<?php
// Include the PHP file for validation rules
include 'validation.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #f0f0f0, #f0f0f0);
            background-size: 100% 300px;
            background-position: 0% 100%;
            -webkit-transition: background-position 2s linear;
            transition: background-position 2s linear;
        }
        
        .glassmorphic {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #fff, #fff);
            mix-blend-mode: multiply;
            z-index: -1;
        }
        
        .glassmorphic::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #fff, #fff);
            mix-blend-mode: multiply;
            z-index: -1;
            filter: blur(20px);
        }
        
        .gradient {
            background: linear-gradient(to bottom, #2ecc71, #1abc9c);
            padding: 10px;
            border-radius: 10px;
        }
        
        .gradient::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, #2ecc71, #1abc9c);
            mix-blend-mode: multiply;
            z-index: -1;
        }
        
        .gradient::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, #2ecc71, #1abc9c);
            mix-blend-mode: multiply;
            z-index: -1;
            filter: blur(20px);
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <div class="max-w-md mx-auto p-8 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
            <h2 class="text-3xl font-bold text-center text-emerald-600">Login</h2>
            <form id="login-form" class="mt-6">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Username</label>
                    <input type="text" id="username" name="username" class="block p-2 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Password</label>
                    <input type="password" id="password" name="password" class="block p-2 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                </div>
                <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-teal-500 border border-teal-500 rounded-lg hover:bg-teal-700 focus:ring-4 focus:ring-teal-300 dark:bg-teal-600 dark:hover:bg-teal-800 dark:focus:ring-teal-800">Login</button>
                <p class="text-sm text-gray-500 dark:text-gray-400">Don't have an account? <a href="register.php" class="text-emerald-600 hover:text-emerald-700">Register</a></p>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    body: formData,
                });
                const data = await response.json();
                if (data.success) {
                    alert('Login successful!');
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error(error);
                alert('Error logging in. Please try again.');
            }
        });
    </script>
</body>
</html>



// validation.php
<?php
function validateUsername($username) {
    if (empty($username)) {
        return 'Username is required.';
    }
    if (!preg_match('/^[A-Za-z\u0600-\u06FF0-9\s]+$/', $username)) {
        return 'Invalid username. Only letters, numbers, and spaces are allowed.';
    }
    return '';
}

function validatePassword($password) {
    if (empty($password)) {
        return 'Password is required.';
    }
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    return '';
}

function validateLogin($username, $password) {
    $errors = array();
    $errors[] = validateUsername($username);
    $errors[] = validatePassword($password);
    return $errors;
}
?>


Note: The above code uses the Tailwind CSS CDN and the fetch API for AJAX requests. The `validation.php` file contains functions for validating the username and password. The `validateLogin` function is used to validate both fields. The form submission is handled using JavaScript, and the response from the server is handled using the `fetch` API. The `dashboard.php` file is assumed to be the page that the user will be redirected to after a successful login.