<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Student Enquiry Dashboard</h1>
</header>

<div class="container">

<h2>All Student Enquiries</h2>

<table border="1" width="100%" cellpadding="10" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Message</th>
</tr>

<?php

$sql = "SELECT * FROM enquiries";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['phone']."</td>";
        echo "<td>".$row['course']."</td>";
        echo "<td>".$row['message']."</td>";
        echo "</tr>";
    }

}else{
    echo "<tr><td colspan='6'>No Enquiries Found</td></tr>";
}

mysqli_close($conn);

?>

</table>

</div>

</body>
</html>