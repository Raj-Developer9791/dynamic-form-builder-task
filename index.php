<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dynamic Form Builder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #5967a1ff, #71558cff);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .main-card {
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }
        .role-card {
            transition: all 0.3s ease;
            border-radius: 15px;
        }
        .role-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .icon-box {
            font-size: 50px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-10 col-sm-12">
            <div class="card main-card p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold"> Dynamic Form Builder</h2>
                    <p class="text-muted">
                        Create forms dynamically, collect user responses & manage easily
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card role-card h-100 text-center p-4">
                            <div class="icon-box text-primary mb-3">
                            
                            </div>
                            <h4 class="fw-bold">Admin Panel</h4>
                            <p class="text-muted">
                                Create forms, add/edit fields, view responses
                            </p>
                            <a href="admin/manage_forms.php"
                               class="btn btn-primary btn-lg w-100">
                                Go to Admin
                            </a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card role-card h-100 text-center p-4">
                            <div class="icon-box text-success mb-3">
                                
                            </div>
                            <h4 class="fw-bold">User Forms</h4>
                            <p class="text-muted">
                                Fill available forms and submit responses
                            </p>
                            <a href="user/forms.php"
                               class="btn btn-success btn-lg w-100">
                                Fill a Form
                            </a>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <p class="text-center text-muted mb-0">
                    © <?= date('Y') ?> Dynamic Form Builder | PHP & MySQL
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
