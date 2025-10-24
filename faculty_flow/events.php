<?php
session_start();
include 'db.php';

// Handle adding event
if(isset($_SESSION['role']) && $_SESSION['role']=='hod' && isset($_POST['add_event'])){
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $date = $_POST['date'];
    $conn->query("INSERT INTO events(title,description,event_date) VALUES('$title','$desc','$date')");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Events | Faculty Flow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f0f4f8;
    margin: 0;
    padding: 20px;
}

/* Page title */
h2 {
    color: #023e8a;
    text-align: center;
    margin-bottom: 20px;
}

/* Top-right buttons */
.top-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-bottom: 20px;
}

.add-btn, .logout-btn {
    background-color: #0077b6;
    color: #fff;
    border: none;
    padding: 10px 20px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.add-btn:hover, .logout-btn:hover {
    background-color: #023e8a;
}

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
    width: 400px;
    max-width: 90%;
}

.modal-content h3 {
    margin-bottom: 20px;
    color: #0077b6;
    text-align: center;
}

.modal-content input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 1rem;
}

.modal-content button {
    margin-top: 15px;
    padding: 10px 15px;
    background: #0077b6;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}

.modal-content button:hover { background: #023e8a; }

/* Events table */
table {
    width: 90%;
    margin: 0 auto;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    background: #fff;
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

tr:hover {
    background-color: #f1f9ff;
}

/* Responsive */
@media (max-width: 600px) {
    table {
        width: 95%;
    }
    th, td {
        font-size: 0.9rem;
        padding: 10px;
    }
}
</style>
</head>
<body>

<!-- Top-right buttons -->
<?php if(isset($_SESSION['role']) && $_SESSION['role']=='hod'){ ?>
<div class="top-actions">
    <button class="add-btn" onclick="openModal()">Add Event</button>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>
<?php } ?>

<h2>Events</h2>

<table>
<tr>
    <th>Title</th>
    <th>Description</th>
    <th>Date</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
if($res && $res->num_rows > 0){
    while($r=$res->fetch_assoc()){
        echo "<tr><td>{$r['title']}</td><td>{$r['description']}</td><td>{$r['event_date']}</td></tr>";
    }
}
?>
</table>

<!-- Modal -->
<div class="modal" id="eventModal">
    <div class="modal-content">
        <h3>Add Event</h3>
        <form method="POST">
            <input type="text" name="title" placeholder="Event Title" required>
            <input type="text" name="desc" placeholder="Description" required>
            <input type="date" name="date" required>
            <button type="submit" name="add_event">Save Event</button>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('eventModal').style.display = 'flex';
}
window.onclick = function(event) {
    const modal = document.getElementById('eventModal');
    if(event.target == modal) modal.style.display = "none";
}
</script>

</body>
</html>
