<?php

include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $message = $_POST['message'];

    $sql = "INSERT INTO enquiries(name, email, phone, course, message)
            VALUES('$name', '$email', '$phone', '$course', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Enquiry Submitted Successfully!');
                window.location='contact.html';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);

?>