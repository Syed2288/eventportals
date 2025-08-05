// Handle login form submission
const loginForm = document.getElementById('loginForm');
if (loginForm) {
  loginForm.addEventListener('submit', async e => {
    e.preventDefault();
    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;

    const res = await fetch('../backend/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password }),
    });
    const data = await res.json();
    const msgDiv = document.getElementById('loginMessage');
    if (data.success) {
      msgDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
      // Redirect or do other actions after login success here
    } else {
      msgDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
    }
  });
}

// Handle register form submission
const registerForm = document.getElementById('registerForm');
if (registerForm) {
  registerForm.addEventListener('submit', async e => {
    e.preventDefault();
    const email = document.getElementById('registerEmail').value;
    const password = document.getElementById('registerPassword').value;

    const res = await fetch('../backend/register.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password }),
    });
    const data = await res.json();
    const msgDiv = document.getElementById('registerMessage');
    if (data.success) {
      msgDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
      registerForm.reset();
    } else {
      msgDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
    }
  });
}
