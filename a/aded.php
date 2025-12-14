<?php
  session_start();
  include 'setup.php';
  
  $str_err = '';

  $isAuth = false;
  if ( !empty($_SESSION['usv']) ) {
		$isAuth = true; // сессия авторизована
	} else $str_err = '<a href="index.php?notind" target="_blank" id="noa" onclick="hidePopup()">Для сохранения данных вам следует авторизоваться по этой ссылке!</a>'; // нет авторизации
  
  if( !$str_err ) {
    $isConnect = DB_conn();
    if( $isConnect ) {
      include 'datasave.php';
      $sp['newsid'] = dataSave();
    } else $str_err = 'В данный момент нет доступа к базе данных. Попробуйте сохранить данные чуть позднее.'; // БД в данный момент недоступна
  }

  if( !$str_err && $sp['newsid'] > 0 ) {
    include 'uploadimg.php';
    $str_err = uploadImg();
    if( $str_err ) $str_err = $str_err;
  }

  // возвращаем id, строку ошибки, если есть
  echo $sp['newsid'].';';
  if( !empty( $str_err ) ) echo $str_err;
?>