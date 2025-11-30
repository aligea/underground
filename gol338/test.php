<?php
// $str1 = '[baseurlroot]/images/step.png';
// $str2 = '[baseurlroot]/';



// //echo urldecode('http://armani88.com/images/news/armani88-turnamen-casino-natal-dan-tahun-baru.jpg&w=290&h=125');

// //echo getimagesize('http://armani88.com/images/news/Casino%20Online%20Indonesia%20Turnamen%20Armani88.png');

// $source = 'http://armani88.com/images/news/Casino Online Indonesia Turnamen Armani88.png';
// //$source = rawurlencode($source);
//  $file = basename($source); 
// echo rawurlencode($file);
//getimagesize($source);


include 'libraries/PHPMailer-master/PHPMailerAutoload.php';

//Create a new PHPMailer instance
$mail = new PHPMailer;
//Tell PHPMailer to use SMTP
$mail->isSMTP();
//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
$mail->SMTPDebug = 0;
//Ask for HTML-friendly debug output
$mail->Debugoutput = 'html';
//Set the hostname of the mail server
$mail->Host = 'smtp.gmail.com';
// use
// $mail->Host = gethostbyname('smtp.gmail.com');
// if your network does not support SMTP over IPv6
//Set the SMTP port number - 587 for authenticated TLS, a.k.a. RFC4409 SMTP submission
$mail->Port = 587;
//Set the encryption system to use - ssl (deprecated) or tls
$mail->SMTPSecure = 'tls';
//Whether to use SMTP authentication
$mail->SMTPAuth = true;
//Username to use for SMTP authentication - use full email address for gmail
$mail->Username = "it@mjsolusindo.com";
//Password to use for SMTP authentication
$mail->Password = "hello2013";
//Set who the message is to be sent from
$mail->setFrom('president@ri.gov.id', 'Presiden RI');
//Set an alternative reply-to address
$mail->addReplyTo('president@ri.gov.id', 'Presiden RI');
//Set who the message is to be sent to
$mail->addAddress('benyaminginting@gmail.com', 'Benyamin Ginting');
//Set the subject line
$mail->Subject = 'PHPMailer GMail SMTP test '.time();
//Read an HTML message body from an external file, convert referenced images to embedded,
//convert HTML into a basic plain-text alternative body

$mail->msgHTML('Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
proident, sunt in culpa qui officia deserunt mollit anim id est laborum.');
//Replace the plain text body with one created manually
$mail->AltBody = 'This is a plain-text message body';
//Attach an image file
// $mail->addAttachment('images/phpmailer_mini.png');
//send the message, check for errors
if (!$mail->send()) {
    echo "Mailer Error: " . $mail->ErrorInfo;
} else {
    echo "Message sent!";
}

?>