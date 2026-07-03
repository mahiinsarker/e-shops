<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Real Estate Navbar</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

    body { background: #f5f7fa; }

    /* ===== NAVBAR ===== */
    header {
      background: #0f172a;
      padding: 15px 40px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      max-width: 1200px;
      margin: auto;
    }

    .logo {
      font-size: 26px;
      font-weight: bold;
      color: #38bdf8;
      text-decoration: none;
    }

    .logo span { color: #fff; }

    nav ul {
      display: flex;
      list-style: none;
      gap: 25px;
    }

    nav ul li a {
      color: #e5e7eb;
      text-decoration: none;
      font-size: 16px;
      position: relative;
      padding: 5px 0;
    }

    nav ul li a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -3px;
      width: 0;
      height: 2px;
      background: #38bdf8;
      transition: 0.3s;
    }

    nav ul li a:hover::after { width: 100%; }

    .nav-btn {
      background: #38bdf8;
      padding: 10px 18px;
      border-radius: 30px;
      color: #0f172a;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .nav-btn:hover { background: #0ea5e9; }

    /* ===== MOBILE ===== */
    .menu-toggle {
      display: none;
      font-size: 28px;
      color: #fff;
      cursor: pointer;
    }

    body{font-family:Arial;background:#f4f6f8}
.login-box{width:350px;margin:100px auto;background:#fff;padding:25px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,.1)}
input{width:100%;padding:10px;margin:10px 0}
button{width:100%;padding:10px;background:#007bff;color:#fff;border:none;border-radius:5px}
.error{color:red;text-align:center}

    @media (max-width: 900px) {
      nav ul {
        position: absolute;
        top: 70px;
        right: 40px;
        background: #020617;
        flex-direction: column;
        width: 260px;
        padding: 25px;
        border-radius: 12px;
        display: none;
      }

      nav ul.active { display: flex; }

      .menu-toggle { display: block; }

      .nav-btn { text-align: center; }
    }
  </style>
</head>
<body>

<header>
  <div class="navbar">
    <a href="#" class="logo">Home<span>Estate</span></a>

    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <nav>
      <ul id="menu">
        <li><a href="#">Home</a></li>
        <li><a href="#">Properties</a></li>
        <li><a href="#">Agents</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Contact</a></li>
        <li><a href="#" class="nav-btn">List Property</a></li>
      </ul>
    </nav>
  </div>
  
</header>
<body>
    <dive class="container">
        <div class="login-box">
    <h2 style="text-align:center">Login</h2>
    
        <p class="error"></p>
   
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>
    </dive>
</body>
<script>
  function toggleMenu() {
    document.getElementById('menu').classList.toggle('active');
  }
</script>

</body>
</html>

