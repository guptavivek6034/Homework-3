
<?php
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location:project_login.php");
}

$manager_id = $_SESSION['manager_id'];

$sql = $conn->prepare("select * from projects where manager_id=?");
$sql->bind_param('i',$manager_id);
$sql->execute();

$result = $sql->get_result();
?>

<!doctype html>
<html lang="en">

<head>
    <title>Project Dashboard</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">


<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            Project Management System
        </a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>
</nav>

<div class="container mt-4">


    <div class="bg-white p-4 rounded shadow-sm mb-4">

        <h3>
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
        </h3>

        <p class="text-muted mb-0">
            Manage your projects and tasks here.
        </p>

    </div>


    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4>Current Projects</h4>

        <a href="add_project.php" class="btn btn-primary">
            + Add Project
        </a>

    </div>


    <div class="table-responsive bg-white p-3 rounded shadow-sm">

        <table class="table table-bordered table-hover text-center">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Project Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            <?php
            if($result->num_rows > 0){

                while($row = $result->fetch_assoc()){
            ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td>
                        <?php echo $row['project_name']; ?>
                    </td>

                    <td>
                        <?php echo $row['project_description']; ?>
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>

                    <td><?php echo $row['start_date']; ?></td>

                    <td><?php echo $row['end_date']; ?></td>

                    <td>

                        <a href="edit_project.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="delete_project.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to delete this project?')">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php
                }

            }
            else{
            ?>

                <tr>
                    <td colspan="8">
                        No Projects Found
                    </td>
                </tr>

            <?php
            }
            ?>

            </tbody>

        </table>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
