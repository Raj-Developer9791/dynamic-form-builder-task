<?php
include '../db.php';

$response_id = isset($_GET['response_id']) ? (int)$_GET['response_id'] : 0;

if ($response_id <= 0) {
    die("Invalid request");
}

$info = $conn->query("
    SELECT f.id AS form_id,
           f.form_name,
           r.user_name,
           r.submitted_at
    FROM form_responses r
    JOIN forms f ON f.id = r.form_id
    WHERE r.id = $response_id
")->fetch_assoc();

if (!$info) {
    die("Response not found");
}

$data = $conn->query("
    SELECT ff.label, rv.value
    FROM form_response_values rv
    JOIN form_fields ff ON ff.id = rv.field_id
    WHERE rv.response_id = $response_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Response Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h4>Form: <?= htmlspecialchars($info['form_name']) ?></h4>

<p>
    <strong>User:</strong> <?= htmlspecialchars($info['user_name'] ?? 'N/A') ?><br>
    <strong>Submitted At:</strong> <?= $info['submitted_at'] ?>
</p>

<table class="table table-bordered mt-3">
    <thead class="table-dark">
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>
    </thead>
    <tbody>

<?php
if ($data->num_rows == 0) {
    echo "<tr><td colspan='2' class='text-center'>No data found</td></tr>";
}

while ($row = $data->fetch_assoc()) {
?>
<tr>
    <td><?= htmlspecialchars($row['label']) ?></td>
    <td><?= htmlspecialchars($row['value']) ?></td>

</tr>
<?php } ?>

    </tbody>
</table>

<a href="view_responses.php?form_id=<?= $info['form_id'] ?>"
   class="btn btn-secondary">
 Back
</a>

</body>
</html>
