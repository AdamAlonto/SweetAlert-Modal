<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit(); } 

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: index.php");
    exit(); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
         <a class="navbar-brand" href="#">User Management</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="all_users.php">All Users</a>
                </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>All Users</h4>
                        <div class="d-flex justify-content-between">
                        <input type="text" id="searchInput" class="form-control w-25" placeholder="Search users...">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>
                        </div>
                 </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Is Admin</th>
                                <th>Date Added</th>
                            </tr>
                            </thead>
                        <tbody id="usersTableBody">
                         </tbody>
                       </table>
                  </div>
                </div>
        </div>
        </div>
    </div>

    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm" novalidate>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username">
                        </div>
                        <div class="mb-3">
                            <label for="firstname" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="firstname" name="firstname">
                        </div>
                        <div class="mb-3">
                            <label for="lastname" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="lastname" name="lastname">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin">
                            <label class="form-check-label" for="is_admin">Is Admin</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const usersTableBody = document.getElementById('usersTableBody');
            const searchInput = document.getElementById('searchInput');
            let users = [];

            function fetchUsers() {
                fetch('api.php?action=get_users')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            users = data.users;
                            renderUsers(users);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Uh Oh...',
                                text: data.message,
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Uh Oh...',
                            text: 'Something went wrong while fetching users!',
                        });
                    });
            }

            function renderUsers(usersToRender) {
                usersTableBody.innerHTML = '';
                usersToRender.forEach(user => {
                    const row = `
                        <tr>
                            <td>${user.id}</td>
                            <td>${user.username}</td>
                            <td>${user.firstname}</td>
                            <td>${user.lastname}</td>
                            <td>${user.is_admin == 1 ? 'Yes' : 'No'}</td>
                            <td>${user.date_added}</td>
                        </tr>`;
                    usersTableBody.innerHTML += row;
                });
            }

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const filteredUsers = users.filter(user => {
                    return user.username.toLowerCase().includes(searchTerm) ||
                           user.firstname.toLowerCase().includes(searchTerm) ||
                           user.lastname.toLowerCase().includes(searchTerm);
                });
                renderUsers(filteredUsers);
            });

            document.getElementById('addUserForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const username = this.username.value;
                const firstname = this.firstname.value;
                const lastname = this.lastname.value;
                const password = this.password.value;
                const confirm_password = this.confirm_password.value;
                const is_admin = this.is_admin.checked;

                if (!username || !firstname || !lastname || !password || !confirm_password) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Uh Oh...',
                        text: 'All fields are required!',
                    });
                    return;
                }

                if (password.length < 8) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Uh Oh...',
                        text: 'Password must be at least 8 characters long!',
                    });
                    return;
                }

                if (password !== confirm_password) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Uh Oh...',
                        text: 'Passwords do not match!',
                    });
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'register');
                formData.append('username', username);
                formData.append('firstname', firstname);
                formData.append('lastname', lastname);
                formData.append('password', password);
                formData.append('is_admin', is_admin ? 1 : 0);

                fetch('api.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'User added successfully!',
                        }).then(() => {
                            const addUserModal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                            addUserModal.hide();
                            fetchUsers();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Uh Oh...',
                            text: data.message,
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Uh Oh...',
                        text: 'Something went wrong!',
                    });
                });
            });

            fetchUsers();
        });
    </script>
</body>
</html>
