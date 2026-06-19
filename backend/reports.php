<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب تقارير
function getReports() {
    // استعلام لجلب جميع التقارير
    $query = "SELECT * FROM report";
    $result = $conn->query($query);
    $reports = array();
    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }
    return $reports;
}

// دالة إضافة تقرير
function addReport($title, $content) {
    // استعلام لإضافة تقرير جديد
    $query = "INSERT INTO report (title, content) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $title, $content);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث تقرير
function updateReport($id, $title, $content) {
    // استعلام لتحديث تقرير
    $query = "UPDATE report SET title = ?, content = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $title, $content, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف تقرير
function deleteReport($id) {
    // استعلام لحذف تقرير
    $query = "DELETE FROM report WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $reports = getReports();
    echo json_encode($reports);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    if (addReport($title, $content)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $title = $_PUT['title'];
    $content = $_PUT['content'];
    if (updateReport($id, $title, $content)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteReport($id)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
}
?>