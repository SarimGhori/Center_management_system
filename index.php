<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tuition Center Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(to right, #1d2671, #c33764);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card{
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-lg">
                <div class="card-body text-center p-5">

                    <h1 class="mb-3 fw-bold">🎓 Tuition Center</h1>
                    <h4 class="text-muted mb-4">Management System</h4>

                    <p class="mb-4">
                        Manage Students, Teachers, Attendance & Fees efficiently
                    </p>

                    <div class="row mt-4">
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-primary">
                                <div class="card-body">
                                    <h5 class="card-title">Admin Panel</h5>
                                    <p class="card-text">Full system control</p>
                                    <a href="login.php" class="btn btn-primary w-100">
                                        Admin Login
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-success">
                                <div class="card-body">
                                    <h5 class="card-title">Teacher Panel</h5>
                                    <p class="card-text">Attendance & Students</p>
                                    <a href="teacher/login.php" class="btn btn-success w-100">
                                        Teacher Login
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-warning">
                                <div class="card-body">
                                    <h5 class="card-title">About System</h5>
                                    <p class="card-text">College Project</p>
                                    <button class="btn btn-warning w-100" disabled>
                                        Version 1.0
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="mt-4">

                    <p class="text-muted mb-0">
                        © <?php echo date("Y"); ?> Tuition Center Management System
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
