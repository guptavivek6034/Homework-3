
<?php
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location:project_login.php");

}

$msg = "";

if($_SERVER["REQUEST_METHOD"]==='POST'){

    $name = $_POST['project_name'];
    $description = $_POST['project_description'];
    $status = $_POST['status'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $manager_id = $_SESSION['manager_id'];

    $sql = $conn->prepare("insert into projects(manager_id,project_name,project_description,status,start_date,end_date) values(?,?,?,?,?,?)");

    $sql->bind_param('isssss',$manager_id,$name,$description,$status,$start_date,$end_date);

    if($sql->execute()){
        header("Location:dashboard.php");
        exit();
    }
    else{
        $msg = "Error adding project!";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Add Project</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #0f172a, #1e40af, #0f766e);">

<header class="container pt-3">

    <nav class="navbar navbar-expand-md navbar-light bg-white rounded-4 shadow-lg">

        <div class="container">

            <a class="navbar-brand" href="dashboard.php">
                Project Management System
            </a>

            <span class="fw-bold">
                Hello <?php echo htmlspecialchars($_SESSION['username']); ?>
            </span>

            <a href="logout.php" class="btn btn-outline-danger">
                Logout
            </a>

        </div>

    </nav>

</header>

<main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

    <div class="col-12 col-md-7 col-lg-6">

        <h2 class="text-center text-white fw-bold mb-4">
            Add New Project
        </h2>

        <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Project Name
                    </label>

                    <input
                    type="text"
                    name="project_name"
                    class="form-control form-control-lg"
                    placeholder="Enter project name"
                    required>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Project Description
                    </label>

                    <textarea
                    name="project_description"
                    class="form-control"
                    rows="3"
                    placeholder="Enter project description"
                    required></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Status
                    </label>

                    <select name="status" class="form-select form-select-lg" required>

                        <option value="">Select Status</option>
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Start Date
                    </label>

                    <input
                    type="date"
                    name="start_date"
                    class="form-control form-control-lg"
                    required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        End Date
                    </label>

                    <input
                    type="date"
                    name="end_date"
                    class="form-control form-control-lg"
                    required>

                </div>

                <button
                type="submit"
                class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                    Add Project
                </button>

                <p class="text-danger text-center mt-3">
                    <?php echo $msg; ?>
                </p>

                <a href="dashboard.php"
                class="btn btn-secondary w-100 mt-2">
                    Back to Dashboard
                </a>

            </form>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
