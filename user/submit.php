<?php
include '../db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$form_id = isset($_POST['form_id']) ? (int)$_POST['form_id'] : 0;
$user_name = trim($_POST['user_name'] ?? '');

if ($form_id <= 0 || $user_name == '') {
    die("Invalid data");
}


$stmt = $conn->prepare(
    "INSERT INTO form_responses (form_id, user_name, submitted_at)
     VALUES (?, ?, NOW())"
);
$stmt->bind_param("is", $form_id, $user_name);
$stmt->execute();

$response_id = $conn->insert_id;


foreach ($_POST as $key => $value) {

    if (strpos($key, 'field_') === 0) {

        $field_id = (int)str_replace('field_', '', $key);

        if (is_array($value)) {
            $value = implode(', ', $value);
        }

        $stmt2 = $conn->prepare(
            "INSERT INTO form_response_values (response_id, field_id, value)
             VALUES (?, ?, ?)"
        );
        $stmt2->bind_param("iis", $response_id, $field_id, $value);
        $stmt2->execute();
    }
}


header("Location: forms.php?success=1");
exit;
