<?php include '../db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Select Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0d6efd,#6610f2);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.form-wrapper{
    background:#fff;
    border-radius:15px;
    padding:30px;
    width:100%;
    max-width:900px;
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
    animation:fadeUp 0.8s ease;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.form-card{
    border:none;
    border-radius:12px;
    transition:all 0.3s ease;
    cursor:pointer;
}

.form-card:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow:0 15px 30px rgba(0,0,0,0.15);
}

.form-icon{
    width:55px;
    height:55px;
    border-radius:50%;
    background:#0d6efd;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
}

.open-btn{
    transition:all 0.3s ease;
}

.form-card:hover .open-btn{
    background:#0d6efd;
    color:#fff;
}
</style>
</head>

<body>

<div class="form-wrapper">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Available Forms</h2>
        <p class="text-muted">Choose a form and submit your details</p>
    </div>

    <div class="row g-4">
        <?php
        $q = $conn->query("SELECT * FROM forms");
        while($f = $q->fetch_assoc()){
        ?>
        <div class="col-md-4 col-sm-6">
            <div class="card form-card h-100">
                <div class="card-body text-center">
                   <div class="form-icon mx-auto mb-3"
     style="
       width:90px;
       height:90px;
       border-radius:50%;
       background:linear-gradient(135deg,#0d6efd,#6610f2);
       display:flex;
       align-items:center;
       justify-content:center;
       box-shadow:0 10px 25px rgba(0,0,0,0.25);
     ">
     
  <img src="../assets/images/form-icon.png"
       alt="Form Icon"
       style="
         width:45px;
         height:45px;
         object-fit:contain;
       ">
</div>

                    <h5 class="fw-semibold">
                        <?= htmlspecialchars($f['form_name']) ?>
                    </h5>
                    <p class="text-muted small">
                        Click to open this form
                    </p>

                    <a href="form.php?id=<?= $f['id'] ?>"
                       class="btn btn-outline-primary open-btn w-100">
                        Open Form
                    </a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <div class="text-center mt-4">
        <a href="../index.php" class="btn btn-dark px-4">
             Back to Home
        </a>
    </div>

</div>

</body>
</html>
