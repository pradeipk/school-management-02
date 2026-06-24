<?php
// ── Admin data-access functions ──────────────────────────────

function getDashboardCounts($conn, $admin_id) {
    $data = [];
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM students WHERE admin_id=?");
    $stmt->execute([$admin_id]); $data['students'] = $stmt->fetchColumn();

    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM classes WHERE admin_id=?");
    $stmt->execute([$admin_id]); $data['classes'] = $stmt->fetchColumn();

    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM teachers WHERE admin_id=?");
    $stmt->execute([$admin_id]); $data['teachers'] = $stmt->fetchColumn();

    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM subjects WHERE admin_id=?");
    $stmt->execute([$admin_id]); $data['subjects'] = $stmt->fetchColumn();

    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM notices WHERE admin_id=?");
    $stmt->execute([$admin_id]); $data['notices'] = $stmt->fetchColumn();

    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM complaints WHERE admin_id=?");
    $stmt->execute([$admin_id]); $data['complaints'] = $stmt->fetchColumn();

    return $data;
}

function getRecentNotices($conn, $admin_id, $limit=5) {
    $limit = intval($limit); // Ensure limit is integer
    $stmt = $conn->prepare("SELECT * FROM notices WHERE admin_id=? ORDER BY created_at DESC LIMIT " . $limit);
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}

// ── Classes ───────────────────────────────────────────────────
function getAllClasses($conn, $admin_id) {
    $stmt = $conn->prepare("SELECT c.*,
        (SELECT COUNT(*) FROM subjects s WHERE s.class_id=c.class_id) as subject_count,
        (SELECT COUNT(*) FROM students st WHERE st.class_id=c.class_id) as student_count
        FROM classes c WHERE c.admin_id=? ORDER BY c.class_name");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}

function getClassById($conn, $class_id, $admin_id) {
    $stmt = $conn->prepare("SELECT * FROM classes WHERE class_id=? AND admin_id=?");
    $stmt->execute([$class_id, $admin_id]);
    return $stmt->fetch();
}

function getClassStudents($conn, $class_id) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE class_id=? ORDER BY roll_num");
    $stmt->execute([$class_id]);
    return $stmt->fetchAll();
}

function getClassSubjects($conn, $class_id) {
    $stmt = $conn->prepare("SELECT s.*, t.name as teacher_name
                             FROM subjects s
                             LEFT JOIN teachers t ON s.teacher_id = t.teacher_id
                             WHERE s.class_id=? ORDER BY s.sub_name");
    $stmt->execute([$class_id]);
    return $stmt->fetchAll();
}

// ── Subjects ──────────────────────────────────────────────────
function getAllSubjects($conn, $admin_id) {
    $stmt = $conn->prepare("SELECT s.*, c.class_name, t.name as teacher_name
                             FROM subjects s
                             LEFT JOIN classes c ON s.class_id=c.class_id
                             LEFT JOIN teachers t ON s.teacher_id=t.teacher_id
                             WHERE s.admin_id=? ORDER BY c.class_name, s.sub_name");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}

function getSubjectById($conn, $subject_id, $admin_id) {
    $stmt = $conn->prepare("SELECT s.*, c.class_name
                             FROM subjects s
                             LEFT JOIN classes c ON s.class_id=c.class_id
                             WHERE s.subject_id=? AND s.admin_id=?");
    $stmt->execute([$subject_id, $admin_id]);
    return $stmt->fetch();
}

function getFreeTeachers($conn, $admin_id) {
    // Teachers not yet assigned a subject
    $stmt = $conn->prepare("SELECT * FROM teachers WHERE admin_id=? ORDER BY name");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}

// ── Students ──────────────────────────────────────────────────
function getAllStudents($conn, $admin_id) {
    $stmt = $conn->prepare("SELECT s.*, c.class_name
                             FROM students s
                             LEFT JOIN classes c ON s.class_id=c.class_id
                             WHERE s.admin_id=? ORDER BY c.class_name, s.roll_num");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}

function getStudentById($conn, $student_id, $admin_id) {
    $stmt = $conn->prepare("SELECT s.*, c.class_name
                             FROM students s
                             LEFT JOIN classes c ON s.class_id=c.class_id
                             WHERE s.student_id=? AND s.admin_id=?");
    $stmt->execute([$student_id, $admin_id]);
    return $stmt->fetch();
}

function getStudentResults($conn, $student_id) {
    $stmt = $conn->prepare("SELECT er.*, s.sub_name, s.sub_code
                             FROM exam_results er
                             JOIN subjects s ON er.subject_id=s.subject_id
                             WHERE er.student_id=?");
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
}

function getStudentAttendance($conn, $student_id) {
    $stmt = $conn->prepare("SELECT sa.*, s.sub_name
                             FROM student_attendance sa
                             JOIN subjects s ON sa.subject_id=s.subject_id
                             WHERE sa.student_id=? ORDER BY sa.date DESC");
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
}

// ── Teachers ──────────────────────────────────────────────────
function getAllTeachers($conn, $admin_id) {
    $stmt = $conn->prepare("SELECT t.*, c.class_name, s.sub_name
                             FROM teachers t
                             LEFT JOIN classes c ON t.class_id=c.class_id
                             LEFT JOIN subjects s ON t.subject_id=s.subject_id
                             WHERE t.admin_id=? ORDER BY t.name");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}

function getTeacherById($conn, $teacher_id, $admin_id) {
    $stmt = $conn->prepare("SELECT t.*, c.class_name, s.sub_name
                             FROM teachers t
                             LEFT JOIN classes c ON t.class_id=c.class_id
                             LEFT JOIN subjects s ON t.subject_id=s.subject_id
                             WHERE t.teacher_id=? AND t.admin_id=?");
    $stmt->execute([$teacher_id, $admin_id]);
    return $stmt->fetch();
}

// ── Notices ───────────────────────────────────────────────────
function getAllNotices($conn, $admin_id) {
    $stmt = $conn->prepare("SELECT * FROM notices WHERE admin_id=? ORDER BY date DESC, created_at DESC");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}

function getNoticeById($conn, $notice_id, $admin_id) {
    $stmt = $conn->prepare("SELECT * FROM notices WHERE notice_id=? AND admin_id=?");
    $stmt->execute([$notice_id, $admin_id]);
    return $stmt->fetch();
}

// ── Complaints ────────────────────────────────────────────────
function getAllComplaints($conn, $admin_id) {
    $stmt = $conn->prepare("SELECT c.*, s.name as student_name, s.roll_num, cl.class_name
                             FROM complaints c
                             JOIN students s ON c.student_id=s.student_id
                             LEFT JOIN classes cl ON s.class_id=cl.class_id
                             WHERE c.admin_id=? ORDER BY c.created_at DESC");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll();
}
