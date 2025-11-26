<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Helpz Donation</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="./node_modules/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .card {
            border: none;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            background: rgba(255,255,255,0.97);
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(26, 41, 128, 0.2);
            border-color: #1a2980;
        }
        .btn-login {
            background: #1a2980;
            color: white;
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: #151f60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 41, 128, 0.3);
            color: white;
        }
        .logo-text {
            color: #1a2980;
            font-size: 2.2rem;
            font-weight: 600;
        }
        .login-icon {
            color: #1a2980;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
    </style>

    <script>
    function validateLogin() {
        var name = document.getElementById("form2Example17").value;
        var password = document.getElementById("form2Example27").value;

        document.getElementById("nameError").innerHTML = '';
        document.getElementById("passwordError").innerHTML = '';

        if (name === "admin" && password === "12345") {
            window.location.href = "admin.php";
        } else {
            if (name !== "admin") {
                document.getElementById("nameError").innerHTML = "<small class='text-danger'>Incorrect username.</small>";
            }
            if (password !== "12345") {
                document.getElementById("passwordError").innerHTML = "<small class='text-danger'>Incorrect password.</small>";
            }
        }
    }
    </script>
</head>

<body>
    <section class="vh-100 d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-11 col-md-7 col-lg-5">
                    <div class="card" style="border-radius: 15px;">
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <i class="fas fa-hand-holding-heart login-icon"></i>
                                <div class="logo-text">Helpz Donation</div>
                            </div>

                            <h4 class="mb-4 text-dark">Admin Portal</h4>

                            <form onsubmit="event.preventDefault(); validateLogin();">
                                <div class="form-group mb-4">
                                    <input type="text" id="form2Example17" class="form-control form-control-lg" placeholder="Username"/>
                                    <div id="nameError" class="text-start mt-1"></div>
                                </div>

                                <div class="form-group mb-4">
                                    <input type="password" id="form2Example27" class="form-control form-control-lg" placeholder="Password"/>
                                    <div id="passwordError" class="text-start mt-1"></div>
                                </div>

                                <button type="submit" class="btn btn-login w-100 mt-2">
                                    Sign In <i class="fas fa-sign-in-alt ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
