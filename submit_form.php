<?php

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$service = $_POST['service'];
$date = $_POST['event_date'];
$location = $_POST['location'];
$budget = $_POST['budget'];
$message = $_POST['message'];

$to = "cleverbyamugisha2@gmail.com";
$subject = "New Decor Booking Request";

$body = "
Name: $name
Phone: $phone
Email: $email
Service: $service
Date: $date
Location: $location
Budget: $budget
Message: $message
";

$headers = "From: $email";

mail($to, $subject, $body, $headers);

header("Location: contact.php?success=1");

?>