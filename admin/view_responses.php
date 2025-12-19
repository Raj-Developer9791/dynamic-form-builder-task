<?php
include '../db.php';

$form_id = isset($_GET['form_id']) ? (int)$_GET['form_id'] : 0;

if ($form_id <= 0) {
    die("Invalid form");
}

$form = $conn->query("SELECT * FROM forms WHERE id=$form_id")->fetch_assoc();
if (!$form) {
    die("Form not found");
}

$res = $conn->query("
    SELECT *
    FROM form_responses
    WHERE form_id = $form_id
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Responses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h4>Form: <?= htmlspecialchars($form['form_name']) ?></h4>

<table class="table table-bordered mt-3">
    <thead class="table-dark">
        <tr>
            <th>Si:No</th>
            <th>User Name</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

<?php
$i = 1;
if ($res->num_rows == 0) {
    echo "<tr><td colspan='4' class='text-center'>No responses found</td></tr>";
}

while ($r = $res->fetch_assoc()) {
?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($r['user_name'] ?? 'N/A') ?></td>
    <td><?= $r['submitted_at'] ?></td>
    <td>
        <a href="view_response_details.php?response_id=<?= $r['id'] ?>"
           class="btn btn-info btn-sm">
            View Details
        </a>
    </td>
</tr>
<?php } ?>

    </tbody>
</table>

<a href="manage_forms.php" class="btn btn-secondary">Back</a>

</body>
</html>
