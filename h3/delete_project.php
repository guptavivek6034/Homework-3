
<?php
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location:project_login.php");
    exit();
}

$id = $_GET['id'];
$manager_id = $_SESSION['manager_id'];

if($_SERVER["REQUEST_METHOD"]==='POST'){

    $sql = $conn->prepare("delete from projects where id=? and manager_id=?");

    $sql->bind_param('ii',$id,$manager_id);

    if($sql->execute()){
        header("Location:dashboard.php");

    }
    else{
        echo "Error deleting project";
    }
}


$sql = $conn->prepare("select * from projects where id=? and manager_id=?");

$sql->bind_param('ii',$id,$manager_id);
$sql->execute();

$result = $sql->get_result();

if($result->num_rows == 0){
    die("Project Not Found");
}

$row = $result->fetch_assoc();
?>

<!doctype html>
<html lang="en">

<head>
    <title>Delete Project</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="col-12 col-md-6">

        <div class="bg-white p-5 rounded-4 shadow text-center">

            <h2 class="text-danger mb-4">
                Delete Project
            </h2>

            <p class="fs-5">
                Are you sure you want to delete this project?
            </p>

            <h5 class="mb-4">
                <?php echo htmlspecialchars($row['project_name']); ?>
            </h5>

            <form method="POST">

                <button type="submit"
                class="btn btn-danger">
                    Yes, Delete
                </button>

                <a href="dashboard.php"
                class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
