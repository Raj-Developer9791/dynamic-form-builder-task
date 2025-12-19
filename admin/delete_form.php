<?php
include '../db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Invalid request");

$fields = $conn->query("SELECT id FROM form_fields WHERE form_id=$id");
while ($f = $fields->fetch_assoc()) {
    $conn->query("DELETE FROM field_options WHERE field_id=".$f['id']);
}

$responses = $conn->query("SELECT id FROM form_responses WHERE form_id=$id");
while ($r = $responses->fetch_assoc()) {
    $conn->query("DELETE FROM form_response_values WHERE response_id=".$r['id']);
}

$conn->query("DELETE FROM form_fields WHERE form_id=$id");
$conn->query("DELETE FROM form_responses WHERE form_id=$id");
$conn->query("DELETE FROM forms WHERE id=$id");

header("Location: manage_forms.php");
exit;

