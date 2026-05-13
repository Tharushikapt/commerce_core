<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users | Smart Commerce Core</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>body { font-family: 'Public Sans', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen">
  <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <div class="flex items-center gap-2">
      <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 48 48"><path d="M42.4379 44C42.4379 44 36.0744 33.9038 41.1692 24C46.8624 12.9336 42.2078 4 42.2078 4L7.01134 4C7.01134 4 11.6577 12.932 5.96912 23.9969C0.876273 33.9029 7.27094 44 7.27094 44L42.4379 44Z" /></svg>
      <span class="text-xl font-bold text-blue-700">Manage Users</span>
    </div>
    <div>
      <span class="mr-4 text-gray-700 font-semibold"><?= htmlspecialchars($_SESSION['username']) ?> (<?= htmlspecialchars($_SESSION['email']) ?>)</span>
      <a href="<?= BASE_URL ?>/auth/logout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
    </div>
  </header>

  <main class="max-w-7xl mx-auto py-10 px-4">

    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-center flex-1">All Users</h1>
      <button onclick="openAddUserModal()" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Add User
      </button>
    </div>

    <!-- Filter Section -->
    <div class="bg-white p-4 shadow rounded-lg mb-6">
      <label class="text-gray-700 font-semibold mb-3 block">Filter by Role:</label>
      <div class="flex flex-wrap gap-2">
        <button onclick="filterByRole('all')" class="filter-btn px-4 py-2 rounded font-medium transition active bg-blue-600 text-white" data-role="all">
          All Users
        </button>
        <button onclick="filterByRole('admin')" class="filter-btn px-4 py-2 rounded font-medium transition bg-gray-200 text-gray-700 hover:bg-gray-300" data-role="admin">
          Admins
        </button>
        <button onclick="filterByRole('tutor')" class="filter-btn px-4 py-2 rounded font-medium transition bg-gray-200 text-gray-700 hover:bg-gray-300" data-role="tutor">
          Tutors
        </button>
        <button onclick="filterByRole('student')" class="filter-btn px-4 py-2 rounded font-medium transition bg-gray-200 text-gray-700 hover:bg-gray-300" data-role="student">
          Students
        </button>
        <button onclick="filterByRole('parent')" class="filter-btn px-4 py-2 rounded font-medium transition bg-gray-200 text-gray-700 hover:bg-gray-300" data-role="parent">
          Parents
        </button>
      </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white shadow rounded-lg overflow-x-auto">
      <table class="min-w-full text-sm text-left text-gray-600">
        <thead class="bg-blue-100 text-blue-800 uppercase text-xs">
          <tr>
            <th class="px-4 py-3">User ID</th>
            <th class="px-4 py-3">Username</th>
            <th class="px-4 py-3">Email</th>
            <th class="px-4 py-3">Role</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Created</th>
            <th class="px-4 py-3 text-center">Actions</th>
          </tr>
        </thead>
        <tbody id="usersTableBody">
          <?php if (!empty($data['all_users'])): ?>
            <?php foreach ($data['all_users'] as $user): ?>
              <tr class="border-b hover:bg-gray-50 user-row" data-role="<?= strtolower($user->role) ?>">
                <td class="px-4 py-3"><?= $user->user_id ?></td>
                <td class="px-4 py-3 font-medium"><?= htmlspecialchars($user->username) ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($user->email) ?></td>
                <td class="px-4 py-3">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold
                    <?php 
                      if ($user->role === 'admin') echo 'bg-red-100 text-red-800';
                      elseif ($user->role === 'tutor') echo 'bg-purple-100 text-purple-800';
                      elseif ($user->role === 'student') echo 'bg-blue-100 text-blue-800';
                      elseif ($user->role === 'parent') echo 'bg-green-100 text-green-800';
                    ?>">
                    <?= ucfirst($user->role) ?>
                  </span>
                </td>
                <td class="px-4 py-3">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold
                    <?php 
                      echo (isset($user->status) && $user->status === 'deactivated') 
                        ? 'bg-red-100 text-red-800' 
                        : 'bg-green-100 text-green-800';
                    ?>">
                    <?= isset($user->status) ? ucfirst($user->status) : 'Active' ?>
                  </span>
                </td>
                <td class="px-4 py-3"><?= isset($user->created_at) ? date('M d, Y', strtotime($user->created_at)) : 'N/A' ?></td>
                <td class="px-4 py-3 text-center">
                  <div class="flex justify-center gap-2">
                    <!-- View Button -->
                    <button onclick="openUserModal(<?= $user->user_id ?>)" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded transition" title="View Details">
                      <i class="fas fa-eye"></i>
                    </button>
                    
                    <!-- Edit Button -->
                    <button onclick="openEditModal(<?= $user->user_id ?>)" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded transition" title="Edit">
                      <i class="fas fa-edit"></i>
                    </button>
                    
                    <!-- Delete Button -->
                    <a href="<?= BASE_URL ?>/user/manage?delete=<?= $user->user_id ?>" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded transition" title="Delete">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="7" class="px-4 py-3 text-center text-gray-500">No users found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
      <div class="text-gray-600 text-sm">
        Showing <span id="startIndex">1</span> to <span id="endIndex">10</span> of <span id="totalCount"><?= count($data['all_users']) ?></span> users
      </div>
      <div class="flex gap-2">
        <button onclick="previousPage()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">← Previous</button>
        <div id="pageNumbers" class="flex gap-1"></div>
        <button onclick="nextPage()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Next →</button>
      </div>
    </div>

    <div class="mt-8 text-center">
      <a href="<?= BASE_URL ?>/dashboard/admin" class="text-blue-600 hover:underline">← Back to Dashboard</a>
    </div>
  </main>

  <!-- User Details Modal -->
  <div id="userModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full mx-4">
      <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">User Details</h2>
        <button onclick="closeUserModal()" class="text-white hover:text-gray-200 text-2xl">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div class="p-6" id="modalContent">
        <div class="flex justify-center">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
        </div>
      </div>

      <div class="bg-gray-100 px-6 py-4 flex justify-end gap-2">
        <button onclick="closeUserModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Close</button>
      </div>
    </div>
  </div>

  <!-- Edit User Modal -->
  <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full mx-4">
      <div class="bg-yellow-600 text-white px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">Edit User</h2>
        <button onclick="closeEditModal()" class="text-white hover:text-gray-200 text-2xl">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div class="p-6" id="editModalContent">
        <div class="flex justify-center">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-yellow-600"></div>
        </div>
      </div>

      <div class="bg-gray-100 px-6 py-4 flex justify-end gap-2">
        <button onclick="closeEditModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</button>
        <button onclick="saveUserEdit()" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded">Save Changes</button>
      </div>
    </div>
  </div>

  <!-- Add User Modal -->
  <div id="addUserModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full mx-4">
      <div class="bg-green-600 text-white px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">Add New User</h2>
        <button onclick="closeAddUserModal()" class="text-white hover:text-gray-200 text-2xl">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div class="p-6">
        <form id="addUserForm" class="space-y-4">
          <input type="hidden" name="createUser" value="1">
          
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Username</label>
            <input type="text" name="username" placeholder="Enter username" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600" required>
          </div>
          
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Email</label>
            <input type="email" name="email" placeholder="Enter email" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600" required>
          </div>
          
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Password</label>
            <input type="password" name="password" placeholder="Enter password" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600" required>
          </div>
          
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Role</label>
            <select name="role" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
              <option value="admin">Admin</option>
              <option value="tutor">Tutor</option>
              <option value="student" selected>Student</option>
              <option value="parent">Parent</option>
            </select>
          </div>
          
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
              <option value="active" selected>Active</option>
              <option value="deactivated">Deactivated</option>
            </select>
          </div>
          
          <div id="addUserMessage" class="text-sm hidden"></div>
        </form>
      </div>

      <div class="bg-gray-100 px-6 py-4 flex justify-end gap-2">
        <button onclick="closeAddUserModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</button>
        <button onclick="saveNewUser()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Add User</button>
      </div>
    </div>
  </div>

  <script>
    let currentFilter = 'all';
    let currentPage = 1;
    const itemsPerPage = 10;
    let allUsers = [];
    let filteredUsers = [];

    // Initialize pagination on page load
    document.addEventListener('DOMContentLoaded', function() {
      allUsers = Array.from(document.querySelectorAll('.user-row'));
      filteredUsers = allUsers;
      setupPagination();
      displayPage(1);
    });

    function filterByRole(role) {
      currentFilter = role;
      currentPage = 1;
      
      // Update button styles
      document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
      });
      document.querySelector(`.filter-btn[data-role="${role}"]`).classList.add('bg-blue-600', 'text-white');
      document.querySelector(`.filter-btn[data-role="${role}"]`).classList.remove('bg-gray-200', 'text-gray-700');
      
      // Filter table rows
      if (role === 'all') {
        filteredUsers = allUsers;
      } else {
        filteredUsers = allUsers.filter(row => row.getAttribute('data-role') === role);
      }
      
      setupPagination();
      displayPage(1);
    }

    function setupPagination() {
      const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
      const pageNumbersContainer = document.getElementById('pageNumbers');
      pageNumbersContainer.innerHTML = '';

      for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        btn.onclick = () => displayPage(i);
        btn.className = i === currentPage 
          ? 'bg-blue-600 text-white px-3 py-1 rounded' 
          : 'bg-gray-200 text-gray-700 px-3 py-1 rounded hover:bg-gray-300';
        pageNumbersContainer.appendChild(btn);
      }
    }

    function displayPage(page) {
      currentPage = page;
      const start = (page - 1) * itemsPerPage;
      const end = start + itemsPerPage;
      const pageUsers = filteredUsers.slice(start, end);

      // Hide all rows first
      allUsers.forEach(row => row.classList.add('hidden'));
      // Show only current page rows
      pageUsers.forEach(row => row.classList.remove('hidden'));

      // Update pagination info
      document.getElementById('startIndex').textContent = filteredUsers.length === 0 ? 0 : start + 1;
      document.getElementById('endIndex').textContent = Math.min(end, filteredUsers.length);
      document.getElementById('totalCount').textContent = filteredUsers.length;

      setupPagination();
    }

    function nextPage() {
      const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
      if (currentPage < totalPages) {
        displayPage(currentPage + 1);
      }
    }

    function previousPage() {
      if (currentPage > 1) {
        displayPage(currentPage - 1);
      }
    }

    function openUserModal(userId) {
      const modal = document.getElementById('userModal');
      const modalContent = document.getElementById('modalContent');
      
      modal.classList.remove('hidden');
      
      fetch(`<?= BASE_URL ?>/user/manage?getUserDetails=1&id=${userId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const user = data.user;
            const statusBgColor = (user.status === 'deactivated') ? 'bg-red-100' : 'bg-green-100';
            const statusTextColor = (user.status === 'deactivated') ? 'text-red-800' : 'text-green-800';
            
            const roleBgColor = 
              user.role === 'admin' ? 'bg-red-100' :
              user.role === 'tutor' ? 'bg-purple-100' :
              user.role === 'student' ? 'bg-blue-100' :
              user.role === 'parent' ? 'bg-green-100' : 'bg-gray-100';
            
            const roleTextColor = 
              user.role === 'admin' ? 'text-red-800' :
              user.role === 'tutor' ? 'text-purple-800' :
              user.role === 'student' ? 'text-blue-800' :
              user.role === 'parent' ? 'text-green-800' : 'text-gray-800';
            
            modalContent.innerHTML = `
              <div class="space-y-4">
                <div class="border-b pb-4">
                  <p class="text-gray-600 text-sm">User ID</p>
                  <p class="text-gray-900 font-semibold text-lg">${user.user_id}</p>
                </div>
                
                <div class="border-b pb-4">
                  <p class="text-gray-600 text-sm">Username</p>
                  <p class="text-gray-900 font-semibold">${htmlEscape(user.username)}</p>
                </div>
                
                <div class="border-b pb-4">
                  <p class="text-gray-600 text-sm">Email</p>
                  <p class="text-gray-900 font-semibold">${htmlEscape(user.email)}</p>
                </div>
                
                <div class="border-b pb-4">
                  <p class="text-gray-600 text-sm">Role</p>
                  <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${roleBgColor} ${roleTextColor}">
                    ${user.role.charAt(0).toUpperCase() + user.role.slice(1)}
                  </span>
                </div>
                
                <div class="border-b pb-4">
                  <p class="text-gray-600 text-sm">Status</p>
                  <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${statusBgColor} ${statusTextColor}">
                    ${user.status ? user.status.charAt(0).toUpperCase() + user.status.slice(1) : 'Active'}
                  </span>
                </div>
                
                <div>
                  <p class="text-gray-600 text-sm">Joined Date</p>
                  <p class="text-gray-900 font-semibold">${user.created_at ? new Date(user.created_at).toLocaleDateString() : 'N/A'}</p>
                </div>
              </div>
            `;
          } else {
            modalContent.innerHTML = '<p class="text-red-500 text-center">Failed to load user details</p>';
          }
        })
        .catch(error => {
          console.error('Error:', error);
          modalContent.innerHTML = '<p class="text-red-500 text-center">Error loading user details</p>';
        });
    }

    function closeUserModal() {
      document.getElementById('userModal').classList.add('hidden');
    }

    function openEditModal(userId) {
      const modal = document.getElementById('editModal');
      const editContent = document.getElementById('editModalContent');
      
      modal.classList.remove('hidden');
      
      fetch(`<?= BASE_URL ?>/user/manage?getUserDetails=1&id=${userId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const user = data.user;
            editContent.innerHTML = `
              <form id="editUserForm" class="space-y-4">
                <input type="hidden" name="user_id" value="${user.user_id}">
                <input type="hidden" name="updateUser" value="1">
                
                <div>
                  <label class="block text-gray-700 font-semibold mb-1 text-sm">Username</label>
                  <input type="text" name="username" value="${htmlEscape(user.username)}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600" required>
                </div>
                
                <div>
                  <label class="block text-gray-700 font-semibold mb-1 text-sm">Email</label>
                  <input type="email" name="email" value="${htmlEscape(user.email)}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600" required>
                </div>
                
                <div>
                  <label class="block text-gray-700 font-semibold mb-1 text-sm">Role</label>
                  <select name="role" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600">
                    <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Admin</option>
                    <option value="tutor" ${user.role === 'tutor' ? 'selected' : ''}>Tutor</option>
                    <option value="student" ${user.role === 'student' ? 'selected' : ''}>Student</option>
                    <option value="parent" ${user.role === 'parent' ? 'selected' : ''}>Parent</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-gray-700 font-semibold mb-1 text-sm">Status</label>
                  <select name="status" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600">
                    <option value="active" ${(user.status || 'active') === 'active' ? 'selected' : ''}>Active</option>
                    <option value="deactivated" ${user.status === 'deactivated' ? 'selected' : ''}>Deactivated</option>
                  </select>
                </div>
                
                <div id="editMessage" class="text-sm hidden"></div>
              </form>
            `;
          } else {
            editContent.innerHTML = '<p class="text-red-500 text-center">Failed to load user details</p>';
          }
        })
        .catch(error => {
          console.error('Error:', error);
          editContent.innerHTML = '<p class="text-red-500 text-center">Error loading user details</p>';
        });
    }

    function closeEditModal() {
      document.getElementById('editModal').classList.add('hidden');
    }

    function openAddUserModal() {
      document.getElementById('addUserModal').classList.remove('hidden');
      document.getElementById('addUserForm').reset();
      document.getElementById('addUserMessage').classList.add('hidden');
    }

    function closeAddUserModal() {
      document.getElementById('addUserModal').classList.add('hidden');
    }

    function saveNewUser() {
      const form = document.getElementById('addUserForm');
      const formData = new FormData(form);
      
      fetch(`<?= BASE_URL ?>/user/manage`, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        const messageDiv = document.getElementById('addUserMessage');
        if (data.success) {
          messageDiv.classList.remove('hidden', 'text-red-500');
          messageDiv.classList.add('text-green-500');
          messageDiv.textContent = data.message;
          setTimeout(() => {
            location.reload();
          }, 1500);
        } else {
          messageDiv.classList.remove('hidden', 'text-green-500');
          messageDiv.classList.add('text-red-500');
          messageDiv.textContent = data.message;
        }
      })
      .catch(error => {
        const messageDiv = document.getElementById('addUserMessage');
        messageDiv.classList.remove('hidden', 'text-green-500');
        messageDiv.classList.add('text-red-500');
        messageDiv.textContent = 'Error creating user';
        console.error('Error:', error);
      });
    }

    // Save edit form (inside modal footer)
    function saveUserEdit() {
      const form = document.getElementById('editUserForm');
      if (!form) return;
      
      const formData = new FormData(form);
      
      fetch(`<?= BASE_URL ?>/user/manage`, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        const messageDiv = document.getElementById('editMessage');
        if (data.success) {
          messageDiv.classList.remove('hidden', 'text-red-500');
          messageDiv.classList.add('text-green-500');
          messageDiv.textContent = data.message;
          setTimeout(() => {
            location.reload();
          }, 1500);
        } else {
          messageDiv.classList.remove('hidden', 'text-green-500');
          messageDiv.classList.add('text-red-500');
          messageDiv.textContent = data.message;
        }
      })
      .catch(error => {
        const messageDiv = document.getElementById('editMessage');
        messageDiv.classList.remove('hidden', 'text-green-500');
        messageDiv.classList.add('text-red-500');
        messageDiv.textContent = 'Error saving user';
        console.error('Error:', error);
      });
    }

    function htmlEscape(str) {
      const div = document.createElement('div');
      div.textContent = str;
      return div.innerHTML;
    }

    // Close modals when clicking outside
    document.getElementById('userModal')?.addEventListener('click', function(e) {
      if (e.target === this) closeUserModal();
    });

    document.getElementById('editModal')?.addEventListener('click', function(e) {
      if (e.target === this) closeEditModal();
    });

    document.getElementById('addUserModal')?.addEventListener('click', function(e) {
      if (e.target === this) closeAddUserModal();
    });
  </script>
</body>
</html>
