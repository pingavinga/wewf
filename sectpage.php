<?php

// страница секции
sectpage();

function sectpage() {
  global $sp;
  include 'setup.php';
  DB_conn();

  $sql = 'SELECT section, section.id AS sectionid, news.id AS newsid, newsdate, title, numimgnews, filextimgnews' . 
  ' FROM news, section WHERE section.id = ' . intval($_GET['sectid']) .
  ' AND section.id = news.sectionid' .
  ' ORDER BY newsdate DESC, news.id DESC'; 

  error_reporting(0);
  mysqli_report(MYSQLI_REPORT_OFF);   

  $result = $sp['db']->query($sql);

  include 'blk_title_news.php';

  while($row = $result->fetch_assoc()) {
    blk_title_news($row);
  }
  blk_title_news(null);
}



?>