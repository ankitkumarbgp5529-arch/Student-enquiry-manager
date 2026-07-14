<?php
// Registered Email: ankitkumarbgp5529

include "db.php";

if(isset($_POST['name'])){

$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);
$course = mysqli_real_escape_string($conn,$_POST['course']);
$message = mysqli_real_escape_string($conn,$_POST['message']);

$sql = "INSERT INTO enquiries(name,email,phone,course,message)
VALUES('$name','$email','$phone','$course','$message')";

if(mysqli_query($conn,$sql)){
    echo "<script>
    alert('Enquiry Submitted Successfully');
    window.location='enquiry.php';
    </script>";
}
else{
    echo "Error : ".mysqli_error($conn);
}

}

?>