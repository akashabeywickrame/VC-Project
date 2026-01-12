<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Management | University of Peradeniya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="icon" class="icon" href="resources//logo2.png" sizes="16x16">
    <link rel="stylesheet" href="styles\style.css">
</head>

<body class="b1">
    <?php
    session_start();
    ?>
    <div class="p-2">
        <!-- nav -->
        <nav class="navbar">
            <div class="d-flex align-items-center justify-content-between w-100">
                <div class="d-flex align-items-center">
                    <img src="resources/logo.png" alt="Logo" width="100">
                    <span class="ml-2 text-white" style="font-size: 20px;">University of Peradeniya</span>
                </div>
                <a class="btn btn-light" href="#">Register</a>
            </div>
        </nav>
    </div>
    <div class="container-fluid d-flex align-items-center min-vh-100 justify-content-center">
        <div class="row justify-content-center w-100">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                <div class="container login p-4">
                    <h1 class="text-center mb-4">Login</h1>
                    <div id="msg" class="alert alert-danger border-danger alert-dismissible fade show d-none"
                        role="alert">
                        <strong class="text-danger">Error! : </strong><span class="error-msg text-black"></span>
                        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">User Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter username"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                            required>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="checkBox" name="checkBox">
                        <label class="form-check-label" for="exampleCheck1">Remember me</label>
                    </div>
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn button-dark w-100" onclick="login()">Login</button>
                    </div>
                    <div class="form-group mt-3 text-center">
                        <span>Forgot <a href="#">Password?</a></span><br>
                        <span>Don't have an account? <a href="#">Sign up here</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Bootstrap JS at the end of the body -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"
        integrity="sha384-B5skFZWz5Zl+2/8bI0dCzkSnJ75+89T+oZsiFj9oeB6ZKvCF0Cqn6PBAlmkE1R1g"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"
        integrity="sha384-QJHtvGhmr9b12zy4A6fYEqn0E96Pt87XRMRPYzUOBzw5yavPS5wjR0/eEdF6EX5y"
        crossorigin="anonymous"></script>
    <script src="styles\script.js"></script>
</body>

</html>