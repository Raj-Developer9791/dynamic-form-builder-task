<?php
include '../db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Invalid request");

$form = $conn->query("SELECT * FROM forms WHERE id=$id")->fetch_assoc();
if (!$form) die("Form not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['form_name']);
    if ($name == '') die("Form name required");

    $stmt = $conn->prepare("UPDATE forms SET form_name=? WHERE id=?");
    $stmt->bind_param("si", $name, $id);
    $stmt->execute();

    header("Location: manage_forms.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: radial-gradient(circle at top,#1d2671,#c33764);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.glass-card{
    width:100%;
    max-width:480px;
    background:rgba(255,255,255,0.15);
    backdrop-filter: blur(14px);
    border-radius:18px;
    padding:30px;
    box-shadow:0 20px 45px rgba(0,0,0,0.35);
    animation: slideFade .7s ease;
}

@keyframes slideFade{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.btn-update{
    background:linear-gradient(135deg,#00c6ff,#0072ff);
    border:none;
    border-radius:12px;
    padding:10px;
    font-weight:600;
    color:#fff;
    transition:.3s;
}

.btn-update:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,114,255,.5);
}

.btn-cancel{
    border-radius:12px;
}
</style>
</head>

<body>

<div class="glass-card text-white">

    <h4 class="fw-bold text-center mb-2">
     Edit Form
    </h4>

    <p class="text-center text-light mb-4">
        Update your form name below
    </p>

    <form method="post">

        <div class="mb-3">
            <label class="form-label fw-semibold">Form Name</label>
            <input type="text"
                   name="form_name"
                   value="<?= htmlspecialchars($form['form_name']) ?>"
                   class="form-control"
                   required>
        </div>

        <button class="btn btn-update w-100 mb-2">
            Save Changes
        </button>

        <a href="manage_forms.php"
           class="btn btn-outline-light w-100 btn-cancel">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
