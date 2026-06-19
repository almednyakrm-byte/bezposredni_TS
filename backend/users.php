<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب مستخدمين
function getUsers() {
    // استعلام لجلب جميع المستخدمين
    $query = "SELECT * FROM user";
    $result = $conn->query($query);
    $users = array();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    return $users;
}

// دالة إضافة مستخدم
function addUser($username, $password, $email) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $username, $password, $email);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث مستخدم
function updateUser($id, $username, $password, $email) {
    // استعلام لتحديث مستخدم
    $query = "UPDATE user SET username = ?, password = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $username, $password, $email, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف مستخدم
function deleteUser($id) {
    // استعلام لحذف مستخدم
    $query = "DELETE FROM user WHERE id = ?";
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
    $users = getUsers();
    echo json_encode($users);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    if (addUser($username, $password, $email)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $username = $_PUT['username'];
    $password = $_PUT['password'];
    $email = $_PUT['email'];
    if (updateUser($id, $username, $password, $email)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteUser($id)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
}
?>