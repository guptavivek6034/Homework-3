
<?php
include 'db.php';

$msg = "";

if($_SERVER["REQUEST_METHOD"]==='POST'){

    $username = $_POST['username'];
    $password = $_POST['pass'];

    $sql = $conn->prepare("select * from project_managers where username=?");

    $sql->bind_param('s',$username);

    $sql->execute();

    $result = $sql->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        if(password_verify($password,$row['password'])){

            $_SESSION['username'] = $row['username'];
            $_SESSION['manager_id'] = $row['id'];

            header("Location:dashboard.php");
          

        }
        else{
            $msg = "Invalid Password";
        }

    }
    else{
        $msg = "Username Not Found";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Project Manager Login</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #0f172a, #1e40af, #0f766e);">

<main class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="col-12 col-md-6 col-lg-4">

        <h2 class="text-center text-white fw-bold mb-4">
            Project Manager Login
        </h2>

        <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Username
                    </label>

                    <input type="text"
                    name="username"
                    class="form-control form-control-lg"
                    placeholder="Enter username"
                    required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <input type="password"
                    name="pass"
                    class="form-control form-control-lg"
                    placeholder="Enter password"
                    required>
                </div>

                <button type="submit"
                class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                    Login
                </button>

                <p class="text-danger text-center mt-3">
                    <?php echo $msg; ?>
                </p>

                <p class="text-center mt-3 mb-0">
                    Don't have an account?

                    <a href="project_registration.php"
                    class="text-primary fw-semibold text-decoration-none">
                        Register
                    </a>
                </p>

            </form>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
