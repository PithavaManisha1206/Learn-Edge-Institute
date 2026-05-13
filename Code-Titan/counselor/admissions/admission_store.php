<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

if (!isset($_POST['submit_admission'])) {
    header("Location: adminssion-form.php");
    exit;
}

// Enable mysqli exceptions for error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    mysqli_begin_transaction($conn);

    /* ---------- USER DATA ---------- */
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile  = mysqli_real_escape_string($conn, $_POST['mobile']);
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = "123456"; // You should hash this in production: password_hash($password, PASSWORD_BCRYPT)

    $userQuery = "
        INSERT INTO users (name, email, mobile, password, role, status, gender, address, created_at)
        VALUES ('$name', '$email', '$mobile', '$password', 'student', 'active', '$gender', '$address', NOW())
    ";
    mysqli_query($conn, $userQuery);
    $user_id = mysqli_insert_id($conn);

    /* ---------- STUDENT PROFILE ---------- */
    $course_id  = intval($_POST['course_id']);
    $batch_id   = intval($_POST['batch_id']);
    $admission_date = mysqli_real_escape_string($conn, $_POST['admission_date']);
    $dob        = mysqli_real_escape_string($conn, $_POST['dob']);
    $city       = mysqli_real_escape_string($conn, $_POST['city']);
    $state      = mysqli_real_escape_string($conn, $_POST['state']);
    $pincode    = mysqli_real_escape_string($conn, $_POST['pincode']);
    $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name']);
    $parent_relation = mysqli_real_escape_string($conn, $_POST['parent_relation']);
    $parent_mobile   = mysqli_real_escape_string($conn, $_POST['parent_mobile']);
    $parent_email    = mysqli_real_escape_string($conn, $_POST['parent_email']);
    $parent_occupation = mysqli_real_escape_string($conn, $_POST['parent_occupation']);
    $emergency_contact  = mysqli_real_escape_string($conn, $_POST['emergency_contact']);
    $remarks       = mysqli_real_escape_string($conn, $_POST['remarks']);

    $profileQuery = "
        INSERT INTO student_profiles (
            user_id, course_id, batch_id, admission_date, admission_status, gender,
            date_of_birth, address, city, state, pincode, parent_name, parent_relation,
            parent_mobile, parent_email, parent_occupation, emergency_contact, remarks, created_at
        ) VALUES (
            '$user_id', '$course_id', '$batch_id', '$admission_date', 'active', '$gender',
            '$dob', '$address', '$city', '$state', '$pincode', '$parent_name', '$parent_relation',
            '$parent_mobile', '$parent_email', '$parent_occupation', '$emergency_contact', '$remarks', NOW()
        )
    ";
    mysqli_query($conn, $profileQuery);
    $student_id = mysqli_insert_id($conn);

    /* ---------- STUDENT DOCUMENT ---------- */
    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] === 0) {
        $docType  = mysqli_real_escape_string($conn, $_POST['document_type']);
        $fileName = time() . "_" . basename($_FILES['document_file']['name']);
        $uploadDir = "../../../uploads/documents/";

        // Create folder if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $path = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['document_file']['tmp_name'], $path)) {
            $docQuery = "
                INSERT INTO student_documents (student_id, document_type, file_path, uploaded_at)
                VALUES ('$student_id', '$docType', '$path', NOW())
            ";
            mysqli_query($conn, $docQuery);
        } else {
            throw new Exception("File upload failed");
        }
    }

    mysqli_commit($conn);

    echo "<div style='color:green;'>✅ Admission Successfully Completed</div>";

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "<div style='color:red;'>❌ Admission Failed: " . $e->getMessage() . "</div>";
}
?>

<?php include('../../layouts/footer.php'); ?>
