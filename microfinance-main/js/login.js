// --- (other login.js code remains unchanged) ---
// Replaces demo login/register handlers with real API calls.

function handleLogin(e) {
  e.preventDefault();

  const email = document.getElementById("loginEmail").value;
  const password = document.getElementById("loginPassword").value;

  if (!email || !password) {
    Swal.fire({ icon: 'error', title: 'Missing fields', text: 'Please enter email and password', confirmButtonColor: '#2ca078' });
    return;
  }

  fetch('/microfinance-main/api/login.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password })
  })
  .then(r => r.json())
  .then(resp => {
    if (resp.success) {
      Swal.fire({ icon: 'success', title: 'Login successful', text: 'Redirecting to dashboard...', confirmButtonColor: '#2ca078', timer: 1000 });
      setTimeout(() => { window.location.href = 'modules/dashboard.php'; }, 1000);
    } else {
      Swal.fire({ icon: 'error', title: 'Login failed', text: resp.message || 'Invalid credentials', confirmButtonColor: '#2ca078' });
    }
  })
  .catch(err => {
    Swal.fire({ icon: 'error', title: 'Server error', text: err.message || '', confirmButtonColor: '#2ca078' });
  });
}

// Registration handler (replace the demo Swal flow)
function handleRegister(e) {
  e.preventDefault();

  const name = document.getElementById("registerName").value;
  const email = document.getElementById("registerEmail").value;
  const password = document.getElementById("registerPassword").value;

  if (!name || !email || !password) {
    Swal.fire({ icon: 'error', title: 'Missing fields', text: 'Please fill all registration fields', confirmButtonColor: '#2ca078' });
    return;
  }

  fetch('/microfinance-main/api/register.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, email, password })
  })
  .then(r => r.json())
  .then(resp => {
    if (resp.success) {
      Swal.fire({ icon: 'success', title: 'Account created', text: 'You can now login', confirmButtonColor: '#2ca078' })
      .then(() => { window.location.href = 'login.php'; });
    } else {
      Swal.fire({ icon: 'error', title: 'Registration failed', text: resp.message || 'Failed to register', confirmButtonColor: '#2ca078' });
    }
  })
  .catch(err => {
    Swal.fire({ icon: 'error', title: 'Server error', text: err.message || '', confirmButtonColor: '#2ca078' });
  });
}

// Wire up form submitters (ensure existing DOMContentLoaded or form event wiring points here)
document.addEventListener('DOMContentLoaded', () => {
  const loginForm = document.getElementById('loginForm');
  if (loginForm) loginForm.addEventListener('submit', handleLogin);

  const registerForm = document.getElementById('registerForm');
  if (registerForm) registerForm.addEventListener('submit', handleRegister);
});