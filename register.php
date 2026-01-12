<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Management | University of Peradeniya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="icon" class="icon" href="resources//logo2.png" sizes="16x16">
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>
    <div class="p-2">
        <!-- nav -->
        <nav class="navbar">
            <div class="d-flex align-items-center justify-content-between w-100">
                <div class="d-flex align-items-center">
                    <img src="resources/logo.png" alt="Logo" width="100">
                    <span class="ml-2 text-white" style="font-size: 20px;">University of Peradeniya</span>
                </div>
                <a class="btn btn-light" href="index.php">Login</a>
            </div>
        </nav>
    </div>
    <div class="container-fluid d-flex align-items-center min-vh-100 justify-content-center">
        <div class="row justify-content-center w-100">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4 col-xl-3">
                <div class="container login p-4">
                    <h1 class="text-center">Register</h1>
                    <form onsubmit="register(event)">
                        <div id="msg" class="alert alert-danger border-danger alert-dismissible fade show d-none"
                            role="alert">
                            <strong class="text-danger">ERROR ! :</strong><span class="error-msg text-black"></span>
                            <button type="button" class="close" data-bs-dismiss="alert"
                                aria-label="Close">&times;</button>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">First Name
                            </label>
                            <input type="text" class="form-control" id="fname" aria-describedby="emailHelp"
                                placeholder="Enter First Name">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Last Name
                            </label>
                            <input type="text" class="form-control" id="lname" aria-describedby="emailHelp"
                                placeholder="Enter Last Name">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">User Email
                            </label>
                            <input type="email" class="form-control" id="username" aria-describedby="emailHelp"
                                placeholder="Enter Username">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">User Employment
                            </label>
                            <input type="text" class="form-control" id="employment" aria-describedby="emailHelp"
                                placeholder="Ex: Vice-Chancellor">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Password</label>
                            <input type="password" class="form-control" id="password" placeholder="Password">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Confirm Password</label>
                            <input type="password" class="form-control" id="confirmPassword"
                                placeholder="Confirm Password">
                        </div>
                        <div class="d-flex justify-content-center mb-3">
                            <button type="submit" class="btn button-dark" style="width: 100%"
                                onclick="register();">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="styles/script.js"></script>
</body>

</html>