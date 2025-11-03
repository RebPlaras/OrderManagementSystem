document.addEventListener('DOMContentLoaded', () => {
    const usersTableBody = document.getElementById('users-table-body');
    const addUserForm = document.getElementById('add-user-form');
    const currentUserId = document.body.dataset.userId;

    const fetchUsers = async () => {
        const response = await fetch('../api/users.php');
        const users = await response.json();

        usersTableBody.innerHTML = '';

        users.forEach(user => {
            const row = document.createElement('tr');

            let actionButton = '';
            if (user.id !== currentUserId) {
                actionButton = `<button class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded" onclick="toggleUserStatus(${user.id}, '${user.status}')">
                    ${user.status === 'active' ? 'Suspend' : 'Activate'}
                </button>`;
            }

            row.innerHTML = `
                <td class="border px-4 py-2">${user.id}</td>
                <td class="border px-4 py-2">${user.username}</td>
                <td class="border px-4 py-2">${user.role}</td>
                <td class="border px-4 py-2">${user.status}</td>
                <td class="border px-4 py-2">${user.date_added}</td>
                <td class="border px-4 py-2">${actionButton}</td>
            `;

            usersTableBody.appendChild(row);
        });
    };

    if (addUserForm) {
        addUserForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const role = document.getElementById('role').value;

            const response = await fetch('../api/users.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password, role })
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message
                });
                fetchUsers();
                addUserForm.reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: data.message
                });
            }
        });
    }

    window.toggleUserStatus = async (userId, currentStatus) => {
        const newStatus = currentStatus === 'active' ? 'suspended' : 'active';

        const response = await fetch('../api/users.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: userId, status: newStatus })
        });

        const data = await response.json();

        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message
            });
            fetchUsers();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: data.message
            });
        }
    };

    fetchUsers();
});