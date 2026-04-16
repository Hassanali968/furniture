<?php
include("connection.php");





// Fetch Users
$q = "SELECT * FROM register";
$res = mysqli_query($conn,$q);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Registered Users</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
    padding: 20px;
}
h2 { text-align: center; color: #333; margin-bottom: 20px; }
.table-container {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
table { width: 100%; border-collapse: collapse; }
thead { background-color: #007bff; color: white; text-align: left; }
th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; }
tr:nth-child(even) { background-color: #f9f9f9; }
tr:hover { background-color: #f1f1f1; }
th { text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; }

/* Delete Button */
.delete-btn {
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    background-color: #dc3545; /* Red color for delete */
    font-weight: bold;
    transition: background 0.3s ease;
}

.delete-btn:hover {
    background-color: #a71d2a; /* Darker red on hover */
}



/* Responsive */
@media(max-width:600px){
    table, thead, tbody, th, td, tr { display: block; }
    th { position: absolute; top: -9999px; left: -9999px; }
    tr { margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; padding: 10px; }
    td { border: none; position: relative; padding-left: 50%; text-align: left; }
    td:before {
        position: absolute;
        top: 12px;
        left: 15px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: bold;
        content: attr(data-label);
    }
}
</style>
</head>
<body>

<div class="table-container">
<h2>Registered Users</h2>
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Gender</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>


<?php while($row = mysqli_fetch_assoc($res)){ ?>
<tr>
    <td data-label="ID"><?php echo $row['id']; ?></td>
    <td data-label="Name"><?php echo $row['name']; ?></td>
    <td data-label="Email"><?php echo $row['email']; ?></td>
    <td data-label="Gender"><?php echo $row['gender']; ?></td>
    <td data-label="Actions">
        <a href="delete_user.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirm('Are you sure you want to delete this user?');">
            <button class="delete-btn">Delete</button>
        </a>
    </td>
</tr>

<?php } ?>
</tbody>
</table>
</div>

</body>
</html>
