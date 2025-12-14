<?php
include 'setup.php';

DB_conn();
$sql = 'SELECT * FROM news WHERE id = ' . intval($_GET['newsid']);
$row = $sp['db']->query($sql)->fetch_assoc();

// SHOW COLUMNS FROM news;
$data['id'] = $row['id'];
$data['sectionid'] = $row['sectionid'];
$data['newsdate'] = $row['newsdate'];
$data['title'] = $row['title'];
$data['message'] = $row['message'];
$data['filextimgnews'] = $row['filextimgnews'];
$data['numimgnews'] = $row['numimgnews'];
$data['newsvis'] = $row['newsvis'];

$data['img'] = '';
if( $row['filextimgnews'] ) {
  $data['img'] = '<img src="' . $sp['imgwww'] . $row['numimgnews'] . '.' . $row['filextimgnews'] . '" height="100%">';
}

$json_string = json_encode($data);
echo $json_string;
?>