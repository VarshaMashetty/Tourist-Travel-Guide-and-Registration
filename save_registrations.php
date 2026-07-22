<?php
$servername="localhost";
$username="root";
$password="";
$dbname="hyderabad_tour";
$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error){die("Connection failed: ".$conn->connect_error);}
$first_name=$_POST['first_name'];
$last_name=$_POST['last_name'];
$gender=$_POST['gender'];
$age_group=$_POST['age_group'];
$email_id=$_POST['email_id'];
$days_selected=isset($_POST['days_selected'])?$_POST['days_selected']:0;
$amount=$days_selected*500;
$sql="INSERT INTO registration(first_name,last_name,gender,age_group,email_id,days_selected,amount) VALUES ('$first_name','$last_name','$gender','$age_group','$email_id',$days_selected,$amount)";
echo $conn->query($sql)?"Registration successful!":"Error: ".$conn->error;
$conn->close();
?>