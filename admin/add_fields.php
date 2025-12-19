<?php
include '../db.php';

$form_id = isset($_GET['form_id']) ? (int)$_GET['form_id'] : 0;
if ($form_id <= 0) {
    die("Invalid form");
}

$standardFields = [
  ['First Name','text',1],
  ['Last Name','text',1],
  ['Email','text',1],
  ['Mobile Number','number',1],
  ['Date of Birth','date',1],
  ['Age','number',0],
  ['Gender','radio',1,'Male,Female,Other'],
  ['Address','textarea',0],
  ['City','text',0],
  ['State','text',0],
  ['Pincode','number',0],

  ['Qualification','dropdown',1,'School,Diploma,UG,PG'],
  ['Course','text',0],
  ['College Name','text',0],
  ['Passing Year','number',0],
  ['Percentage','number',0],

  ['Experience','dropdown',1,'Fresher,1-2 Years,3-5 Years,5+ Years'],
  ['Current Company','text',0],
  ['Current Salary','number',0],
  ['Expected Salary','number',0],
  ['Notice Period','dropdown',0,'Immediate,15 Days,30 Days,60 Days'],

  ['Skills','text',1],
  ['Portfolio URL','text',0],
  ['LinkedIn Profile','text',0],
  ['GitHub Profile','text',0],
  ['Languages Known','checkbox',0,'English,Tamil,Hindi'],
  ['Hobbies','textarea',0],
  ['Willing to Relocate','radio',0,'Yes,No'],
  ['Any Comments','textarea',0]
];


if (isset($_POST['bulk_add']) && !empty($_POST['fields'])) {

    foreach ($_POST['fields'] as $index) {

        $f = $standardFields[$index];

        $conn->query("
            INSERT INTO form_fields (form_id, label, type, required)
            VALUES ($form_id, '{$f[0]}', '{$f[1]}', {$f[2]})
        ");

        $field_id = $conn->insert_id;

        if (isset($f[3])) {
            foreach (explode(',', $f[3]) as $opt) {
                $opt = trim($opt);
                $conn->query("
                    INSERT INTO field_options (field_id, option_text)
                    VALUES ($field_id, '$opt')
                ");
            }
        }
    }

    header("Location: add_fields.php?form_id=$form_id");
    exit;
}


if (isset($_POST['add_field'])) {

    $label = trim($_POST['label']);
    $type = $_POST['type'];
    $required = isset($_POST['required']) ? 1 : 0;

    $conn->query("
        INSERT INTO form_fields (form_id, label, type, required)
        VALUES ($form_id, '$label', '$type', $required)
    ");

    $field_id = $conn->insert_id;

    if (!empty($_POST['options'])) {
        foreach (explode(',', $_POST['options']) as $opt) {
            $opt = trim($opt);
            $conn->query("
                INSERT INTO field_options (field_id, option_text)
                VALUES ($field_id, '$opt')
            ");
        }
    }

    header("Location: add_fields.php?form_id=$form_id");
    exit;
}


if (isset($_GET['delete'])) {
    $fid = (int)$_GET['delete'];
    $conn->query("DELETE FROM field_options WHERE field_id=$fid");
    $conn->query("DELETE FROM form_fields WHERE id=$fid");
    header("Location: add_fields.php?form_id=$form_id");
    exit;
}

$form = $conn->query("SELECT * FROM forms WHERE id=$form_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Fields</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h4>Form: <?= htmlspecialchars($form['form_name']) ?></h4>

<h5 class="mt-3">Quick Add Fields</h5>
<form method="post" class="card p-3 mb-4">
<input type="hidden" name="bulk_add" value="1">

<div class="row">
<?php foreach ($standardFields as $i => $sf) { ?>
  <div class="col-md-4">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="fields[]" value="<?= $i ?>">
      <label class="form-check-label"><?= $sf[0] ?></label>
    </div>
  </div>
<?php } ?>
</div>

<button class="btn btn-primary mt-3">➕ Add Selected Fields</button>
</form>




<h5>Existing Fields</h5>
<table class="table table-bordered">
<tr class="table-dark">
<th>Label</th><th>Type</th><th>Required</th><th>Action</th>
</tr>

<?php
$q = $conn->query("SELECT * FROM form_fields WHERE form_id=$form_id");
if ($q->num_rows == 0) {
    echo "<tr><td colspan='4' class='text-center'>No fields added</td></tr>";
}
while ($f = $q->fetch_assoc()) {
?>
<tr>
<td><?= htmlspecialchars($f['label']) ?></td>
<td><?= $f['type'] ?></td>
<td><?= $f['required'] ? 'Yes' : 'No' ?></td>
<td>
<a href="add_fields.php?form_id=<?= $form_id ?>&delete=<?= $f['id'] ?>"
   onclick="return confirm('Delete field?')"
   class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<a href="manage_forms.php" class="btn btn-secondary">Back</a>

</body>
</html>
