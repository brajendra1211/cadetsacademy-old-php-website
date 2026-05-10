<?php
 $host = "localhost";
 $user = "root";
 $password = "";
 $db = "mango7h1";
 
 $conn = new mysqli($host,$user,$password,$db);
      if(isset($_POST['submit'])){
     $name = $_POST['input_14'];
     $email = $_POST['input_3'];
     $phone = $_POST['input_5'];
     $city = $_POST['input_4'];
     $pin = $_POST['input_9'];
     $country = $_POST['selected'];
     $custtype = $_POST['selected1'];
     $custseg = $_POST['selected2'];
     $msg = $_POST['input_6'];
     
     $sql = "INSERT INTO contact(name,email,phone,city,country) VALUES ('$name','$email','$phone','$city','$pin','$country','$custtype','$custseg','$msg')";
     if($conn->query($sql) == TRUE){
         echo "Data inserted successfully";
     }else{
         echo "Not Inserted";
     }



?>