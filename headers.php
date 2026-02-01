<style>
    .headerText {
        text-decoration: none;
        color: #c0863aff;
        font-family: 'Abril Fatface', serif;
        /* font-size: 30px; */
        /* font-weight: 500; */
        font-size: 30px;
        /* font-weight: bold; */
        text-align: center;
        margin: 18px;
}
    .headerText:hover {
        color: #f8ae00ff;
}
@media (max-width: 768px) {
    header {
        padding: 6px 0;
    }

    .navbar {
        padding: 6px 12px;
    }

    .navbar img {
        width: 90px;
        height: auto;
    }

    .navbar-brand, .col-4 {
        padding-left: 0 !important;
    }

    .navbar-toggler {
        border: none;
        padding: 4px 6px;
    }

    .navbar-nav {
        text-align: center;
        padding-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background-color: #ffffffff;
    }

    .navbar-nav .nav-link {
        padding: 10px 0;
        font-size: 30px;
        line-height: 1.3;
    }

    #userAvatar {
        margin: 10px auto 0;
        display: block;
    }

    .navbar-nav .nav-item {
        margin: 0;
    }
}

@media (max-width: 768px) {

/* Force menu to open below header instead of sideways */
    .navbar-collapse {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 1000;
    }

    .navbar-nav {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 12px 0;
        gap: 8px;
        text-align: center;
    }

    .navbar-nav .nav-link {
        padding: 8px 0;
    }

    #userAvatar {
        margin: 8px auto 0;
        display: block;
    }
}
@media (max-width: 768px) {

    .navbar-collapse {
        padding: 0 !important;
    }

    .navbar-nav {
        padding: 6px 0 !important;
        margin: 0 !important;
        gap: 0 !important;
    }

    .navbar-nav .nav-item {
        margin: 0 !important;
        padding: 0 !important;
    }

    .navbar-nav .nav-link {
        padding: 6px 0 !important;
        margin: 0 !important;
        line-height: 1.2;
    }
}
</style>
<header>
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <div class="col-4" style="padding-left: 140px;">
                    <a href="index.php" id="siteLogo">
                        <img src="./images/logo.png" alt="Happy Home Cake" width="150" height="150">
                    </a>
                    </div>
                    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto align-items-center">
                            <li class="nav-item">
                                <a class="nav-link headerText" aria-current="page" href="index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link headerText" href="about.php">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link headerText" href="product.php">Products</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link headerText" href="contact.php">Contact</a>
                            </li>
                            <li class="nav-item" id="authArea">
                                <a class="nav-link headerText" href="#" id="loginLink"
                                data-bs-toggle="modal" data-bs-target="#loginModal">
                                Login
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
<div class="modal fade" id="loginModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content needs-validation" id="loginForm" novalidate>
      <div class="modal-header">
        <h5 class="modal-title">Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" id="username" required>
        </div>

        <div class="mb-3">
          <label class="form-label">
            CAPTCHA: <strong id="captchaText"></strong>
          </label>
          <input type="text" class="form-control" id="captchaInput" required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
    </form>
  </div>
</div>

</header>

<script>
document.addEventListener("DOMContentLoaded", () => {

  // ---------- INITIAL STATE ----------
  if (localStorage.getItem("loggedIn") === null) {
    localStorage.setItem("loggedIn", "false");
  }

  // ---------- CAPTCHA ----------
  function generateCaptcha() {
    const captcha = Math.random().toString(36).substring(2, 8);
    const el = document.getElementById("captchaText");
    if (el) {
      el.textContent = captcha;
      el.dataset.value = captcha;
    }
  }

  // ---------- UI UPDATE ----------
  function updateUI() {
    const authArea = document.getElementById("authArea");
    const isLoggedIn = localStorage.getItem("loggedIn") === "true";
    const username = localStorage.getItem("username");

    if (!authArea) return;

    if (isLoggedIn) {
      authArea.innerHTML = `
        <div class="dropdown">
          <img src="./images/profile.png"
               class="dropdown-toggle"
               data-bs-toggle="dropdown"
               style="width:40px;height:40px;border-radius:50%;cursor:pointer;">
          <ul class="dropdown-menu dropdown-menu-end">
            <li class="dropdown-item text-muted">👤 ${username}</li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <button class="dropdown-item text-danger" id="logoutBtn">
                Logout
              </button>
            </li>
          </ul>
        </div>
      `;

      document.getElementById("logoutBtn").addEventListener("click", logout);

    } else {
      authArea.innerHTML = `
        <a class="nav-link headerText" href="#" id="log"
           data-bs-toggle="modal" data-bs-target="#loginModal">
          Login
        </a>
      `;

      document.getElementById("loginLink").addEventListener("click", generateCaptcha);
    }
  }

  // ---------- LOGIN ----------
  const loginForm = document.getElementById("loginForm");

  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const username = document.getElementById("username").value.trim();
      const captchaInput = document.getElementById("captchaInput").value.trim();
      const captchaValue = document.getElementById("captchaText").dataset.value;

      if (!username || captchaInput !== captchaValue) {
        alert("Invalid username or CAPTCHA");
        return;
      }

      localStorage.setItem("loggedIn", "true");
      localStorage.setItem("username", username);

      bootstrap.Modal.getInstance(
        document.getElementById("loginModal")
      ).hide();

      loginForm.reset();
      updateUI();
    });
  }


  const loginModal = document.getElementById("loginModal");

    if (loginModal) {
    loginModal.addEventListener("shown.bs.modal", () => {
        generateCaptcha();
    });
    }

  // ---------- LOGOUT ----------
  function logout() {
    const confirmLogout = confirm(
      "This will end your session. Continue?"
    );

    if (!confirmLogout) return;

    localStorage.setItem("loggedIn", "false");
    localStorage.removeItem("username");

    updateUI();
  }

  // ---------- INIT ----------
  updateUI();
});
</script>
