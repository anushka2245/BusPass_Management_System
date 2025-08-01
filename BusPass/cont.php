
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['submit']))
{
    $name  = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $msg = $_POST['message'];
 
}
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function


require 'mail/Exception.php';
require 'mail/PHPMailer.php';
require 'mail/SMTP.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
     //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'anushkakushwaha45@gmail.com';                     //SMTP username
    $mail->Password   = 'iuib xmhd napf evvb';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('anushkakushwaha45@gmail.com','admin');
    $mail->addAddress($email,'User');     //Add a recipient
    $mail->addReplyTo('anushkakushwaha45@gmail.com', 'Information');
    
    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'contact';
    $mail->Body    = "Sender - $name <br> sender email - $email <br> massage - $msg";
    

    $mail->send();
    echo  '<script>
    alert("Message has been sent");
        </script>';
} catch (Exception $e) {
    echo '<script>
    alert("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        </script>';
}
