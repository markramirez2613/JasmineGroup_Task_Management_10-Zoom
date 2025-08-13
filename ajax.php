<?php
ob_start();
date_default_timezone_set("Asia/Manila");

$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();
if($action == 'login'){
	$login = $crud->login();
	if($login)
		echo $login;
}
if($action == 'login2'){
	$login = $crud->login2();
	if($login)
		echo $login;
}
if($action == 'logout'){
	$logout = $crud->logout();
	if($logout)
		echo $logout;
}
if($action == 'logout2'){
	$logout = $crud->logout2();
	if($logout)
		echo $logout;
}

if($action == 'signup'){
	$save = $crud->signup();
	if($save)
		echo $save;
}
if($action == 'save_user'){
	$save = $crud->save_user();
	if($save)
		echo $save;
}
if($action == 'update_user'){
	$save = $crud->update_user();
	if($save)
		echo $save;
}
if($action == 'delete_user'){
	$save = $crud->delete_user();
	if($save)
		echo $save;
}
if($action == 'save_project'){
	$save = $crud->save_project();
	if($save)
		echo $save;
}
if($action == 'delete_project'){
	$save = $crud->delete_project();
	if($save)
		echo $save;
}
if($action == 'save_task'){
	$save = $crud->save_task();
	if($save)
		echo $save;
}
if($action == 'delete_task'){
	$save = $crud->delete_task();
	if($save)
		echo $save;
}
if($action == 'save_progress'){
	$save = $crud->save_progress();
	if($save)
		echo $save;
}
if($action == 'delete_progress'){
	$save = $crud->delete_progress();
	if($save)
		echo $save;
}
if ($action == 'get_project_name') {
    if (isset($_POST['projectId'])) {
        $projectId = $_POST['projectId'];
        $projectName = $crud->getProjectName($projectId);
        echo $projectName;
    } else {
        echo 'Missing project ID';
    }
}
if($action == 'get_report'){
	$get = $crud->get_report();
	if($get)
		echo $get;
}
require 'PHPMailer-master/PHPMailer.php';
require 'PHPMailer-master/Exception.php';
require 'PHPMailer-master/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
if ($action == 'send_email') {
	if (isset($_POST['subject']) && isset($_POST['body'])) {
        try {
        	$recipient_email = $_SESSION['email'];
            $subject = $_POST['subject'];
            $body = $_POST['body'];

            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jasminecrcllr@gmail.com';
            $mail->Password = 'eash ndul thkn vzwr';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('jasminecrcllr@gmail.com', 'Task Management');
            $mail->addAddress($recipient_email, 'Task Management');

            $mail->isHTML(false);
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();
            echo 1; // Email sent successfully
        } catch (Exception $e) {
            echo "Error sending email: {$e->getMessage()}";
        }
    } else {
        echo 'Missing subject or body parameters';
    }
}

ob_end_flush();
?>
