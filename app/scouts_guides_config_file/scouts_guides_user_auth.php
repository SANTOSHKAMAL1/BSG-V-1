<?php if((isset($_SESSION['user_id'])) && (isset($_SESSION['user_name'])) && (isset($_SESSION['role']))) {} else { header('Location:http://'.$_SERVER["SERVER_NAME"].'/app/scouts_guides_logout/'); }
	// set timeout period in seconds
	$inactive = 120000000;

// check to see if $_SESSION['timeout'] is set
if(isset($_SESSION['timeout']) ) {
	$session_life = time() - $_SESSION['timeout'];
	if($session_life > $inactive)
        { 
		// go to login page when idle
		header('Location:http://'.$_SERVER["SERVER_NAME"].'/app/scouts_guides_logout/');
	}
}
$_SESSION['timeout'] = time();
?>