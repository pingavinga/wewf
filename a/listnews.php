<?php    
include 'setup.php';

//error_reporting(1);
//mysqli_report(MYSQLI_REPORT_ALL);   

DB_conn();
if(isset( $_GET['sectionid'] )) {
  $sql = ' WHERE sectionid = ' . intval($_GET['sectionid']); 
} 

if(isset( $_GET['newsvis'] )) {
  if( ($_GET['newsvis'] === 'vis') || ($_GET['newsvis'] === 'hid') ) {
    $sql = $sql . (( !$sql )?' WHERE ':' AND ');
    $sql = $sql . ' newsvis = ' . (( $_GET['newsvis'] === 'vis' )?1:0);
  }
} 
$sql = 'SELECT id, newsdate, title FROM news' . $sql . ' ORDER BY newsdate, id DESC';
if(isset( $_GET['newsvis'] ) && $_GET['newsvis'] === 'f10' ) {
    $sql = $sql . ' LIMIT 10';
}
$result = $sp['db']->query($sql);

while($row = $result->fetch_assoc()) {
  echo '        <a href="#1" id="'.$row['id'].'" onclick="e('.$row['id'].')">';
  echo DateTime::createFromFormat('Y-m-d', $row['newsdate'])->format('d.m.y').' '.$row['title'].'</a><br>';
}
?>