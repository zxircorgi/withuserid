<?php
require('./connection.php');

if (isset($_POST['save'])){
$Firstname = $_POST['FN'];
$Middlename = $_POST['MN'];
$Lastname = $_POST['LN'];
$Email = $_POST['EM'];
$Password = $_POST['PW'];


$querryCreate = "INSERT INTO bsis6tbl  VALUES ('$Firstname', '$Middlename', '$Lastname', '$Email', '$Password','$Contact_Number')";
$sqlCreate = mysqli_query($connection, $querryCreate);
        
    
echo '<script>alert("Successfully Created!");</script>';
}

?>