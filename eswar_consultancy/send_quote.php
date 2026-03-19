<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $msg   = $_POST['message'];

    // WhatsApp Link
    $company_number = "916281308480"; 
    $wa_text = "*New Quote Request*%0A*Name:* $name%0A*Phone:* $phone%0A*Message:* $msg";
    $wa_url = "https://api.whatsapp.com/send?phone=$company_number&text=$wa_text";

    // Auto-Reply Email (Localhost lo fail ayina script agadu)
    $to = $email;
    $subject = "Thank you - Eswar Sai Civil Consultants";
    $headers = "From: official@eswarsai.com\r\nContent-Type: text/html; charset=UTF-8";
    $body = "Hi $name, We received your request and will connect in 24 hours.";

    @mail($to, $subject, $body, $headers);

    echo json_encode(['status' => 'success', 'whatsapp_url' => $wa_url]);
    exit;
}
?>