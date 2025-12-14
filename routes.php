<?php

routes();

function routes() {
  global $sp;
  if( isset( $_GET['newsid'] ) ) { 
    // только сама новость
    include 'newspage.php';
  } elseif( isset( $_GET['sectid'] ) ) { 
    // список новостей по определённому разделу
    include 'sectpage.php';
  } elseif( isset( $_GET['cont'] ) ) { // контакты
    include 'blk_contact.php';
  } else { // главная страница
    include 'headpage.php';
  }
}

?>
