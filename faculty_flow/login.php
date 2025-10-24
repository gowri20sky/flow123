<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            if($row['role'] == 'faculty'){
                header("Location: faculty_dashboard.php");
            } else {
                header("Location: hod_dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid password.');</script>";
        }
    } else {
        echo "<script>alert('No user found.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Faculty Flow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Body styling */
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #0077b6, #023e8a);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* Login container */
form {
  background: #ffffff;
  border: 3px solid #0b2545; /* Darker border for depth */
  border-radius: 14px;
  padding: 40px 45px;
  width: 340px;
  box-shadow: 0 6px 25px rgba(0, 0, 0, 0.25);
  text-align: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

form:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 35px rgba(0, 0, 0, 0.3);
}

/* Title */
h2 {
  color: #0b2545;
  font-size: 2rem;
  margin-bottom: 25px;
  letter-spacing: 1px;
  text-transform: uppercase;
}

/* Input fields */
input {
  width: 100%;
  padding: 12px 15px;
  margin: 10px 0;
  border: 1.5px solid #1d3557;
  border-radius: 8px;
  outline: none;
  font-size: 1rem;
  transition: 0.3s;
  background-color: #f1faee;
  color: #1d3557;
}

input:focus {
  border-color: #457b9d;
  box-shadow: 0 0 6px #457b9d;
}

/* Button */
button {
  width: 100%;
  background-color: #1d3557;
  color: #fff;
  font-weight: 600;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  margin-top: 15px;
  cursor: pointer;
  transition: all 0.3s ease;
}

button:hover {
  background-color: #0b2545;
  transform: scale(1.05);
}

/* Text & links */
p {
  margin-top: 15px;
  color: #0b2545;
  font-size: 0.9rem;
}

a {
  color: #457b9d;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

a:hover {
  color: #1d3557;
  text-decoration: underline;
}

/* Responsive */
@media (max-width: 400px) {
  form {
    width: 90%;
    padding: 30px 25px;
  }
}
</style>
</head>
<body>

<form method="POST">
  <h2>Login</h2>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button name="login">Login</button>
  <p>Don’t have an account? <a href="register.php">Create Profile</a></p>
</form>

</body>
</html>
