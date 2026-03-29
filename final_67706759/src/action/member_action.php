<?php
require_once '../config/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create':
            $member_id = $_POST['member_id'];
            $fullname = $_POST['fullname'];
            $faculty = $_POST['faculty'];

            if (empty($member_id) || empty($fullname) || empty($faculty)) {
                echo json_encode(["status" => "error", "message" => "กรุณากรอกข้อมูลให้ครบถ้วน"]);
                exit;
            }

            try {
                $stmt = $pdo->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
                if ($stmt->execute([$member_id, $fullname, $faculty])) {
                    echo json_encode(["status" => "success", "message" => "เพิ่มข้อมูลสมาชิกสำเร็จ"]);
                } else {
                    echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการบันทึกข้อมูล"]);
                }
            } catch (PDOException $e) {
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        case 'get':
            $id = $_POST['id'];
            try {
                $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
                $stmt->execute([$id]);
                $data = $stmt->fetch();
                if ($data) {
                    echo json_encode(["status" => "success", "data" => $data]);
                } else {
                    echo json_encode(["status" => "error", "message" => "ไม่พบข้อมูล"]);
                }
            } catch (PDOException $e) {
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        case 'update':
            $id = $_POST['id'];
            $member_id = $_POST['member_id'];
            $fullname = $_POST['fullname'];
            $faculty = $_POST['faculty'];

            if (empty($id) || empty($member_id) || empty($fullname) || empty($faculty)) {
                echo json_encode(["status" => "error", "message" => "กรุณากรอกข้อมูลให้ครบถ้วน"]);
                exit;
            }

            try {
                $stmt = $pdo->prepare("UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?");
                if ($stmt->execute([$member_id, $fullname, $faculty, $id])) {
                    echo json_encode(["status" => "success", "message" => "อัปเดตข้อมูลจำนวนสมาชิกสำเร็จ"]);
                } else {
                    echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการอัปเดตข้อมูล"]);
                }
            } catch (PDOException $e) {
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        case 'delete':
            $id = $_POST['id'];
            try {
                $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
                if ($stmt->execute([$id])) {
                    echo json_encode(["status" => "success", "message" => "ลบข้อมูลสำเร็จ"]);
                } else {
                    echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการลบข้อมูล"]);
                }
            } catch (PDOException $e) {
                echo json_encode(["status" => "error", "message" => $e->getMessage()]);
            }
            break;

        default:
            echo json_encode(["status" => "error", "message" => "Invalid action"]);
            break;
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
