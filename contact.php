<?php
include'header.php';?>
<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require("phpmailer\Exception.php");
require("phpmailer\SMTP.php");
require("phpmailer\PHPMailer.php");

//Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);
if(isset($_POST["submit"]))
{
$name=$_POST["name"];
$email=$_POST["email"];
$body=$_POST["message"];

try {
    //Server settings
   // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'harshathr22@gmail.com';                     //SMTP username
    $mail->Password   = 'rcmo vnba ywud vxdw';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port       = 587;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    //Recipients
    $mail->setFrom('harshathr22@gmail.com', 'College Store Contact Form');
    $mail->addAddress('harshathr22@gmail.com');     //Add a recipient
   
    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'New Contact Form Message - College Store';
    $mail->Body    = "
    <h2>New Contact Form Submission</h2>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Message:</strong><br>$body</p>";
    $mail->send();
    $msg='
    <div class="alert alert-success" role="alert">
    Message has been sent
    </div>';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
//submit 
}
?>
<style>
    .contact-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 40px 0;
    }
    .contact-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        padding: 30px;
        margin: 20px;
    }
    .contact-form {
        padding: 20px;
    }
    .form-group {
        margin-bottom: 25px;
    }
    .form-group label {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px;
        transition: all 0.3s ease;
    }
    .form-control:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
    }
    .btn-primary {
    padding: 6px 16px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 6px;
    transition: all 0.3s ease;
    }
    .btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .contact-image {
        height: 500px;
        width: 100%;
        object-fit: contain;
        padding: 20px;
    }
    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .page-title {
        color: #2c3e50;
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
    }
    .footer {
			background: #2575fc;
			color: #fff;
			padding: 24px 0;
			text-align: center;
			border-radius: 40px 40px 0 0;
			margin-top: 60px;
		}
    .copyright {
        color: white;
        font-size: 14px;
        font-weight: 500;
        margin: 0;
    }
</style>

<div class="contact-page">
    <div class="container">
        <h2 class="page-title">Contact Us</h2>
        <div class="row">
            <div class="col-12 col-sm-12 col-lg-6">
                <div class="contact-container">
                    <?php if(isset($msg)){echo $msg;}?>
                    <form action="" class="contact-form" method="post">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea class="form-control" id="message" rows="5" name="message" required></textarea>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Send Message" class="btn btn-primary btn-block" name="submit">
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-lg-6">
                <img src="images/undraw_personal_email_t7nw.svg" alt="Contact Us" class="contact-image">
            </div>
        </div>
    </div>
</div>
<div class="footer">
    <p class="copyright">&copy; <?php echo date('Y'); ?> College Store. All rights reserved.</p>
</div>