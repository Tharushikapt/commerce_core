<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users | Smart Commerce Core</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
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

    <!-- Create Admin Form -->
    <div class="bg-white p-6 shadow rounded-lg mb-10">
      <h2 class="text-2xl font-semibold mb-4 text-blue-700">Create New Admin</h2>
      <?php if (!empty($data['error'])): ?>
        <p class="text-red-500 mb-4"><?= htmlspecialchars($data['error']) ?></p>
      <?php endif; ?>
      <form method="POST" action="<?= BASE_URL ?>/user/manage" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" name="username" placeholder="Username" class="border rounded p-2" required>
        <input type="email" name="email" placeholder="Email" class="border rounded p-2" required>
        <input type="password" name="password" placeholder="Password" class="border rounded p-2" required>
        <button type="submit" name="create_admin" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Admin</button>
      </form>
    </div>

    <h1 class="text-3xl font-bold mb-8 text-center">All User Roles</h1>

    <div class="flex flex-col gap-8">
      <?php
      $roles = [
        'Admins' => $data['admins'],
        'Tutors' => $data['tutors'],
        'Students' => $data['students'],
        'Parents' => $data['parents']
      ];
      foreach ($roles as $title => $users):
      ?>
        <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
          <h2 class="text-xl font-semibold text-blue-700 mb-4"><?= $title ?></h2>
          <table class="min-w-full text-sm text-left text-gray-600">
            <thead class="bg-blue-100 text-blue-800 uppercase text-xs">
              <tr>
                <th class="px-4 py-2">User ID</th>
                <th class="px-4 py-2">Username</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">Created</th>
                <th class="px-4 py-2 text-right">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($users)): ?>
                <?php foreach ($users as $row): ?>
                  <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">
                        <?php if (isset($row->tutor_id)): ?>
                            <?= $row->tutor_id ?>
                        <?php else: ?>
                            <?= $row->user_id ?>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2"><?= htmlspecialchars($row->username) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($row->email) ?></td>
                    <td class="px-4 py-2"><?= isset($row->created_at) ? $row->created_at : 'N/A' ?></td>
                    <td class="px-4 py-2 text-right">
                      <?php 
                        $id = isset($row->user_id) ? $row->user_id : $row->tutor_id;
                        if ($id != $_SESSION['user_id']): 
                      ?>
                        <a href="<?= BASE_URL ?>/user/manage?delete=<?= $id ?>" onclick="return confirm('Delete this user?');"
                           class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">Delete</a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="5" class="px-4 py-2 text-center text-gray-500">No <?= strtolower($title) ?> found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-8 text-center">
      <a href="<?= BASE_URL ?>/dashboard/admin" class="text-blue-600 hover:underline">← Back to Dashboard</a>
    </div>
  </main>
</body>
</html>
