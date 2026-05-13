<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Courses | Smart Commerce Core</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>body{font-family:'Public Sans',sans-serif;}</style>
</head>
<body class="bg-gray-100 min-h-screen">
  <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <div class="flex items-center gap-2">
      <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 48 48"><path d="M42.4379 44C42.4379 44 36.0744 33.9038 41.1692 24C46.8624 12.9336 42.2078 4 42.2078 4L7.01134 4C7.01134 4 11.6577 12.932 5.96912 23.9969C0.876273 33.9029 7.27094 44 7.27094 44L42.4379 44Z"/></svg>
      <span class="text-xl font-bold text-green-700">Manage Courses</span>
    </div>
    <div>
      <span class="mr-4 text-gray-700 font-semibold"><?= htmlspecialchars($_SESSION['username']) ?> (<?= htmlspecialchars($_SESSION['email']) ?>)</span>
      <a href="<?= BASE_URL ?>/auth/logout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
    </div>
  </header>

  <main class="max-w-7xl mx-auto py-10 px-4">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-center flex-1">All Courses</h1>
      <button onclick="openAddModal()" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Course
      </button>
    </div>

    <!-- Filter -->
    <div class="bg-white p-4 shadow rounded-lg mb-6">
      <label class="text-gray-700 font-semibold mb-3 block">Filter by Status:</label>
      <div class="flex flex-wrap gap-2">
        <button onclick="filterByStatus('all')" class="filter-btn px-4 py-2 rounded font-medium transition bg-green-600 text-white" data-status="all">All</button>
        <button onclick="filterByStatus('active')" class="filter-btn px-4 py-2 rounded font-medium transition bg-gray-200 text-gray-700 hover:bg-gray-300" data-status="active">Active</button>
        <button onclick="filterByStatus('inactive')" class="filter-btn px-4 py-2 rounded font-medium transition bg-gray-200 text-gray-700 hover:bg-gray-300" data-status="inactive">Inactive</button>
      </div>
    </div>

    <!-- Courses Table -->
    <div class="bg-white shadow rounded-lg overflow-x-auto">
      <table class="min-w-full text-sm text-left text-gray-600">
        <thead class="bg-green-100 text-green-800 uppercase text-xs">
          <tr>
            <th class="px-4 py-3">ID</th>
            <th class="px-4 py-3">Course Name</th>
            <th class="px-4 py-3">Fee (Rs.)</th>
            <th class="px-4 py-3">Duration</th>
            <th class="px-4 py-3">Tutor</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Created</th>
            <th class="px-4 py-3 text-center">Actions</th>
          </tr>
        </thead>
        <tbody id="coursesTableBody">
          <?php if (!empty($data['all_courses'])): ?>
            <?php foreach ($data['all_courses'] as $course): ?>
              <tr class="border-b hover:bg-gray-50 course-row" data-status="<?= strtolower($course->status ?? 'active') ?>">
                <td class="px-4 py-3"><?= $course->course_id ?></td>
                <td class="px-4 py-3 font-medium"><?= htmlspecialchars($course->course_name) ?></td>
                <td class="px-4 py-3"><?= number_format($course->fee, 2) ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($course->duration ?? 'N/A') ?></td>
                <td class="px-4 py-3">
                  <?php if ($course->tutor_name): ?>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800"><?= htmlspecialchars($course->tutor_name) ?></span>
                  <?php else: ?>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Unassigned</span>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold <?= ($course->status ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                    <?= ucfirst($course->status ?? 'Active') ?>
                  </span>
                </td>
                <td class="px-4 py-3"><?= isset($course->created_at) ? date('M d, Y', strtotime($course->created_at)) : 'N/A' ?></td>
                <td class="px-4 py-3 text-center">
                  <div class="flex justify-center gap-2">
                    <button onclick="openViewModal(<?= $course->course_id ?>)" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded transition" title="View"><i class="fas fa-eye"></i></button>
                    <button onclick="openEditModal(<?= $course->course_id ?>)" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded transition" title="Edit"><i class="fas fa-edit"></i></button>
                    <button onclick="openAssignModal(<?= $course->course_id ?>)" class="bg-purple-500 hover:bg-purple-600 text-white px-2 py-1 rounded transition" title="Assign Tutor"><i class="fas fa-chalkboard-teacher"></i></button>
                    <a href="<?= BASE_URL ?>/course/manage?delete=<?= $course->course_id ?>" onclick="return confirm('Are you sure you want to delete this course?');" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded transition" title="Delete"><i class="fas fa-trash"></i></a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="8" class="px-4 py-3 text-center text-gray-500">No courses found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
      <div class="text-gray-600 text-sm">Showing <span id="startIdx">1</span> to <span id="endIdx">10</span> of <span id="totalCnt"><?= count($data['all_courses']) ?></span> courses</div>
      <div class="flex gap-2">
        <button onclick="prevPage()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">← Previous</button>
        <div id="pageNums" class="flex gap-1"></div>
        <button onclick="nextPage()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Next →</button>
      </div>
    </div>

    <div class="mt-8 text-center">
      <a href="<?= BASE_URL ?>/dashboard/admin" class="text-green-600 hover:underline">← Back to Dashboard</a>
    </div>
  </main>

  <!-- View Course Modal -->
  <div id="viewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full mx-4">
      <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">Course Details</h2>
        <button onclick="closeModal('viewModal')" class="text-white hover:text-gray-200 text-2xl"><i class="fas fa-times"></i></button>
      </div>
      <div class="p-6" id="viewContent"><div class="flex justify-center"><div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div></div></div>
      <div class="bg-gray-100 px-6 py-4 flex justify-end"><button onclick="closeModal('viewModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Close</button></div>
    </div>
  </div>

  <!-- Edit Course Modal -->
  <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full mx-4">
      <div class="bg-yellow-600 text-white px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">Edit Course</h2>
        <button onclick="closeModal('editModal')" class="text-white hover:text-gray-200 text-2xl"><i class="fas fa-times"></i></button>
      </div>
      <div class="p-6" id="editContent"><div class="flex justify-center"><div class="animate-spin rounded-full h-12 w-12 border-b-2 border-yellow-600"></div></div></div>
      <div class="bg-gray-100 px-6 py-4 flex justify-end gap-2">
        <button onclick="closeModal('editModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</button>
        <button onclick="saveCourseEdit()" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded">Save Changes</button>
      </div>
    </div>
  </div>

  <!-- Add Course Modal -->
  <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full mx-4">
      <div class="bg-green-600 text-white px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">Add New Course</h2>
        <button onclick="closeModal('addModal')" class="text-white hover:text-gray-200 text-2xl"><i class="fas fa-times"></i></button>
      </div>
      <div class="p-6">
        <form id="addCourseForm" class="space-y-4">
          <input type="hidden" name="createCourse" value="1">
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Course Name</label>
            <input type="text" name="course_name" placeholder="Enter course name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600" required>
          </div>
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Description</label>
            <textarea name="description" rows="3" placeholder="Enter description" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600"></textarea>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-gray-700 font-semibold mb-1 text-sm">Fee (Rs.)</label>
              <input type="number" name="fee" step="0.01" min="0" placeholder="0.00" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600" required>
            </div>
            <div>
              <label class="block text-gray-700 font-semibold mb-1 text-sm">Duration</label>
              <input type="text" name="duration" placeholder="e.g. 3 months" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-gray-700 font-semibold mb-1 text-sm">Assign Tutor</label>
              <select name="tutor_id" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
                <option value="">-- No Tutor --</option>
                <?php foreach ($data['all_tutors'] as $tutor): ?>
                  <option value="<?= $tutor->user_id ?>"><?= htmlspecialchars($tutor->username) ?> (<?= htmlspecialchars($tutor->email) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="block text-gray-700 font-semibold mb-1 text-sm">Status</label>
              <select name="status" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>
          <div id="addMsg" class="text-sm hidden"></div>
        </form>
      </div>
      <div class="bg-gray-100 px-6 py-4 flex justify-end gap-2">
        <button onclick="closeModal('addModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</button>
        <button onclick="saveNewCourse()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Add Course</button>
      </div>
    </div>
  </div>

  <!-- Assign Tutor Modal -->
  <div id="assignModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full mx-4">
      <div class="bg-purple-600 text-white px-6 py-4 flex justify-between items-center">
        <h2 class="text-xl font-bold">Assign Tutor</h2>
        <button onclick="closeModal('assignModal')" class="text-white hover:text-gray-200 text-2xl"><i class="fas fa-times"></i></button>
      </div>
      <div class="p-6">
        <form id="assignForm" class="space-y-4">
          <input type="hidden" name="assignTutor" value="1">
          <input type="hidden" name="course_id" id="assignCourseId" value="">
          <p class="text-gray-600 mb-2">Course: <strong id="assignCourseName"></strong></p>
          <div>
            <label class="block text-gray-700 font-semibold mb-1 text-sm">Select Tutor</label>
            <select name="tutor_id" id="assignTutorSelect" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
              <option value="">-- Remove Tutor --</option>
              <?php foreach ($data['all_tutors'] as $tutor): ?>
                <option value="<?= $tutor->user_id ?>"><?= htmlspecialchars($tutor->username) ?> (<?= htmlspecialchars($tutor->email) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div id="assignMsg" class="text-sm hidden"></div>
        </form>
      </div>
      <div class="bg-gray-100 px-6 py-4 flex justify-end gap-2">
        <button onclick="closeModal('assignModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</button>
        <button onclick="saveTutorAssign()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Assign</button>
      </div>
    </div>
  </div>

  <script>
    const BASE = '<?= BASE_URL ?>';
    let currentPage = 1, perPage = 10, allRows = [], filtered = [];

    document.addEventListener('DOMContentLoaded', function() {
      allRows = Array.from(document.querySelectorAll('.course-row'));
      filtered = allRows;
      setupPag(); showPage(1);
    });

    function filterByStatus(s) {
      currentPage = 1;
      document.querySelectorAll('.filter-btn').forEach(b => { b.classList.remove('bg-green-600','text-white'); b.classList.add('bg-gray-200','text-gray-700'); });
      document.querySelector(`.filter-btn[data-status="${s}"]`).classList.add('bg-green-600','text-white');
      document.querySelector(`.filter-btn[data-status="${s}"]`).classList.remove('bg-gray-200','text-gray-700');
      filtered = s === 'all' ? allRows : allRows.filter(r => r.dataset.status === s);
      setupPag(); showPage(1);
    }

    function setupPag() {
      const tp = Math.ceil(filtered.length / perPage), c = document.getElementById('pageNums');
      c.innerHTML = '';
      for (let i = 1; i <= tp; i++) {
        const b = document.createElement('button');
        b.textContent = i; b.onclick = () => showPage(i);
        b.className = i === currentPage ? 'bg-green-600 text-white px-3 py-1 rounded' : 'bg-gray-200 text-gray-700 px-3 py-1 rounded hover:bg-gray-300';
        c.appendChild(b);
      }
    }

    function showPage(p) {
      currentPage = p;
      const s = (p-1)*perPage, e = s+perPage;
      allRows.forEach(r => r.classList.add('hidden'));
      filtered.slice(s,e).forEach(r => r.classList.remove('hidden'));
      document.getElementById('startIdx').textContent = filtered.length ? s+1 : 0;
      document.getElementById('endIdx').textContent = Math.min(e, filtered.length);
      document.getElementById('totalCnt').textContent = filtered.length;
      setupPag();
    }

    function nextPage() { if (currentPage < Math.ceil(filtered.length/perPage)) showPage(currentPage+1); }
    function prevPage() { if (currentPage > 1) showPage(currentPage-1); }

    function esc(s) { const d=document.createElement('div'); d.textContent=s; return d.innerHTML; }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    // Tutors JSON for edit modal
    const tutors = <?= json_encode($data['all_tutors']) ?>;

    function tutorOptions(selectedId) {
      let opts = '<option value="">-- No Tutor --</option>';
      tutors.forEach(t => { opts += `<option value="${t.user_id}" ${t.user_id == selectedId ? 'selected' : ''}>${esc(t.username)} (${esc(t.email)})</option>`; });
      return opts;
    }

    function openViewModal(id) {
      document.getElementById('viewModal').classList.remove('hidden');
      fetch(`${BASE}/course/manage?getCourseDetails=1&id=${id}`).then(r=>r.json()).then(d => {
        if (d.success) {
          const c = d.course;
          document.getElementById('viewContent').innerHTML = `
            <div class="space-y-4">
              <div class="border-b pb-3"><p class="text-gray-500 text-sm">Course ID</p><p class="font-semibold text-lg">${c.course_id}</p></div>
              <div class="border-b pb-3"><p class="text-gray-500 text-sm">Course Name</p><p class="font-semibold">${esc(c.course_name)}</p></div>
              <div class="border-b pb-3"><p class="text-gray-500 text-sm">Description</p><p class="font-semibold">${c.description ? esc(c.description) : '<em class="text-gray-400">No description</em>'}</p></div>
              <div class="border-b pb-3 grid grid-cols-2 gap-4">
                <div><p class="text-gray-500 text-sm">Fee</p><p class="font-semibold">Rs. ${parseFloat(c.fee).toFixed(2)}</p></div>
                <div><p class="text-gray-500 text-sm">Duration</p><p class="font-semibold">${c.duration || 'N/A'}</p></div>
              </div>
              <div class="border-b pb-3"><p class="text-gray-500 text-sm">Assigned Tutor</p><p class="font-semibold">${c.tutor_name ? esc(c.tutor_name)+' ('+esc(c.tutor_email)+')' : '<span class=text-gray-400>Unassigned</span>'}</p></div>
              <div><p class="text-gray-500 text-sm">Status</p><span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${(c.status||'active')==='active'?'bg-green-100 text-green-800':'bg-red-100 text-red-800'}">${c.status?c.status.charAt(0).toUpperCase()+c.status.slice(1):'Active'}</span></div>
            </div>`;
        } else { document.getElementById('viewContent').innerHTML = '<p class="text-red-500 text-center">Failed to load</p>'; }
      }).catch(() => { document.getElementById('viewContent').innerHTML = '<p class="text-red-500 text-center">Error loading</p>'; });
    }

    function openEditModal(id) {
      document.getElementById('editModal').classList.remove('hidden');
      fetch(`${BASE}/course/manage?getCourseDetails=1&id=${id}`).then(r=>r.json()).then(d => {
        if (d.success) {
          const c = d.course;
          document.getElementById('editContent').innerHTML = `
            <form id="editCourseForm" class="space-y-4">
              <input type="hidden" name="course_id" value="${c.course_id}">
              <input type="hidden" name="updateCourse" value="1">
              <div><label class="block text-gray-700 font-semibold mb-1 text-sm">Course Name</label><input type="text" name="course_name" value="${esc(c.course_name)}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600" required></div>
              <div><label class="block text-gray-700 font-semibold mb-1 text-sm">Description</label><textarea name="description" rows="3" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600">${c.description?esc(c.description):''}</textarea></div>
              <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-gray-700 font-semibold mb-1 text-sm">Fee (Rs.)</label><input type="number" name="fee" step="0.01" min="0" value="${c.fee}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600" required></div>
                <div><label class="block text-gray-700 font-semibold mb-1 text-sm">Duration</label><input type="text" name="duration" value="${c.duration||''}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600"></div>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-gray-700 font-semibold mb-1 text-sm">Assign Tutor</label><select name="tutor_id" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600">${tutorOptions(c.tutor_id)}</select></div>
                <div><label class="block text-gray-700 font-semibold mb-1 text-sm">Status</label><select name="status" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-600"><option value="active" ${(c.status||'active')==='active'?'selected':''}>Active</option><option value="inactive" ${c.status==='inactive'?'selected':''}>Inactive</option></select></div>
              </div>
              <div id="editMsg" class="text-sm hidden"></div>
            </form>`;
        }
      });
    }

    function openAddModal() {
      document.getElementById('addModal').classList.remove('hidden');
      document.getElementById('addCourseForm').reset();
      document.getElementById('addMsg').classList.add('hidden');
    }

    function openAssignModal(id) {
      document.getElementById('assignModal').classList.remove('hidden');
      document.getElementById('assignMsg').classList.add('hidden');
      fetch(`${BASE}/course/manage?getCourseDetails=1&id=${id}`).then(r=>r.json()).then(d => {
        if (d.success) {
          document.getElementById('assignCourseId').value = d.course.course_id;
          document.getElementById('assignCourseName').textContent = d.course.course_name;
          document.getElementById('assignTutorSelect').value = d.course.tutor_id || '';
        }
      });
    }

    function postForm(formId, msgId, url) {
      const form = document.getElementById(formId);
      if (!form) return;
      fetch(url || `${BASE}/course/manage`, { method:'POST', body: new FormData(form) })
        .then(r=>r.json()).then(d => {
          const m = document.getElementById(msgId);
          m.classList.remove('hidden','text-red-500','text-green-500');
          m.classList.add(d.success?'text-green-500':'text-red-500');
          m.textContent = d.message;
          if (d.success) setTimeout(()=>location.reload(), 1200);
        }).catch(() => {
          const m = document.getElementById(msgId);
          m.classList.remove('hidden','text-green-500'); m.classList.add('text-red-500');
          m.textContent = 'An error occurred';
        });
    }

    function saveCourseEdit() { postForm('editCourseForm','editMsg'); }
    function saveNewCourse() { postForm('addCourseForm','addMsg'); }
    function saveTutorAssign() { postForm('assignForm','assignMsg'); }

    // Close modals on backdrop click
    ['viewModal','editModal','addModal','assignModal'].forEach(id => {
      document.getElementById(id)?.addEventListener('click', function(e) { if (e.target===this) closeModal(id); });
    });
  </script>
</body>
</html>
