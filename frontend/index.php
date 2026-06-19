<?php
// استدعاء ملف API لجلب البيانات
$ch = curl_init('http://localhost/auth.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
$data = json_decode($data, true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">الصفحة الرئيسية</h1>
        <p class="text-lg">مرحباً بك في الصفحة الرئيسية</p>
    </div>
    <script>
        // استدعاء API لجلب البيانات
        fetch('http://localhost/auth.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>