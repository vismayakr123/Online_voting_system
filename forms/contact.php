<?php
if (isset($_POST['message'])){
include('../config.php');
$name=$_POST['name'];
$email= $_POST['email'];
$subject= $_POST['subject'];
$message= $_POST['message'];
  $contact->add_message( 
$sql2="INSERT INTO `tbl_message`(`id`, `Name`, `Email`, `Subject`, `Message`) VALUES ('DEFAULT','$name','$email','$subject','$message')";
$result=$conn->query($sql2);
);
  if($result){
	  echo $contact->send();
  } else {
    die( 'Unable to Send the message!!!');
  }
}
 
?>
