<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User | Smart Commerce Core</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <style>body { font-family: 'Public Sans', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen">
  <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <div class="flex items-center gap-2">
      <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 48 48"><path d="M42.4379 44C42.4379 44 36.0744 33.9038 41.1692 24C46.8624 12.9336 42.2078 4 42.2078 4L7.01134 4C7.01134 4 11.6577 12.932 5.96912 23.9969C0.876273 33.9029 7.27094 44 7.27094 44L42.4379 44Z" /></svg>
      <span class="text-xl font-bold text-blue-700">Edit User</span>
    </div>
    <div>
      <span class="mr-4 text-gray-700 font-semibold"><?= htmlspecialchars($_SESSION['username']) ?> (<?= htmlspecialchars($_SESSION['email']) ?>)</span>
      <a href="<?= BASE_URL ?>/auth/logout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
    </div>
  </header>

  <main class="max-w-2xl mx-auto py-10 px-4">
    <div class="bg-white p-8 shadow rounded-lg">
      <h1 class="text-3xl font-bold mb-2 text-blue-700">Edit User</h1>
      <p class="text-gray-600 mb-6">User ID: <?= $data['user']->user_id ?></p>

      <?php if (!empty($data['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
          <?= htmlspecialchars($data['error']) ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($data['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
          <?= htmlspecialchars($data['success']) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?= BASE_URL ?>/user/edit/<?= $data['user']->user_id ?>" class="space-y-6">
        <input type="hidden" name="user_id" value="<?= $data['user']->user_id ?>">

        <!-- Username -->
        <div>
          <label for="username" class="block text-gray-700 font-semibold mb-2">Username</label>
          <input 
            type="text" 
            id="username"
            name="username" 
            value="<?= htmlspecialchars($data['user']->username) ?>" 
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
            required
          >
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
          <input 
            type="email" 
            id="email"
            name="email" 
            value="<?= htmlspecialchars($data['user']->email) ?>" 
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
            required
          >
        </div>

        <!-- Role -->
        <div>
          <label for="role" class="block text-gray-700 font-semibold mb-2">Role</label>
          <select 
            id="role"
            name="role" 
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
            required
          >
            <option value="admin" <?= $data['user']->role === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="tutor" <?= $data['user']->role === 'tutor' ? 'selected' : '' ?>>Tutor</option>
            <option value="student" <?= $data['user']->role === 'student' ? 'selected' : '' ?>>Student</option>
            <option value="parent" <?= $data['user']->role === 'parent' ? 'selected' : '' ?>>Parent</option>
          </select>
        </div>

        <!-- Status -->
        <div>
          <label for="status" class="block text-gray-700 font-semibold mb-2">Status</label>
          <select 
            id="status"
            name="status" 
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
            required
          >
            <option value="active" <?= (isset($data['user']->status) ? $data['user']->status : 'active') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="deactivated" <?= isset($data['user']->status) && $data['user']->status === 'deactivated' ? 'selected' : '' ?>>Deactivated</option>
          </select>
        </div>

        <!-- Account Info -->
        <div class="bg-gray-50 p-4 rounded">
          <h3 class="font-semibold text-gray-700 mb-3">Account Information</h3>
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
              <p class="text-gray-600">Created Date:</p>
              <p class="font-semibold text-gray-800"><?= isset($data['user']->created_at) ? date('M d, Y', strtotime($data['user']->created_at)) : 'N/A' ?></p>
            </div>
            <div>
              <p class="text-gray-600">Last Updated:</p>
              <p class="font-semibold text-gray-800"><?= isset($data['user']->updated_at) ? date('M d, Y', strtotime($data['user']->updated_at)) : 'N/A' ?></p>
            </div>
          </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 pt-4">
          <button 
            type="submit" 
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded transition"
          >
            Save Changes
          </button>
          <a 
            href="<?= BASE_URL ?>/user/manage" 
            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-2 rounded transition"
          >
            Cancel
          </a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
