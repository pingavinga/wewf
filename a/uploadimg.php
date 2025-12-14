<?php

function uploadImg() {
  global $sp;

  //phpinfo();

  // нет файла с картинкой и нет номера
  if( !$_FILES['fileimgnews']['tmp_name'] && !$_POST['numimgnews'] ) {
    $numimgnews = 0;
    $sp['extimg'] = 'jpg';
  } elseif( $_FILES['fileimgnews']['tmp_name'] ) {
    if( is_uploaded_file($_FILES['fileimgnews']['tmp_name']) ) {
      $numimgnews = $sp['newsid'];
      $uploadfile = $sp['imgfiles'] . renameFileToNum( $_FILES['fileimgnews']['name'], $numimgnews );
      move_uploaded_file($_FILES['fileimgnews']['tmp_name'], $uploadfile);
    } else {
      return 'Файл картинки не был загружен!';
    }
  } elseif( $_POST['numimgnews'] ) { // если был задан только номер
    $numimgnews = $_POST['numimgnews'];
    if( !getExtFilOnNum( $_POST['numimgnews'] ) ) return 'Нет картинки с таким номером!';
  }

	//error_reporting(1);
	//mysqli_report(MYSQLI_REPORT_ALL);   

  updNewsImg($numimgnews);

  return '';
}

function renameFileToNum($filename, $num) {
    global $sp;
    $file_parts = pathinfo($filename);
    $sp['extimg'] = $file_parts['extension'];
    return $num . '.' . $file_parts['extension'];
}

function getExtFilOnNum($num) {
  global $sp;
  if( !$numimgnews ) {
    $sp['extimg'] = 'jpg';
  } else {
    $sp['extimg'] = pathinfo(glob($sp['imgfiles'] . $num . '.*')[0])['extension'];
  }
  return ( $sp['extimg'] )?true:false;
}

function updNewsImg($numimgnews) {
  global $sp;

  //error_reporting(1);
  //mysqli_report(MYSQLI_REPORT_ALL);   
  $stmt = $sp['db']->prepare("UPDATE news SET filextimgnews=?, numimgnews=? WHERE id=?");
  if ( $stmt ) {
    if( $stmt->bind_param("sii", $sp['extimg'], $numimgnews, $sp['newsid']) ) {
      $stmt->execute(); 
    }
  }  
}

?>