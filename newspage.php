<?php

// http://wewf-inform.ru/t/newspage.php?newsid=11
// страница новости
newspage();

function newspage() {
  global $sp;
  include 'setup.php';
  DB_conn();

  $sql = 'SELECT section.id AS sectionid, news.id AS newsid, section, newsdate, title, message, numimgnews, filextimgnews' . 
  ' FROM news, section WHERE section.id = sectionid AND news.id = ' . intval($_GET['newsid']); 
  
  error_reporting(0);
  mysqli_report(MYSQLI_REPORT_OFF);   

  $result = $sp['db']->query($sql);
  $row = $sp['db']->query($sql)->fetch_assoc();

  include 'blk_newspage.php';
  blk_newspage($row);
}



?>