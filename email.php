<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $from = $_GET['email'] ?? '';
    $subject = "Publishing your book";

    $fname = $_GET['name'] ?? '';
    $referer = $_GET['referer'] ?? '';
    $email = $_GET['email'] ?? '';
    $services = $_GET['services'] ?? '';
    $fintrest = $_GET['fintrest'] ?? '';
    $number = $_GET['phone'] ?? '';
    $message_desc = $_GET['message'] ?? '';

    //begin of HTML message 
    $message = "
            <html> 
              <body>  
                <div>
                    <h4>Leads - Publishing your book</h4><br>";
    $message .= "<b>Date:</b> " . date('d-M-Y') . "<br/>";
    $message .= "<b>Day:</b> " . date('D') . "<br/>";
    if (isset($referer) && !empty($referer)) {
        $message .= "<b>Page URL:</b> " . $referer . "<br/>";
    }
    if (isset($fname) && !empty($fname) || isset($lname) && !empty($lname)) {
        $message .= "<b>Name:</b> " . $fname . ' ' . $lname . "<br/>";
    }
    if (isset($email) && !empty($email)) {
        $message .= "<b>Email:</b> " . $email . "<br/>";
    }
    if (isset($services) && !empty($services)) {
        $message .= "<b>Service:</b> " . $services . "<br/>";
    }
    if (isset($fintrest) && !empty($fintrest)) {
        $fintrest .= "<b>Service:</b> " . $fintrest . "<br/>";
    }
    if (isset($number) && !empty($number)) {
        $message .= "<b>Phone: </b> " . $number . "<br/>";
    }
    if (isset($message_desc) && !empty($message_desc)) {
        $message .= "<b>Message: </b> " . $message_desc . "<br/>";
    }


    $message .= "</div>";
    $message .= "</body>";
    $message .= "</html>";

    //end of message 
    $to = "info@publishingyourbook.com";
    $subject = 'Leads - Publishing your book';

    $headers  = "From: info@publishingyourbook.com\r\n";
    $headers .= "Reply-To: info@publishingyourbook.com\r\n";
    $headers .= "Content-type: text/html\r\n";
    $headers .= 'X-Mailer: PHP/' . phpversion();

    // Send email
    $mailSent = mail($to, $subject, $message, $headers);
    // Save Data
    // $con = mysqli_connect("localhost", "brand_user", "12345678", "brand_db") or die('Not Connected');
    // $query = "INSERT INTO leads(ip, referer, name, email, phone, message) VALUES ('" . $ip . "','" . $referer . "','" . $name . "','" . $email . "','" . $number . "','" . $message_desc . "')";

    // $row = mysqli_query($con, $query);

    if ($mailSent) {
        $thank_you_url = "thank-you.php?name=" . $fname . "&&email" . $email . "&&fintrest" . $fintrest . "&&phone" . $number . "&&message" . $message_desc . "&&Service" . $services;
        header('location:' . $thank_you_url);
        exit(); // Exit to prevent further execution
    }
} else {
    // Form is not submitted via GET method
    header('location: index.php');
    exit();
}
