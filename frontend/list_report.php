<?php
// استدعاء ملف API لجلب التقارير
$ch = curl_init('http://localhost/reports.php');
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
    <title>قائمة التقارير</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة التقارير</h1>
        <table class="w-full text-lg font-bold mb-4">
            <thead>
                <tr>
                    <th class="border border-gray-400 p-2">اسم التقرير</th>
                    <th class="border border-gray-400 p-2">تاريخ التقرير</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $report) { ?>
                    <tr>
                        <td class="border border-gray-400 p-2"><?= $report['name'] ?></td>
                        <td class="border border-gray-400 p-2"><?= $report['date'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <script>
        // استدعاء API لجلب التقارير
        fetch('http://localhost/reports.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>