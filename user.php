<?php
session_start();
include 'db_config/dbconn.php';

// Protect page
if (!isset($_SESSION['user_name'])) {
    header("Location: register.php");
    exit();
}

// Fetch Users
$users = [];
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .modal-header-dark-violet {
            background-color: #5d3570; /* Dark Violet/Plum */
            color: #ffc0cb; /* Light Pink text */
            border-bottom: 1px solid #ff69b4; /* Hot Pink border */
        }
        .modal-content-dark {
            background-color: #343a40; /* Dark Bootstrap background */
            color: #f8f9fa; /* Light text color */
        }
        .form-control-dark {
            background-color: #495057; /* Slightly lighter dark input background */
            color: #ffffff;
            border-color: #ff69b4; /* Pink border */
        }
        .form-control-dark:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 105, 180, 0.5); /* Pink glow on focus */
            border-color: #ff69b4;
        }
        .btn-girly-warning {
            background-color: #ff69b4; /* Hot Pink */
            border-color: #ff69b4;
            color: white;
        }
        .btn-girly-warning:hover {
            background-color: #e85a9f; /* Slightly darker pink on hover */
            border-color: #e85a9f;
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white text-center">
            <h2>USER MANAGEMENT</h2>
        </div>

        <div class="card-body">

            <div class="d-flex justify-content-between mb-3 align-items-center">
                
                <div class="d-flex align-items-center">
                    <h5>All Users</h5>
                    <button class="btn btn-outline-primary ms-3" onclick="window.location.href='index.php'">
                        Students
                    </button>
                </div>

                <div>
                    <span class="me-3">Welcome, <b><?php echo $_SESSION['user_name']; ?></b>!</span>

                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        Add User
                    </button>

                    <button class="btn btn-outline-danger" onclick="window.location.href='logout.php'">
                        Logout
                    </button>
                </div>
            </div>
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= $user['name'] ?></td>
                        <td><?= $user['email'] ?></td>
                        <td><?= $user['created_at'] ?? 'N/A' ?></td>
                        <td>

                            <button
                                class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editUserModal"
                                onclick="loadUser(
                                    <?= $user['id'] ?>,
                                    '<?= $user['name'] ?>',
                                    '<?= $user['email'] ?>'
                                )"
                            >
                                Edit
                            </button>

                          <button class="btn btn-danger btn-sm"
                                onclick="confirmDeleteUser(<?= $user['id'] ?>, '<?= htmlspecialchars($user['name']) ?>')">
                            Delete
                        </button>


                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="crud/save_user.php" method="POST">
                <div class="modal-body">

                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control mb-3" required>

                    <label>Email</label>
                    <input type="email" name="email" class="form-control mb-3" required>

                    <label>Password</label>
                    <input type="password" name="password" class="form-control mb-3" required>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save User</button>
                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-content-dark">
            
            <div class="modal-header modal-header-dark-violet">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="crud/update_user.php" method="POST">
                <div class="modal-body">

                    <input type="hidden" id="edit_id" name="id">

                    <label>Full Name</label>
                    <input type="text" id="edit_fullname" name="name" class="form-control mb-3 form-control-dark" required>

                    <label>Email</label>
                    <input type="email" id="edit_email" name="email" class="form-control mb-3 form-control-dark" required>

                    <label for="edit_password" class="form-label">New Password (optional)</label>
                    <input type="password" class="form-control form-control-dark" name="password" id="edit_password">

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-girly-warning">Save Changes</button>
                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteUserModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Are you sure you want to delete this user?</p>
                <h5 id="deleteUserName" class="fw-bold"></h5>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteUserForm" action="delete_user.php" method="POST" style="display: inline;">
                    <input type="hidden" name="id" id="delete_user_id">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Load User Data into Edit Modal
    function loadUser(id, fullname, email) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_fullname').value = fullname;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_password').value = "";
    }
   // delete user confirmation
    function confirmDeleteUser(id, name) {
    document.getElementById('delete_user_id').value = id;
    document.getElementById('deleteUserName').textContent = name;

    var deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    deleteModal.show();
}

</script>

</body>
</html>