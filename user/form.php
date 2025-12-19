<?php
include '../db.php';

$form_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($form_id <= 0) {
    die("Invalid form");
}

$form = $conn->query("SELECT * FROM forms WHERE id=$form_id")->fetch_assoc();
$fields = $conn->query("SELECT * FROM form_fields WHERE form_id=$form_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($form['form_name']) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

.form-wrapper{
    max-width:900px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 15px 30px rgba(0,0,0,0.1);
    animation:fadeUp .6s ease;
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

.form-title{
    border-bottom:2px solid #eee;
    padding-bottom:10px;
    margin-bottom:25px;
}

.required{
    color:red;
}

.form-control,
.form-select{
    border-radius:10px;
    padding:10px;
}

.form-check-input{
    cursor:pointer;
}

.submit-btn{
    padding:12px;
    font-size:18px;
    border-radius:12px;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="form-wrapper">

    <h3 class="form-title text-center">
        <?= htmlspecialchars($form['form_name']) ?>
    </h3>

    <form method="post" action="submit.php">

        <input type="hidden" name="form_id" value="<?= $form_id ?>">

        <div class="mb-4">
            <label class="form-label fw-semibold">
                User Name <span class="required">*</span>
            </label>
            <input type="text"
                   name="user_name"
                   class="form-control"
                   placeholder="Enter your name"
                   required>
        </div>

        <div class="row">
        <?php while($f = $fields->fetch_assoc()){ ?>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    <?= htmlspecialchars($f['label']) ?>
                    <?= $f['required'] ? '<span class="required">*</span>' : '' ?>
                </label>

                <?php
                $name = "field_" . $f['id'];
                $req  = $f['required'] ? 'required' : '';

                if ($f['type'] == 'text') {
                    echo "<input type='text' name='$name' class='form-control' $req>";
                }

                elseif ($f['type'] == 'number') {
                    echo "<input type='number' name='$name' class='form-control' $req>";
                }

                elseif ($f['type'] == 'date') {
                    echo "<input type='date' name='$name' class='form-control' $req>";
                }

                elseif ($f['type'] == 'textarea') {
                    echo "<textarea name='$name' class='form-control' rows='3' $req></textarea>";
                }

                elseif ($f['type'] == 'dropdown') {
                    echo "<select name='$name' class='form-select' $req>";
                    echo "<option value=''>-- Select --</option>";
                    $opts = $conn->query("SELECT * FROM field_options WHERE field_id=".$f['id']);
                    while($o = $opts->fetch_assoc()){
                        echo "<option value='{$o['option_text']}'>".$o['option_text']."</option>";
                    }
                    echo "</select>";
                }

                elseif ($f['type'] == 'radio') {
                    $opts = $conn->query("SELECT * FROM field_options WHERE field_id=".$f['id']);
                    echo "<div class='d-flex flex-wrap gap-3'>";
                    while($o = $opts->fetch_assoc()){
                        echo "
                        <div class='form-check'>
                            <input class='form-check-input'
                                   type='radio'
                                   name='$name'
                                   value='{$o['option_text']}'
                                   $req>
                            <label class='form-check-label'>
                                {$o['option_text']}
                            </label>
                        </div>";
                    }
                    echo "</div>";
                }

                elseif ($f['type'] == 'checkbox') {
                    $opts = $conn->query("SELECT * FROM field_options WHERE field_id=".$f['id']);
                    echo "<div class='d-flex flex-wrap gap-3'>";
                    while($o = $opts->fetch_assoc()){
                        echo "
                        <div class='form-check'>
                            <input class='form-check-input'
                                   type='checkbox'
                                   name='{$name}[]'
                                   value='{$o['option_text']}'>
                            <label class='form-check-label'>
                                {$o['option_text']}
                            </label>
                        </div>";
                    }
                    echo "</div>";
                }
                ?>
            </div>

        <?php } ?>
        </div>

        <div class="text-center mt-4">
            <button class="btn btn-success submit-btn w-100">
                Submit Form
            </button>
        </div>

    </form>

</div>
</div>

</body>
</html>
