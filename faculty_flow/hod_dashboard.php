<?php
session_start();
include 'db.php';
if($_SESSION['role'] != 'faculty'){ header("Location: login.php"); exit(); }

$uid = $_SESSION['user_id'];

// Mark work done
if(isset($_GET['done'])){
    $id = $_GET['done'];
    $conn->query("UPDATE assignments SET status='done' WHERE id=$id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HOD Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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

<div class="top-actions">
    <div>
        <a href="events.php" class="events">Events</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
    <button class="print-btn" onclick="openModal()">Add Assignment</button>
</div>

<h2>Welcome HOD</h2>

<h3>Your Assignments</h3>
<table id="assignmentsTable">
<tr>
    <th>S.No</th>
    <th>Name</th>
    <th>Branch</th>
    <th>Work</th>
    <th>Time Limit</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM assignments WHERE faculty_id='$uid'");
$i=1;
while($r=$res->fetch_assoc()){
    echo "<tr>
            <td>$i</td>
            <td>{$r['name']}</td>
            <td>{$r['branch']}</td>
            <td>{$r['work']}</td>
            <td>{$r['timelimit']}</td>
            <td>{$r['status']}</td>";
    if($r['status']=='no') echo "<td><a href='?done={$r['id']}'>Mark Done ✅</a></td>";
    else echo "<td>✔</td>";
    echo "</tr>";
    $i++;
}
?>
</table>

<!-- Modal for adding assignment -->
<div class="modal" id="assignmentModal">
  <div class="modal-content">
    <h3>Add Assignment</h3>
    <input type="number" id="sno" placeholder="S.No">
    <input type="text" id="name" placeholder="Name">
    <input type="text" id="branch" placeholder="Work">
    <input type="text" id="work" placeholder="Branch">
    <input type="text" id="timelimit" placeholder="Time Limit">
    <select id="status">
      <option value="no">Pending</option>
      <option value="done">Done</option>
    </select>
    <button onclick="addAssignment()">Add to Table</button>
  </div>
</div>

<script>
function openModal() {
    document.getElementById('assignmentModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('assignmentModal').style.display = 'none';
}

// Add entered assignment to the table
function addAssignment() {
    const sno = document.getElementById('sno').value;
    const name = document.getElementById('name').value;
    const work = document.getElementById('branch').value;
    const branch = document.getElementById('work').value;
    const timelimit = document.getElementById('timelimit').value;
    const status = document.getElementById('status').value;

    if(!sno || !name || !branch || !work || !timelimit || !status) {
        alert('Please fill all required fields.');
        return;
    }

    const table = document.getElementById('assignmentsTable');
    const row = table.insertRow();
    row.insertCell(0).innerText = sno;
    row.insertCell(1).innerText = name;
    row.insertCell(1).innerText = branch;
    row.insertCell(2).innerText = work;
    row.insertCell(3).innerText = timelimit;
    row.insertCell(4).innerText = status;

    closeModal();

    // Clear inputs
    document.getElementById('sno').value = '';
    document.getElementById('name').value = '';
    document.getElementById('branch').value = '';
    document.getElementById('work').value = '';
    document.getElementById('timelimit').value = '';
    document.getElementById('status').value = 'no';
}

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById('assignmentModal');
  if(event.target == modal) modal.style.display = "none";
}
</script>

</body>
</html>
