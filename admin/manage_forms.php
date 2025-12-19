<?php
include '../db.php';
$forms = $conn->query("SELECT * FROM forms ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Forms</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h3>Manage Forms</h3>

<a href="create_form.php" class="btn btn-success mb-3">+ New Form</a>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>Form Name</th>
    <th width="40%">Action</th>
</tr>
</thead>

<tbody>
<?php while($f = $forms->fetch_assoc()) { ?>
<tr>
    <td><?= htmlspecialchars($f['form_name']) ?></td>
    <td>
        <a href="add_fields.php?form_id=<?= $f['id'] ?>" class="btn btn-info btn-sm">Add Fields</a>

        <a href="view_responses.php?form_id=<?= $f['id'] ?>" class="btn btn-secondary btn-sm">Responses</a>

        <a href="edit_form.php?id=<?= $f['id'] ?>" class="btn btn-warning btn-sm">Edit</a>

        <a href="delete_form.php?id=<?= $f['id'] ?>"
           onclick="return confirm('Delete this form? All fields & responses will be removed!')"
           class="btn btn-danger btn-sm">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

<a href="../index.php" class="btn btn-dark">Back</a>

</body>
</html>
