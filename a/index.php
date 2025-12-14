<?php
	session_start();

  include 'setup.php';

	if( isset( $_REQUEST['exit'] ) ) {
		session_destroy();
		include 'auth.php';
	} elseif( isset( $_REQUEST['PHPSESSID'] ) && !empty( $_SESSION['usv'] ) ) {
		include 'edtnews.php';		
		// отправка из формы регистрации
	} elseif( isset($_POST['regsend']) ) {
		//echo( '-->'.$_POST['send'].'|<br>' );
		if( isset( $sp['usv'][$_POST['login']] ) && md5($_POST['password']) === $sp['usv'][$_POST['login']] ) {
			session_destroy();
			ini_set('session.use_strict_mode', 0);
			session_id( session_create_id('wewf-') );
			session_start();
			$_SESSION['usv'] = $_POST['login'];

			if( !empty( $_REQUEST['notind'] ) ) {
				// если только регистрация
				echo '<script>window.close()</script>';
				exit(0);
			} else include 'edtnews.php';
		} else {
      $err_msg = 'Неправиильный логин и/или пароль!';
      include 'auth.php';
		}
	} else {
		$_POST['login'] = '';
		$_POST['password'] = '';
		$err_msg = '';
		include 'auth.php';
	}

/*
	echo( md5('Koni-Poni33').'<br>';
	echo(md5('Tigra#Gnav77')).'<br>';
	echo(md5('PopuGai+88')).'<br>';
	echo(md5('Kon-Vpa22')).'<br>';
*/
?>