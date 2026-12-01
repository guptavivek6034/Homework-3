
<?php
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location:project_login.php");
    exit();
}

$id = $_GET['id'];
$manager_id = $_SESSION['manager_id'];

$msg = "";

$sql = $conn->prepare("select * from projects where id=? and manager_id=?");
$sql->bind_param('ii',$id,$manager_id);
$sql->execute();

$result = $sql->get_result();

if($result->num_rows == 0){
    die("Project Not Found");
}

$row = $result->fetch_assoc();


if($_SERVER["REQUEST_METHOD"]==='POST'){

    $name = $_POST['project_name'];
    $description = $_POST['project_description'];
    $status = $_POST['status'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $update = $conn->prepare("update projects set project_name=?,project_description=?,status=?,start_date=?,end_date=? where id=? and manager_id=?");

    $update->bind_param('sssssii',$name,$description,$status,$start_date,$end_date,$id,$manager_id);

    if($update->execute()){
        header("Location:dashboard.php");
       
    }
    else{
        $msg = "Error Updating Project";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Edit Project</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #0f172a, #1e40af, #0f766e);">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

    <div class="col-12 col-md-7 col-lg-6">

        <h2 class="text-center text-white fw-bold mb-4">
            Edit Project
        </h2>

        <div class="bg-white p-4 p-md-5 rounded-4 shadow-lg">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Project Name
                    </label>

                    <input
                    type="text"
                    name="project_name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($row['project_name']); ?>"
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
                    required><?php echo htmlspecialchars($row['project_description']); ?></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Status
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="pending"
                        <?php if($row['status']=='pending') echo 'selected'; ?>>
                            Pending
                        </option>

                        <option value="in-progress"
                        <?php if($row['status']=='in-progress') echo 'selected'; ?>>
                            In Progress
                        </option>

                        <option value="completed"
                        <?php if($row['status']=='completed') echo 'selected'; ?>>
                            Completed
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Start Date
                    </label>

                    <input
                    type="date"
                    name="start_date"
                    class="form-control"
                    value="<?php echo $row['start_date']; ?>"
                    required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        End Date
                    </label>

                    <input
                    type="date"
                    name="end_date"
                    class="form-control"
                    value="<?php echo $row['end_date']; ?>"
                    required>

                </div>

                <button type="submit"
                class="btn btn-primary w-100 btn-lg">
                    Update Project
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

</div>

</body>
</html>
