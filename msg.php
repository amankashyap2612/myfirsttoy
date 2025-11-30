<?php
require __DIR__ . '/assets/twilio-php-main/src/Twilio/autoload.php';
use Twilio\Rest\Client;
if(isset($_GET['acn'])){	
	
	$recipient = $_POST['recipient'];
	$msg = $_POST['msg'];
	
	$sid = 'AC7d90fff5f023a12bca049a8bd150589d';
	$token = 'e2950551b501cf004c82ed96e3d48c5f';
	$client = new Client($sid, $token);
	$client->messages->create(
		//recipient
		'+1'.$recipient,
		[
			// Sender Number
			'from' => '+13609961962',
			'body' => $msg
		]
	);
	
	echo 'Sent';

}
