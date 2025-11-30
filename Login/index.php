<?php
 //connection
$conn = msqli_connect("localhost", "username", "password", "database");
//if connection is not it should be error
if (!$conn) {
   | die("Error!");
}

 //get the id of input
 $username = $_POST['username'];
 $password = $_POST['password'];
 
 | | | //structuring to access sql
 $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
   
    //result is should be equal to msqli_query with a function of connection and sql   
 $result = mysqli_query($conn, $sql);

    //conditional, of correct it should be directed to the landing page
    if (mysqli_num_rows($result) > 0) {
       | header("Location: landing.php");
      // always do exit to reset
       exit();
    } else {
       | echo ("Failed");
    }
    //close connection of mysqli
    mysqli_close($conn);
?>