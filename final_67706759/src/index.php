<?php
require_once 'config/db.php';
// Fetch current members
try {
    $stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
    $members = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error Database Connection: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข้อมูลสมาชิก (Member Management System)</title>
    <!-- Google Fonts: Noto Sans Thai -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery Confirm CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css">

    <style>
        body {
            font-family: 'Noto Sans Thai', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }
        .main-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        }
        .header-title {
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .card-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 2rem;
            border: none;
            margin-bottom: 2rem;
        }
        .table {
            vertical-align: middle;
        }
        .table thead th {
            font-weight: 600;
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            color: #555;
            padding: 12px 15px;
        }
        .table tbody td {
            padding: 15px;
            color: #444;
        }
        .btn-action {
            width: 38px;
            height: 38px;
            padding: 0;
            line-height: 38px;
            text-align: center;
            border-radius: 50%;
            transition: all 0.2s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
        }
        .btn-primary-custom {
            background: #0d6efd;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2);
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background: #0b5ed7;
            box-shadow: 0 6px 12px rgba(13, 110, 253, 0.3);
            transform: translateY(-1px);
        }
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .modal-header {
            background-color: #f8f9fa;
            border-radius: 12px 12px 0 0;
            border-bottom: 1px solid #eaeaea;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .faculty-badge {
            background-color: #e9ecef;
            color: #495057;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <header class="main-header text-center">
        <div class="container">
            <h1 class="header-title"><i class="fa-solid fa-users-gear me-2"></i> ระบบจัดการข้อมูลสมาชิก</h1>
            <p class="mb-0 fw-light" style="opacity: 0.9;">Member Management System - Final Project</p>
        </div>
    </header>

    <div class="container">
        <div class="card-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0 fw-bold" style="color: #2c3e50;"><i class="fa-solid fa-list text-primary me-2"></i> รายชื่อสมาชิก</h4>
                <button class="btn btn-primary btn-primary-custom" data-bs-toggle="modal" data-bs-target="#memberModal" onclick="prepareAdd()">
                    <i class="fa-solid fa-plus me-1"></i> เพิ่มข้อมูลสมาชิก
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">รหัสประจำตัว</th>
                            <th width="25%">ชื่อ-นามสกุล</th>
                            <th width="25%">คณะต้นสังกัด</th>
                            <th width="15%">วันที่เพิ่มข้อมูล</th>
                            <th width="15%" class="text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($members) > 0): ?>
                            <?php foreach ($members as $index => $row): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td class="fw-semibold text-primary"><?php echo htmlspecialchars($row['member_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td><span class="faculty-badge"><?php echo htmlspecialchars($row['faculty']); ?></span></td>
                                <td class="text-muted small"><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm btn-action text-white" onclick="editMember(<?php echo $row['id']; ?>)" title="แก้ไขข้อมูล">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm btn-action" onclick="deleteMember(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['fullname']); ?>')" title="ลบข้อมูล">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">-- ไม่มีข้อมูลในระบบ --</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <footer class="text-center mb-4 text-muted small">
            &copy; 2026 ระบบการจัดการข้อมูล - สร้างสรรค์โดย รหัสนักศึกษา 67706759
        </footer>
    </div>

    <!-- Modal Form (Add / Edit) -->
    <div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="memberForm">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="memberModalLabel">ตั้งค่าข้อมูลสมาชิก</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" id="actionType" name="action" value="create">
                        <input type="hidden" id="member_db_id" name="id" value="">
                        
                        <div class="mb-3">
                            <label for="member_id" class="form-label fw-semibold">รหัสนักศึกษา/บุคลากร <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="member_id" name="member_id" required placeholder="ตัวอย่างเช่น 41970334">
                        </div>
                        <div class="mb-3">
                            <label for="fullname" class="form-label fw-semibold">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="fullname" name="fullname" required placeholder="เช่น อ.ศรทัศน์ อินทรบุตร">
                        </div>
                        <div class="mb-4">
                            <label for="faculty" class="form-label fw-semibold">คณะต้นสังกัด <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="faculty" name="faculty" required placeholder="เช่น คณะเทคโนโลยีสารสนเทศ">
                        </div>
                        <div class="alert alert-info py-2" style="font-size:0.85rem; margin-bottom: 0;">
                            <i class="fa-solid fa-circle-info me-1"></i> กรุณาตรวจสอบข้อมูลให้ถูกต้องก่อนบันทึก
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">ยกเลิก</button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm" style="background:#0d6efd; border-radius: 8px;" id="btnSave">บันทึกข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

    <script>
        // Prepare Form for Adding New
        function prepareAdd() {
            $('#memberForm')[0].reset();
            $('#actionType').val('create');
            $('#member_db_id').val('');
            $('#memberModalLabel').text('เพิ่มข้อมูลสมาชิกใหม่');
            $('#btnSave').text('เพิ่มข้อมูล');
        }

        // Fetch & Prepare Form for Editing
        function editMember(id) {
            $.ajax({
                url: 'action/member_action.php',
                type: 'POST',
                data: { action: 'get', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        let data = response.data;
                        $('#member_id').val(data.member_id);
                        $('#fullname').val(data.fullname);
                        $('#faculty').val(data.faculty);
                        $('#actionType').val('update');
                        $('#member_db_id').val(data.id);
                        
                        $('#memberModalLabel').text('แก้ไขข้อมูลสมาชิก');
                        $('#btnSave').text('บันทึกการแก้ไข');
                        $('#memberModal').modal('show');
                    } else {
                        Swal.fire('ข้อผิดพลาด', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('ข้อผิดพลาด', 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้', 'error');
                }
            });
        }

        // Submit Form (Add / Edit) with AJAX
        $('#memberForm').on('submit', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            
            // disable button during processing
            $('#btnSave').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> กำลังบันทึก...');

            $.ajax({
                url: 'action/member_action.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    $('#btnSave').prop('disabled', false).text('บันทึกข้อมูล');
                    if (response.status === 'success') {
                        $('#memberModal').modal('hide');
                        Swal.fire({
                            title: 'สำเร็จ!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonColor: '#0d6efd',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('เกิดข้อผิดพลาด!', response.message, 'error');
                    }
                },
                error: function() {
                    $('#btnSave').prop('disabled', false).text('บันทึกข้อมูล');
                    Swal.fire('ข้อผิดพลาด', 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้', 'error');
                }
            });
        });

        // Delete using jQuery Confirm (ตามโจทย์ระบุเพื่อรับคะแนนพิเศษ)
        function deleteMember(id, name) {
            $.confirm({
                title: '<i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>ยืนยันการลบข้อมูล?',
                content: 'คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลของ <b>' + name + '</b> ออกจากระบบ? (การกระทำนี้ไม่สามารถกู้คืนได้)',
                type: 'red',
                typeAnimated: true,
                theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ใช่, ฉันต้องการลบ',
                        btnClass: 'btn-danger',
                        action: function () {
                            // Call Delete via Action
                            $.ajax({
                                url: 'action/member_action.php',
                                type: 'POST',
                                data: { action: 'delete', id: id },
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === 'success') {
                                        Swal.fire({
                                            title: 'ลบสำเร็จ!',
                                            text: response.message,
                                            icon: 'success',
                                            timer: 1500,
                                            showConfirmButton: false
                                        }).then(() => {
                                            location.reload();
                                        });
                                    } else {
                                        Swal.fire('เกิดข้อผิดพลาด!', response.message, 'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('ข้อผิดพลาด', 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', 'error');
                                }
                            });
                        }
                    },
                    cancel: {
                        text: 'ยกเลิก',
                        action: function () {
                            // nothing
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>
