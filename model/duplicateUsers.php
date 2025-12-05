<?php
    include '../controller/connection.php';
    $conn = connect();

    $user = isset($_POST['username']) ? $_POST['username'] : '';

    $retData = ['success' => false];
    if ($stmt = $conn->prepare("SELECT id FROM users_info WHERE u_name = ? LIMIT 1")) {
        $stmt->bind_param('s', $user);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $retData['success'] = true;
        }
    }
    echo json_encode($retData);
?>