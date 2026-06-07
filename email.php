<?php
$name = $_POST['name'];
$visitor_email = $_POST['email'];
$email_subject = $_POST['subject'];
$message = $_POST['subject'];


$email_from ='gauspakbahirudgi07@gmail.com';
$email_subject = 'New Form Submission';
$emial_body =   "User Name: $name.\n";
                "User email: $visitor_email.\n";
                "Subject: $subject.\n";
                "User Message: $message.\n";


$to ="gauspakbahirugi@gmail.com";
$headers = "From : $email_form \r \n";
$headers = "Replay-To : $visitor_email \r \n";
 
mail($to,$email_subject, $emial_body, $headers );
header("Location : contact.html");

?>