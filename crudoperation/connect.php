<?php
$con=new mysqli("localhost","root","","crudoperation");
if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}else
{
   echo "Connection successful";
    }
?>