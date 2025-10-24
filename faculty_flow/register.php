<?php
include 'db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $faculty_id = $_POST['faculty_id'];
    $phone = $_POST['phone'];
    $designation = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = ($role == 'HOD') ? 'hod' : 'faculty';

    $sql = "INSERT INTO users(name,email,faculty_id,phone,role,password)
            VALUES('$name','$email','$faculty_id','$phone','$role','$password')";

    if($conn->query($sql)){
        echo "<div class='success-msg'>Account created successfully! <a href='login.php'>Login</a></div>";
    } else {
        echo "<div class='error-msg'>Error: ".$conn->error."</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Profile | Faculty Flow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
  /* Reset and base styling */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0077b6, #023e8a);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .form-container {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(0, 0, 0, 0.25); /* Darker outline */
    border-radius: 20px;
    padding: 40px 50px;
    width: 350px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.8);
    text-align: center;
    color: #fff;
    animation: fadeIn 1s ease forwards;
    transition: all 0.3s ease;
  }

  .form-container:hover {
    border-color: rgba(255,255,255,0.4);
    box-shadow: 0 20px 50px rgba(0,0,0,0.6);
  }

  h2 {
    margin-bottom: 25px;
    font-weight: 600;
    font-size: 1.8rem;
    letter-spacing: 1px;
    text-shadow: 0 0 8px rgba(0,0,0,0.4);
  }

  input {
    width: 100%;
    padding: 10px 12px;
    margin: 10px 0;
    border: 1px solid rgba(0, 0, 0, 0.3);
    border-radius: 8px;
    outline: none;
    font-size: 1rem;
  }

  input:focus {
    border-color: #00c6ff;
    box-shadow: 0 0 10px rgba(0,198,255,0.7);
  }

  input::placeholder {
    color: #777;
  }

  button {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    border: none;
    border-radius: 50px;
    background-color: #fff;
    color: #007bff;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  button:hover {
    background-color: #007bff;
    color: #fff;
    box-shadow: 0 0 20px rgba(255,255,255,0.7);
  }

  a {
    color: #fff;
    font-weight: 500;
    text-decoration: underline;
  }

  .success-msg, .error-msg {
    position: fixed;
    top: 20px;
    background: rgba(255,255,255,0.2);
    color: #fff;
    padding: 15px 25px;
    border-radius: 10px;
    text-align: center;
    backdrop-filter: blur(10px);
    animation: fadeSlide 0.8s ease forwards;
    border: 1px solid rgba(255,255,255,0.4);
  }

  .success-msg a {
    color: #ffeb3b;
    font-weight: 600;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeSlide {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 400px) {
    .form-container {
      width: 90%;
      padding: 30px;
    }
  }
</style>
</head>
<body>

  <div class="form-container">
    <h2>Create Profile</h2>
    <form method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="faculty_id" placeholder="Faculty ID" required>
      <input type="text" name="phone" placeholder="Phone Number" required>
      <input type="text" name="role" placeholder="Role (HOD/Faculty)" required>
      <input type="password" name="password" placeholder="Password" required>
      <button name="register">Create Profile</button>
    </form>
  </div>

</body>
</html>
