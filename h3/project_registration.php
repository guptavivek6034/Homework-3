
<?php
include 'db.php';

$msg = "";

if($_SERVER["REQUEST_METHOD"]==='POST'){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['pass'],PASSWORD_DEFAULT);

    $sql = $conn->prepare("insert into project_managers(full_name,email,username,password) values(?,?,?,?)");

    $sql->bind_param('ssss',$name,$email,$username,$password);

    if($sql->execute()){
        header("Location:project_login.php");
        
    }
    else{
        $msg = "Registration Failed. Username may already exist.";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Project Manager Registration</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #0f172a, #1e40af, #0f766e);">

<main class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="col-12 col-md-7 col-lg-5">

        <h2 class="text-center text-white fw-bold mb-4">
            Project Manager Registration
        </h2>

        <p class="text-center text-white mb-4">
            Create your account to get started
        </p>

        <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>

                    <input type="text"
                    class="form-control form-control-lg"
                    name="name"
                    placeholder="Enter your full name"
                    required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>

                    <input type="email"
                    class="form-control form-control-lg"
                    name="email"
                    placeholder="Enter your email"
                    required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>

                    <input type="text"
                    class="form-control form-control-lg"
                    name="username"
                    placeholder="Enter username"
                    required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>

                    <input type="password"
                    class="form-control form-control-lg"
                    name="pass"
                    placeholder="Enter password"
                    required>
                </div>

                <button type="submit"
                class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                    Register
                </button>

                <p class="text-danger text-center mt-3">
                    <?php echo $msg; ?>
                </p>

                <p class="text-center mt-3 mb-0">
                    Already have an account?

                    <a href="project_login.php"
                    class="text-primary fw-semibold text-decoration-none">
                        Login
                    </a>
                </p>

            </form>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
