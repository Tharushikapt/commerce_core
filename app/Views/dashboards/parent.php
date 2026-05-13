<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Parent Dashboard | Smart Commerce Core</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  <style>
    body { font-family: 'Public Sans', sans-serif; }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">
  <!-- Header -->
  <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <div class="flex items-center gap-2">
      <span class="material-icons text-blue-600 text-3xl">supervisor_account</span>
      <span class="text-xl font-bold text-blue-700">Smart Commerce Core - Parent</span>
    </div>
    <div>
      <span class="mr-4 text-gray-700 font-semibold">
        <?= htmlspecialchars($_SESSION['username'] ?? '') ?> (<?= htmlspecialchars($_SESSION['email'] ?? '') ?>)
      </span>
      <a href="<?= BASE_URL ?>/auth/logout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
    </div>
  </header>

  <!-- Main Content -->
  <main class="max-w-5xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4 text-center">Welcome, Parent</h1>
    <p class="text-center text-gray-600 mb-6">Monitoring details for: <strong><?= htmlspecialchars($_SESSION['child_email'] ?? 'Pending Verification') ?></strong></p>

    <?php if (empty($_SESSION['child_id'])): ?>
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-6">
        <strong>Attention:</strong> You have not verified your child's account yet. Please <a href="<?= BASE_URL ?>/user/verify_child" class="font-bold underline">verify your child</a> to access all features.
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 <?= empty($_SESSION['child_id']) ? 'opacity-50 pointer-events-none' : '' ?>">

      <!-- Monitor Grades -->
      <a href="<?= BASE_URL ?>/grade/view_child" class="bg-white rounded-lg shadow p-6 flex flex-col items-center hover:shadow-lg transition">
        <span class="material-icons text-green-600 text-4xl mb-2">grading</span>
        <span class="font-semibold text-lg mb-1">Child's Grades</span>
        <span class="text-gray-500 text-sm text-center">View subject-wise grades and performance trends.</span>
      </a>

      <!-- View Attendance -->
      <a href="<?= BASE_URL ?>/attendance/view_child" class="bg-white rounded-lg shadow p-6 flex flex-col items-center hover:shadow-lg transition">
        <span class="material-icons text-indigo-600 text-4xl mb-2">event_available</span>
        <span class="font-semibold text-lg mb-1">Attendance</span>
        <span class="text-gray-500 text-sm text-center">Track daily and monthly attendance records.</span>
      </a>

      <!-- Assignment Tracking -->
      <a href="<?= BASE_URL ?>/assignment/track" class="bg-white rounded-lg shadow p-6 flex flex-col items-center hover:shadow-lg transition">
        <span class="material-icons text-orange-500 text-4xl mb-2">assignment_turned_in</span>
        <span class="font-semibold text-lg mb-1">Assignments</span>
        <span class="text-gray-500 text-sm text-center">Monitor submitted and pending assignments.</span>
      </a>

      <!-- Quiz Attempts -->
      <a href="<?= BASE_URL ?>/quiz/track" class="bg-white rounded-lg shadow p-6 flex flex-col items-center hover:shadow-lg transition">
        <span class="material-icons text-purple-600 text-4xl mb-2">quiz</span>
        <span class="font-semibold text-lg mb-1">Quiz Attempts</span>
        <span class="text-gray-500 text-sm text-center">View quiz participation and results.</span>
      </a>

      <!-- Fee Payment & Reminders -->
      <a href="<?= BASE_URL ?>/payment/parent" class="bg-white rounded-lg shadow p-6 flex flex-col items-center hover:shadow-lg transition">
        <span class="material-icons text-teal-600 text-4xl mb-2">payments</span>
        <span class="font-semibold text-lg mb-1">Fee Payments</span>
        <span class="text-gray-500 text-sm text-center">Pay fees online and view reminders.</span>
      </a>

      <!-- Notifications -->
      <a href="<?= BASE_URL ?>/notification/parent" class="bg-white rounded-lg shadow p-6 flex flex-col items-center hover:shadow-lg transition">
        <span class="material-icons text-red-500 text-4xl mb-2">notifications_active</span>
        <span class="font-semibold text-lg mb-1">Notifications</span>
        <span class="text-gray-500 text-sm text-center">Get updates on performance and deadlines.</span>
      </a>
    </div>

    <div class="mt-12 text-center">
      <a href="<?= BASE_URL ?>/home/index" class="text-blue-600 hover:underline">← Back to Home</a>
    </div>
  </main>
</body>
</html>
