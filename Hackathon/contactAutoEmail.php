<?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST["contactPage_formFirstName"];
    $surname = $_POST["contactPage_formSurname"];
    $email = $_POST["contactPage_formEmail"];
    $phone = $_POST["contactPage_formPhone"];
    $message = $_POST["contactPage_formMessage"];

    // You can customize the email subject and recipient
    $subject = "New Form Submission";
    $to = "pattje71@outlook.com";

    // Create the email body
    $body = "Name: $name ";
    $body .= "$surname\n";
    $body .= "Email: $email\n";
    $body .= "Phone number: $phone\n";
    $body .= "Message:\n$message";

    // Use the mail() function to send the email
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "Email sent successfully.";
    } else {
        echo "Error sending email.";
    }
} 
else
{
    // Redirect users who try to access this script directly
    header("Location: contact.php");
    exit();
}
?>
