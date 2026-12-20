<?php
 require("libfuncs.php");
    require("class.phpmailer.php");
    require("class.smtp.php");   
    $email = $_REQUEST['email'];
    $subject=$_REQUEST['subject'];            
    $message=$_REQUEST['message'];
    $froms=$_REQUEST['comp_mails'];
    $comp_name=$_REQUEST['comp_name'];
    $aa =""; 
//        $smtp_host = "tls://smtp.gmail.com";
        $smtp_host = "smtp.gmail.com";
        $smtp_port = "465";
//        $smtp_user = "info.solarjob01@gmail.com"; 
        $smtp_user = "borgerp79@gmail.com"; 
//        $smtp_pass = "***REDACTED***"; 
        $smtp_pass = "borg@erp9876"; 
        $mail = new PHPMailer(); // create a new object
        $mail->IsSMTP(); // enable SMTP
        $mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
        $mail->SMTPAuth = true; // authentication enabled
//        $mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for GMail
        $mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
        $mail->Host = $smtp_host;
        $mail->Port = $smtp_port; // or 587
        $mail->IsHTML(true);
        $mail->Username = $smtp_user;
        $mail->Password = $smtp_pass;
        $mail->SetFrom("$froms", "$comp_name");
//        $mail->SetFrom('krish11pks@gmail.com');
//        $mail->SetFrom($froms);
        $mail->Subject = "$subject"; //"Email Verification For Registration On Solarjobportal.com";
        $mail->Body = "$message";
        $mail->AddAddress($email); 
        if(!$mail->Send())
        {
           $aa .="Mailer Error: " . $mail->ErrorInfo;
//           echo "<script>alert('test'+'".$email."');</script>";   
        }
        else{
            $aa .="done";
//            echo "<script>alert('testw'+'".$email."');</script>";   
        } 
        return $aa;