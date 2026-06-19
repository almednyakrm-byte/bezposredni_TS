<?php
// استدعاء ملف API لتسجيل المستخدم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $ch = curl_init('http://localhost/auth.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array('username' => $username, 'email' => $email, 'password' => $password)));
    $data = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($data, true);
    if ($data['status'] === 'success') {
        // تسجيل المستخدم بنجاح
        header('Location: index.php');
        exit;
    } else {
        // خطأ في تسجيل المستخدم
        echo '<script>alert("خطأ في تسجيل المستخدم")</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل المستخدم</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تسجيل المستخدم</h1>
        <form action="" method="post">
            <label for="username" class="block text-lg font-bold mb-2">اسم المستخدم</label>
            <input type="text" id="username" name="username" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <label for="email" class="block text-lg font-bold mb-2">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <label for="password" class="block text-lg font-bold mb-2">كلمة المرور</label>
            <input type="password" id="password" name="password" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل المستخدم</button>
        </form>
    </div>
    <script>
        // استدعاء API لتسجيل المستخدم
        const registerForm = document.querySelector('form');
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.querySelector('#username').value;
            const email = document.querySelector('#email').value;
            const password = document.querySelector('#password').value;
            fetch('http://localhost/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `username=${username}&email=${email}&password=${password}`
            })
                .then(response => response.json())
                .then(data => console.log(data));
        });
    </script>
</body>
</html>