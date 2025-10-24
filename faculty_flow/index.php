<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Faculty Flow</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
  /* Reset & base */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #0077b6, #023e8a);
    /* Blue gradient from light to dark */
    min-height: 100vh;
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    text-align: center;
  }

  /* Top login link */
  .login-link {
    position: absolute;
    top: 20px;
    right: 30px;
  }

  .login-link a {
    text-decoration: none;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
  }

  .login-link a:hover {
    background: #fff;
    color: #023e8a;
    box-shadow: 0 0 10px #fff;
  }

  /* Title and text */
  h1 {
    font-size: 3rem;
    letter-spacing: 2px;
    margin-bottom: 10px;
    text-shadow: 2px 2px 15px rgba(0, 0, 0, 0.4);
    opacity: 0;
    transform: translateY(-20px);
    animation: fadeDown 1s ease forwards;
  }

  p {
    font-size: 1.1rem;
    opacity: 0;
    transform: translateY(20px);
    animation: fadeUp 1s ease 0.5s forwards;
  }

  /* Main buttons */
  .main-btn {
    display: inline-block;
    margin: 15px;
    padding: 12px 30px;
    border: none;
    border-radius: 50px;
    background: #fff;
    color: #023e8a;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.25);
    opacity: 0;
    transform: scale(0.9);
    animation: fadeIn 1s ease 1s forwards;
  }

  .main-btn:hover {
    background: #023e8a;
    color: #fff;
    transform: scale(1.05);
    box-shadow: 0 0 20px #fff;
  }

  /* Floating particles background */
  .particle {
    position: absolute;
    width: 10px;
    height: 10px;
    background: rgba(255,255,255,0.25);
    border-radius: 50%;
    animation: float 8s infinite ease-in-out;
  }

  @keyframes float {
    0% { transform: translateY(0) scale(1); opacity: 1; }
    50% { transform: translateY(-40px) scale(1.3); opacity: 0.7; }
    100% { transform: translateY(0) scale(1); opacity: 1; }
  }

  @keyframes fadeDown {
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeIn {
    to { opacity: 1; transform: scale(1); }
  }

  /* Responsive design */
  @media (max-width: 600px) {
    h1 { font-size: 2.2rem; }
    .main-btn { padding: 10px 22px; font-size: 0.9rem; }
  }
</style>
</head>
<body>

  <!-- Floating background particles -->
  <script>
    // Create glowing floating dots for visual interest
    for (let i = 0; i < 15; i++) {
      const dot = document.createElement("div");
      dot.classList.add("particle");
      dot.style.left = Math.random() * 100 + "vw";
      dot.style.top = Math.random() * 100 + "vh";
      dot.style.animationDuration = 6 + Math.random() * 4 + "s";
      dot.style.animationDelay = Math.random() * 5 + "s";
      document.body.appendChild(dot);
    }
  </script>

  <!-- Top-right login -->
  <div class="login-link">
    <a href="login.php">Login</a>
  </div>

  <!-- Title and tagline -->
  <h1>FACULTY FLOW</h1>
  <p>Managing Faculty Tasks & Events at St. Peter's</p>

  <!-- Main buttons -->
  <div style="margin-top:30px;">
    <a href="login.php" class="main-btn">Login</a>
    <a href="register.php" class="main-btn">Create Profile</a>
  </div>

</body>
</html>
