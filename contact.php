<?php
$name=$_POST['fname'];
$name=$_POST['lname'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$investment=$_POST['investment'];
$message=$_POST['message'];

$to = "contact@rajeshfinserv.com";
$subject = 'New Request For Contact';
$from = "$email";

// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

// Create email headers
$headers .= 'From: '.$from."\r\n".
   'Reply-To: '.$from."\r\n" .
   'X-Mailer: PHP/' . phpversion();

// Compose a simple HTML email message
$message = '
        <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rajesh Finserv</title>
</head>

<body>
    <table style="font-family: Arial,Helvetica,sans-serif; margin: 0px auto; background: rgb(255, 255, 255) none repeat scroll 0px 0px;" width="80%" cellspacing="0" cellpadding="0" border="1">
        <tr>
            <td>
                <div style="padding:8px;text-align: center; background-color: #fff;">
                    <a href="https://rajeshfinserv.com/" >
                        <img height="80px;" src="https://rajeshfinserv.com/images/logo.svg">
                    </a>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <table width="100%" border="0">
                    <tbody>
                        <tr>
                            <td style="padding:1em 0 0.5em; text-align:center; color:#4467C4; font-size:22px; line-height:28px; margin:0;">Contact Form</td>
                        </tr>
                        <tr>
                            <td>
                                <p style="padding:10px 20px 0; margin:0 0 5px 0; font-size:14px; line-height:18px; "><strong>First Name:</strong> '.$_POST['fname'].'</p>
                            </td>
                        </tr>
						                        <tr>
                            <td>
                                <p style="padding:10px 20px 0; margin:0 0 5px 0; font-size:14px; line-height:18px; "><strong>Last Name:</strong> '.$_POST['lname'].'</p>
                            </td>
                        </tr>
                         
                        <tr>
                            <td>
                                <p style="padding:10px 20px 0; margin:0 0 5px 0; font-size:14px; line-height:18px; "><strong>Email:</strong> '.$_POST['email'].'</p>
                            </td>
                        </tr>
						                        <tr>
                            <td>
                                <p style="padding:10px 20px 0; margin:0 0 5px 0; font-size:14px; line-height:18px; "><strong>Phone Number:</strong> '.$_POST['phone'].'</p>
                            </td>
                        </tr>
						
                          <tr>
                            <td>
                                <p style="padding:10px 20px 0; margin:0 0 5px 0; font-size:14px; line-height:18px; "><strong>Message:</strong> '.$_POST['message'].'</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:15px 20px 20px; margin:0;">
                                <p style="font-size:13px; margin:0 0 5px 0; padding:0; line-height:15px;">Regards,</p>
                                <h3 style="margin:0 0 5px 0; padding:0; font-size:13px;"><a href="https://rajeshfinserv.com/" style="color: #4467C4; font-size: 13px;font-weight: bold;text-decoration: none; margin:0; padding:0;text-transform:uppercase;">Rajesh Finserv</a></h3>
                            </td>
                        </tr>

                        <tr style="background-color:#000000; text-align:center; color:#fff; margin-top:10px;">
                            <td style="padding:10px 15px;">&copy; 2024 <span style="color: #4467C4;">Rajesh Finserv</span>. All Rights Reserved</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

</body>

</html>'; 


if(mail($to, $subject, $message, $headers) ){
     // echo 'Your mail has been sent successfully.';
      $res="Your mail has been sent successfully.";
     echo json_encode($res);
     
}else{
     $error="Not Inserted,Some Probelm occur.";
    echo json_encode($error);
 
}

?>