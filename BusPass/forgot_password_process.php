<?php
    if(isset($_POST['pwdrst'])) {
        $email = $_POST['email'];  
    }else{
        exit();
    }
    
    //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require 'mail/Exception.php';
    require 'mail/PHPMailer.php';
    require 'mail/SMTP.php';
    
    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);
    
    try {
        //Server settings
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'anushkakushwaha45@gmail.com';                     //SMTP username
        $mail->Password   = 'iuib xmhd napf evvb';                           //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    
        //Recipients
        $mail->setFrom('anushkakushwaha45@gmail.com','admin');
        $mail->addAddress($email,'User');     //Add a recipient
        $code = substr(str_shuffle('1234567890qwertyuiopasdfghjklzxcvbnm'),0,10);  //generate random code for verification
        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Password Reset';
        $mail->Body    = 'To reset your password click <a href="http://localhost/buspass/change_password.php?code='.$code.'">
        here </a>. </br>Reser your password in a day.';
        
        include('dbconnection.php');

        $verifyQuery = mysqli_query($conn,"SELECT * FROM registration_user WHERE email = '$email'");
        

        if(mysqli_num_rows($verifyQuery))
      {
        $codeQuery = mysqli_query($conn,"UPDATE registration_user SET code = '$code' WHERE email = '$email'");
        
        $mail->send();
        echo '<script>
        alert("Message has been sent, check your email!");
        </script>';
        
      }
      mysqli_close($conn); 

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
?>