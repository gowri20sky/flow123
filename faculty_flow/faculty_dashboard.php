<?php
session_start();
include 'db.php';
if($_SESSION['role'] != 'faculty'){ header("Location: login.php"); exit(); }

// Assign work
if(isset($_POST['assign'])){
    $faculty_id = $_POST['faculty_id'];
    $work = $_POST['work'];
    $branch = $_POST['branch'];
    $timelimit = $_POST['timelimit'];
    $conn->query("INSERT INTO assignments(faculty_id,work,branch,timelimit) VALUES('$faculty_id','$work','$branch','$timelimit')");
}

// Mark task done
if(isset($_GET['done'])){
    $id = $_GET['done'];
    $conn->query("UPDATE assignments SET status='done' WHERE id=$id");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>HOD Dashboard</title>
<link rel="stylesheet" href="style.css">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #f0f4f8;
  margin: 0;
  padding: 20px;
}

h2 { color: #023e8a; }
a.logout, a.events {
  text-decoration: none;
  color: #fff;
  background-color: #0077b6;
  padding: 8px 15px;
  border-radius: 8px;
  margin-right: 10px;
  transition: 0.3s;
}
a.logout:hover, a.events:hover { background-color: #023e8a; }

.top-actions { display: flex; justify-content: space-between; align-items: center; }

.print-btn {
  background-color: #0077b6;
  color: #fff;
  border: none;
  padding: 10px 20px;
  font-weight: 600;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}
.print-btn:hover { background-color: #023e8a; }

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
th, td {
  padding: 12px 15px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}
th {
  background-color: #0077b6;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: 1px;
}
tr:hover { background-color: #f1f9ff; }
td a { text-decoration: none; color: #0077b6; font-weight: 600; }
td a:hover { color: #023e8a; }

/* Modal styling */
.modal {
  display: none;
  position: fixed;
  z-index: 999;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
}

.modal-content {
  background: #fff;
  padding: 30px;
  border-radius: 12px;
  width: 500px;
  max-width: 90%;
}

.modal-content h3 {
  margin-bottom: 20px;
  color: #0077b6;
  text-align: center;
}

.modal-content input, .modal-content select {
  width: 100%;
  padding: 8px 10px;
  margin: 8px 0;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.modal-content button {
  margin-top: 15px;
  padding: 10px 15px;
  background: #0077b6;
  color: #fff;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.modal-content button:hover { background: #023e8a; }
</style>
</head>
<body>
<h2>Welcome HOD</h2>
<a href="events.php">Events</a> | 
<a href="logout.php">Logout</a>
<hr>
<h3>Assign Work</h3>
<form method="POST">
    <select name="faculty_id">
        <?php
        $fac = $conn->query("SELECT * FROM users WHERE role='faculty'");
        while($f = $fac->fetch_assoc()){
            echo "<option value='{$f['id']}'>{$f['name']} ({$f['role']})</option>";
        }
        ?>
    </select>
    <input type="text" name="work" placeholder="Work" required>
    <input type="text" name="branch" placeholder="Branch" required>
    <input type="date" name="timelimit" required>
    <button name="assign">Assign</button>
</form>

<h3>All Assignments</h3>
<table border="1" align="center">
<tr><th>S.No</th><th>Name</th><th>role</th><th>Branch</th><th>Work</th><th>Time Limit</th><th>Status</th></tr>
<?php
$res = $conn->query("SELECT a.*, u.name,u.role FROM assignments a JOIN users u ON a.faculty_id=u.id");
$i=1;
while($r=$res->fetch_assoc()){
    echo "<tr><td>$i</td><td>{$r['name']}</td><td>{$r['role']}</td><td>{$r['branch']}</td><td>{$r['work']}</td><td>{$r['timelimit']}</td><td>{$r['status']}</td></tr>";
    $i++;
}
?>
</table>
</body>
</html>
