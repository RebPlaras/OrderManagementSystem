<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../login.php');
    exit();
}
$current_user_id = $_SESSION['user_id'];
$title = "Manage Users";
include 'header.php';
?>
<body class="bg-gray-100 text-gray-800" data-user-id="<?php echo $current_user_id; ?>">
    <?php include 'navbar.php'; ?>
    <div class="container mx-auto p-6">
        <div class="bg-white p-8 rounded-lg shadow-md mb-6">
            <h2 class="text-xl font-semibold mb-4">Add New User</h2>
            <form id="add-user-form">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="username">Username</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="username" type="text" placeholder="Username">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="password" type="password" placeholder="Password">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="role">Role</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="role">
                        <option value="admin">Admin</option>
                        <option value="superadmin">Superadmin</option>
                    </select>
                </div>
                <button class="bg-[#8151A3] hover:bg-[#A46DC7] text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                    Add User
                </button>
            </form>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-4">Users List</h2>
            <table class="min-w-full bg-white">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4">ID</th>
                        <th class="py-2 px-4">Username</th>
                        <th class="py-2 px-4">Role</th>
                        <th class="py-2 px-4">Status</th>
                        <th class="py-2 px-4">Date Added</th>
                        <th class="py-2 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody id="users-table-body"></tbody>
            </table>
        </div>
    </div>
    <script src="../assets/js/superadmin.js"></script>
</body>
</html>