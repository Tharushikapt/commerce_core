<?php
$selected_role = isset($data['role']) ? $data['role'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Register - Smart Commerce Core</title>
  <link rel="icon" href="data:image/x-icon;base64," type="image/x-icon" />
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?display=swap&family=Noto+Sans:wght@400;500;700;900&family=Public+Sans:wght@400;500;600;700;900" onload="this.rel='stylesheet'" />
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <style type="text/tailwindcss">
    :root {
      --primary-color: #0c7ff2;
      --secondary-color: #f0f2f5;
      --text-primary: #111418;
      --text-secondary: #60758a;
      --text-accent: #0c7ff2;
    }

    body {
      font-family: "Public Sans", "Noto Sans", sans-serif;
    }

    .form-input {
      @apply w-full rounded-md py-3 px-4 bg-[var(--secondary-color)] text-[var(--text-primary)] shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-[var(--primary-color)] sm:text-sm;
    }

    .btn-primary {
      @apply w-full justify-center rounded-md bg-[var(--primary-color)] px-3 py-3 text-sm font-semibold text-white hover:bg-opacity-90 focus:outline focus:ring-2 focus:ring-[var(--primary-color)];
    }

    .btn-secondary {
      @apply rounded-md bg-[var(--secondary-color)] px-4 py-2 text-sm font-semibold text-[var(--text-primary)] hover:bg-opacity-90 focus:outline focus:ring-2 focus:ring-[var(--primary-color)];
    }

    .header-link {
      @apply text-[var(--text-primary)] text-sm font-medium hover:text-[var(--primary-color)];
    }

    .strength-weak { color: red; font-weight: bold; }
    .strength-strong { color: green; font-weight: bold; }
  </style>
</head>
<body class="bg-slate-50">
  <div class="min-h-screen flex flex-col">
    <header class="bg-white border-b px-6 py-4 flex justify-between items-center">
      <div class="flex items-center gap-3 text-[var(--text-primary)]">
        <div class="size-6 text-[var(--primary-color)]">
          <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path d="M24 4C12.95 4 4 12.95 4 24C4 35.05 12.95 44 24 44C35.05 44 44 35.05 44 24C44 12.95 35.05 4 24 4ZM24 8C32.83 8 40 15.17 40 24C40 32.83 32.83 40 24 40C15.17 40 8 32.83 8 24C8 15.17 15.17 8 24 8ZM24 12C17.37 12 12 17.37 12 24C12 30.63 17.37 36 24 36C30.63 36 36 30.63 36 24C36 17.37 30.63 12 24 12ZM24 16C28.41 16 32 19.59 32 24C32 28.41 28.41 32 24 32C19.59 32 16 28.41 16 24C16 19.59 19.59 16 24 16ZM24 20C21.79 20 20 21.79 20 24C20 26.21 21.79 28 24 28C26.21 28 28 26.21 28 24C28 21.79 26.21 20 24 20Z" fill="currentColor"></path></svg>
        </div>
        <h1 class="text-xl font-bold">Smart Commerce Core</h1>
      </div>
      <nav class="hidden sm:flex gap-6 items-center">
        <a href="<?php echo BASE_URL; ?>/home/index" class="header-link">Home</a>
        <a href="#" class="header-link">Courses</a>
        <a href="#" class="header-link">Contact</a>
        <a href="<?php echo BASE_URL; ?>/auth/login" class="btn-secondary">Login</a>
      </nav>
    </header>

    <main class="flex flex-1 justify-center items-center px-4 py-12">
      <div class="w-full max-w-md bg-white p-6 sm:p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold text-center mb-1 text-[var(--text-primary)]">Create Your Account</h2>
        <p class="text-sm text-center mb-6 text-[var(--text-secondary)]">Join Smart Commerce Core and start your learning journey.</p>

        <?php if (!empty($data['error_message'])) : ?>
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <?php echo $data['error_message']; ?>
            </div>
        <?php endif; ?>

        <form id="registerForm" method="POST" action="<?php echo BASE_URL; ?>/auth/register" class="space-y-4">
          <input type="text" name="username" id="username" placeholder="Full Name" class="form-input" value="<?php echo htmlspecialchars($data['username']); ?>" required />
          <span id="nameError" class="text-red-500 text-sm hidden">Name must contain letters only</span>

          <input type="email" name="email" id="email" placeholder="Email Address" class="form-input" value="<?php echo htmlspecialchars($data['email']); ?>" required />
          <span id="emailError" class="text-red-500 text-sm hidden">Invalid email address</span>

          <select name="role" class="form-input" required>
            <option value="" disabled <?php echo $selected_role ? '' : 'selected'; ?>>Select your role</option>
            <option value="tutor" <?php echo $selected_role == 'tutor' ? 'selected' : ''; ?>>Tutor</option>
            <option value="student" <?php echo $selected_role == 'student' ? 'selected' : ''; ?>>Student</option>
            <option value="parent" <?php echo $selected_role == 'parent' ? 'selected' : ''; ?>>Parent</option>
          </select>

          <input type="password" name="password" id="password" placeholder="Password" class="form-input" required />
          <span id="passwordStrength" class="text-sm"></span>

          <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" class="form-input" required />
          <span id="passwordError" class="text-red-500 text-sm hidden">Passwords do not match</span>

          <button type="submit" class="btn-primary">Register</button>
        </form>

        <p class="text-sm text-center mt-4 text-[var(--text-secondary)]">
          Already have an account?
          <a href="<?php echo BASE_URL; ?>/auth/login" class="text-[var(--text-accent)] hover:text-opacity-80 font-medium">Login</a>
        </p>
      </div>
    </main>

    <footer class="text-center text-sm text-[var(--text-secondary)] py-6 border-t bg-white">
      <p>© 2024 Smart Commerce Core. All rights reserved.</p>
    </footer>
  </div>

  <script>
    const username = document.getElementById('username');
    const nameError = document.getElementById('nameError');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const passwordError = document.getElementById('passwordError');
    const passwordStrength = document.getElementById('passwordStrength');
    const email = document.getElementById('email');
    const emailError = document.getElementById('emailError');

    // Name validation
    username.addEventListener('input', () => {
      const regex = /^[A-Za-z\s]+$/;
      nameError.classList.toggle('hidden', regex.test(username.value));
    });

    // Password strength
    password.addEventListener('input', () => {
      if (password.value.length < 8) {
        passwordStrength.textContent = "Weak password";
        passwordStrength.className = "strength-weak";
      } else {
        passwordStrength.textContent = "Strong password";
        passwordStrength.className = "strength-strong";
      }
    });

    // Email format
    email.addEventListener('input', () => {
      const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      emailError.classList.toggle('hidden', regex.test(email.value));
    });

    // Form validation before submit
    document.getElementById('registerForm').addEventListener('submit', (e) => {
      let valid = true;

      if (!/^[A-Za-z\s]+$/.test(username.value)) {
        nameError.classList.remove('hidden');
        valid = false;
      }

      if (password.value.length < 8) {
        valid = false;
      }

      if (password.value !== confirmPassword.value) {
        passwordError.classList.remove('hidden');
        valid = false;
      } else {
        passwordError.classList.add('hidden');
      }

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        emailError.classList.remove('hidden');
        valid = false;
      }

      if (!valid) e.preventDefault();
    });
  </script>
</body>
</html>
