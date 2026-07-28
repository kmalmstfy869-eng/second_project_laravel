<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title> @yield("namepage") Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="bg-light">

    <!-- ================= NAVBAR ================= -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

        <div class="container-fluid">

            <a class="navbar-brand fw-bold fs-3" href="#">
                BLOG ADMIN
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbar">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbar">

                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item mx-2">

                        <a href="{{route('dashboard')}}" class="nav-link">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item mx-2">

                        <a href="{{route('categories.index')}}" class="nav-link active">

                            Categories

                        </a>

                    </li>

                    <li class="nav-item mx-2">

                        <a href="#" class="nav-link">

                            Posts

                        </a>

                    </li>

                    <li class="nav-item mx-2">

                        <a href="#" class="nav-link">

                            Users

                        </a>

                    </li>

                    <li class="nav-item ms-4">

                        <img src="https://i.pravatar.cc/45" class="rounded-circle">

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    @yield('content')

    <footer class="bg-dark text-light mt-auto py-4">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6 text-center text-md-start">
                    <h5 class="mb-1 fw-bold">@yield("namepage") Management</h5>
                    <small class="text-secondary">
                        Laravel CRUD Dashboard
                    </small>
                </div>

                <div class="col-md-6 text-center text-md-end">

                    <a href="#" class="text-light me-3">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <a href="#" class="text-light me-3">
                        <i class="fab fa-twitter"></i>
                    </a>

                    <a href="#" class="text-light me-3">
                        <i class="fab fa-github"></i>
                    </a>

                    <a href="#" class="text-light">
                        <i class="fab fa-linkedin"></i>
                    </a>

                </div>

            </div>

            <hr class="border-secondary">

            <div class="text-center text-secondary">
                © 2026 @yield("namepage") Dashboard. All Rights Reserved.
            </div>
        </div>
    </footer>

    </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
