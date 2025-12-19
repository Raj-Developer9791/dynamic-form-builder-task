<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['form_name']);
    if ($name !== '') {
        $conn->query("INSERT INTO forms(form_name) VALUES ('$name')");
        header("Location: manage_forms.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create New Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body{
        background: linear-gradient(135deg,#667eea,#764ba2);
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
    }
    .card{
        width:100%;
        max-width:420px;
        border:none;
        border-radius:16px;
        box-shadow:0 15px 35px rgba(0,0,0,.25);
        animation: fadeIn 0.6s ease;
    }
    @keyframes fadeIn{
        from{opacity:0; transform:translateY(30px)}
        to{opacity:1; transform:none}
    }
    .form-control{
        border-radius:10px;
        padding:12px;
    }
    .btn-primary{
        border-radius:10px;
        padding:10px;
        font-weight:600;
        transition:.3s;
    }
    .btn-primary:hover{
        transform:translateY(-2px);
        box-shadow:0 8px 18px rgba(13,110,253,.4);
    }
</style>
</head>

<body>

<div class="card p-4">
    <h4 class="text-center mb-3 fw-bold"> Create New Form</h4>
    <p class="text-muted text-center mb-4">
        Enter a form name to start building dynamic fields
    </p>

    <form method="post">
        <div class="mb-3">
            <label class="form-label fw-semibold">Form Name</label>
            <input
                name="form_name"
                class="form-control"
                placeholder="Eg: Job Application"
                required
            >
        </div>

        <button class="btn btn-primary w-100">
           Create Form
        </button>

        <a href="manage_forms.php"
           class="btn btn-outline-secondary w-100 mt-3">
             Back
        </a>
    </form>
</div>

</body>
</html>
