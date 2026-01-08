<?php
$hostname="localhost";
$username="root";
$password="";
$dbname="Legal_db";
$conn=mysqli_connect($hostname,$username,$password,$dbname);
if(!$conn){
    die("Error:Database connection Fail!!!".mysqli_connect_error());
}
// }else{
//     echo "Database connection successfully";
// }
?>