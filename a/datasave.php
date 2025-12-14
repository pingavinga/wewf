<?php
function dataSave() {
  global $sp;

	//error_reporting(1);
	//mysqli_report(MYSQLI_REPORT_ALL);    

  if( empty($_POST['newsvis']) ) $_POST['newsvis'] = 0; else $_POST['newsvis'] = 1;

  if( isset($_POST['newsid']) && $_POST['newsid'] > 0 ) {
    $id = updNews();
  } else {
    $id = addNews();
  }

  return $id;
}

function updNews() {
  global $sp;
  $id = 0;
  $stmt = $sp['db']->prepare("UPDATE news SET sectionid=?,newsdate=?,title=?,message=?,newsvis=?,updated_at=? WHERE id=?");
  if ( $stmt ) {
    if( $stmt->bind_param("isssisi", $_POST['sectionid'], $_POST['newsdate'], $_POST['title'], $_POST['message'], $_POST['newsvis'], date('Y-m-d H:i:s'), $_POST['newsid']) ) {
      $stmt->execute(); 
      if( $stmt->error ) $id = 0; else $id = $_POST['newsid'];
    }
  }  
  return $id;
}

function addNews() {
  global $sp;
  $id = 0;
  $stmt = $sp['db']->prepare("INSERT INTO news (sectionid, newsdate, title, `message`, newsvis) VALUES (?, ?, ?, ?, ?)");
  if ( $stmt ) {
    if( $stmt->bind_param("isssi", $_POST['sectionid'], $_POST['newsdate'], $_POST['title'], $_POST['message'], $_POST['newsvis']) ) {
      $stmt->execute(); 
      if( !$stmt->error ) $id = $stmt->insert_id; 
    }
  }  
  return $id;
}

?>