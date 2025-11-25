<?php
session_start();
include 'db_config/dbconn.php';

// Protect page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center p-5 bg-dark text-white mb-3">CRUD APPLICATION USING PHP AND MYSQL</h1>

                <?php
                // Display success message
                if (isset($_GET['success'])) {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                    echo htmlspecialchars($_GET['success']);
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    echo '</div>';
                }

                // Display error message
                if (isset($_GET['error'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                    echo htmlspecialchars($_GET['error']);
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    echo '</div>';
                }
                ?>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="text-left">All Students</h3>

                    <div class="d-flex gap-2">
                        <button class="btn btn-secondary" onclick="window.location.href='user.php'">
                            <i class="bi bi-people"></i> Users
                        </button>

                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal">
                            <i class="bi bi-plus-circle"></i> Create
                        </button>

                        <button class="btn btn-danger" onclick="window.location.href='logout.php'">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                // db_config/dbconn.php is already included at the top of the file
                                $sql = "SELECT * FROM students";
                                $result = mysqli_query($conn, $sql);

                                if(!$result){
                                    // CORRECTED: Used $conn instead of undefined $connection
                                    die("Query failed: " . mysqli_error($conn));
                                }

                                while($row = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                    <td><?php echo $row['age']; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                                onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['first_name']); ?>', '<?php echo htmlspecialchars($row['last_name']); ?>', <?php echo $row['age']; ?>)">
                                            Edit
                                        </button>

                                        <button onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>')"
                                                class="btn btn-sm btn-danger">Delete</button>
                                    </td>
                                </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php 
    // Assuming 'component/modal.php' contains the 'studentModal' for creating a new student.
    include 'component/modal.php'; 
    ?>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this student?</p>
                <p><strong id="studentName"></strong></p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" action="crud/delete_student.php" method="POST" style="display: inline;">
                    <input type="hidden" name="id" id="deleteStudentId">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- EDIT STUDENT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-dark">

            <div class="modal-header modal-header-dark-violet">
                <h5 class="modal-title" id="editModalLabel">Edit Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="editForm" action="crud/pages/edit_student.php" method="POST">
                <div class="modal-body">

                    <input type="hidden" name="id" id="editStudentId">

                    <label for="editFirstName" class="form-label">First Name</label>
                    <input type="text" class="form-control mb-3 form-control-dark" id="editFirstName" name="first_name" required>

                    <label for="editLastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control mb-3 form-control-dark" id="editLastName" name="last_name" required>

                    <label for="editAge" class="form-label">Age</label>
                    <input type="number" class="form-control form-control-dark" id="editAge" name="age" required>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-girly-warning">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function confirmDelete(id, name) {
        document.getElementById('deleteStudentId').value = id;
        document.getElementById('studentName').textContent = name;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

   // Function to open Edit Modal and populate fields
        function openEditModal(id, firstName, lastName, age) {
            document.getElementById('editStudentId').value = id;
            document.getElementById('editFirstName').value = firstName;
            document.getElementById('editLastName').value = lastName;
            document.getElementById('editAge').value = age;

            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }


</script>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</html>