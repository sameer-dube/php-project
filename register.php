<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register | RentMyRide</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
  }

  body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background: #fff;
    color: #333;
  }

  /* ---------- NAVBAR (unchanged) ---------- */
  .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: #1a1a1a;
    color: #fff;
  }

  .logo {
    font-size: 1.8rem;
    font-weight: bold;
    color: #f9c842;
  }

  .nav-links {
    list-style: none;
    display: flex;
    gap: 25px;
  }

  .nav-links a {
    color: white;
    text-decoration: none;
    font-size: 1rem;
    transition: color 0.3s;
  }

  .nav-links a:hover {
    color: #f9c842;
  }

  /* ---------- MAIN SECTION ---------- */
  main {
    flex: 1;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    min-height: calc(100vh - 140px);
    background: linear-gradient(135deg, #f9c842 0%, #00f2fe 100%);
    padding: 2rem;
  }

  /* ---------- LEFT SIDE IMAGE ---------- */
  .image-section {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: url('carbg.jpg') center/cover no-repeat;
    position: relative;
    border-radius: 20px;
    height: 600px;
    margin: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  }

  .image-section::after {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4);
    border-radius: 20px;
  }

  .image-section h1 {
    position: relative;
    color: #fff;
    font-size: 2.5rem;
    font-weight: 600;
    text-align: center;
    z-index: 2;
    max-width: 70%;
    line-height: 1.3;
  }

  /* ---------- RIGHT SIDE FORM ---------- */
  .form-section {
    flex: 0.8;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .form-container {
    background: #ffffff;
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 0px 15px 40px rgba(0, 0, 0, 0.3);
    border-top: 5px solid #f9c842;
    border-right: 5px solid #00f2fe;
    width: 100%;
    max-width: 420px;
    text-align: center;
    animation: fadeIn 1s ease;
  }

  .form-container h2 {
    margin-bottom: 1.5rem;
    color: #111;
    font-weight: 600;
  }

  .input-group {
    position: relative;
    margin-bottom: 1.2rem;
  }

  .input-group input {
    width: 100%;
    padding: 12px 40px 12px 15px;
    border-radius: 10px;
    border: 1px solid #ccc;
    outline: none;
    background: #f9f9f9;
    font-size: 15px;
    transition: 0.3s;
  }

  .input-group input:focus {
    border-color: #00b4ff;
    box-shadow: 0 0 6px rgba(79,172,254,0.8);
    background: #fff;
  }

  .input-group i {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #777;
    cursor: pointer;
  }

  .error {
    color: #ff3b3b;
    font-size: 13px;
    text-align: left;
    display: none;
    margin-top: 4px;
  }

  button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 5px;
  }

  button:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #00f2fe, #4facfe);
  }

  .form-container p {
    margin-top: 1rem;
    font-size: 14px;
    color: #333;
  }

  .form-container p a {
    color: #4facfe;
    text-decoration: none;
    font-weight: bold;
  }

  .form-container p a:hover {
    text-decoration: underline;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* ---------- FOOTER ---------- */
  footer {
    background: #222;
    color: #fff;
    text-align: center;
    padding: 1rem 0;
    font-size: 14px;
  }

  /* ---------- RESPONSIVE ---------- */
  @media (max-width: 900px) {
    main {
      flex-direction: column;
    }

    .image-section {
      height: 250px;
    }

    .form-container {
      background: #fff;
      border: none;
      box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
    }
  }
</style>
</head>

<body>
  <!-- Header (unchanged) -->
  <header>
    <nav class="navbar">
      <div class="logo">RentMyRide</div>
      <ul class="nav-links">
        <li><a href="eghome.php">Home</a></li>
        <li><a href="booking.php">Book Now</a></li>
        <li><a href="login.php">Login</a></li>
      </ul>
    </nav>
  </header>

  <!-- Main -->
  <main>
    <div class="image-section">
      <h1>Join RentMyRide & Drive Your Dream Car Today</h1>
    </div>

    <div class="form-section">
      <div class="form-container">
        <h2>Create Account</h2>
        <form id="registerForm" method="post" action="insert.php">
          <div class="input-group">
            <input type="text" id="fullname" name="fullname" placeholder="Full Name" required />
            <i class="fa fa-user"></i>
            <div class="error" id="fullnameError">Full Name must be at least 3 characters.</div>
          </div>

          <div class="input-group">
            <input type="email" id="email" name="email" placeholder="Email Address" required />
            <i class="fa fa-envelope"></i>
            <div class="error" id="emailError">Please enter a valid email address.</div>
          </div>

          <div class="input-group">
            <input type="text" id="username" name="name" placeholder="Create Username" required />
            <i class="fa fa-id-badge"></i>
            <div class="error" id="usernameError">Username must be at least 4 characters, no spaces.</div>
          </div>

          <div class="input-group">
            <input type="password" id="password" name="password" placeholder="Create Password" required autocomplete="off"/>
            <i class="fa fa-eye" id="togglePassword"></i>
            <div class="error" id="passwordError">Password must be at least 6 characters and include a number.</div>
          </div>
          <div class="input-group">
            <label>User Type</label>
            <select name="role" required>
              <option value="customer">I want to Rent a Vehicle</option>
              <option value="owner">I want to List My Vehicle</option>
            </select>
          </div>
          <button type="submit">Register</button>
          <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
      </div>
    </div>
  </main>

  <!-- Footer (unchanged) -->
  <footer>
    © 2025 RentMyRide | All rights reserved.
  </footer>

  <script>
    const form = document.getElementById("registerForm");

    form.addEventListener("submit", function(e) {
      let valid = true;

      const fullname = document.getElementById("fullname").value.trim();
      if (fullname.length < 3) {
        document.getElementById("fullnameError").style.display = "block";
        valid = false;
      } else {
        document.getElementById("fullnameError").style.display = "none";
      }

      const email = document.getElementById("email").value.trim();
      const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
      if (!emailPattern.test(email)) {
        document.getElementById("emailError").style.display = "block";
        valid = false;
      } else {
        document.getElementById("emailError").style.display = "none";
      }

      const password = document.getElementById("password").value.trim();
      const passwordPattern = /^(?=.*\d).{6,}$/;
      if (!passwordPattern.test(password)) {
        document.getElementById("passwordError").style.display = "block";
        valid = false;
      } else {
        document.getElementById("passwordError").style.display = "none";
      }

      if (!valid) e.preventDefault();
    });

    const togglePassword = document.getElementById("togglePassword");
    const passwordField = document.getElementById("password");
    togglePassword.addEventListener("click", () => {
      const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
      passwordField.setAttribute("type", type);
      togglePassword.classList.toggle("fa-eye-slash");
    });
  </script>
</body>
</html>
