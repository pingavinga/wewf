<!DOCTYPE html>
<html lang="ru">
<head>

<link rel="stylesheet" type="text/css" href="style.css">
<meta charset="utf-8">

<script>

<?php
/* <script src="sendform.js"></script> */
  include "sendform.js";
?>

function e(newsid) {
  document.getElementById('fsnd').reset();
  document.getElementById('newsid').value = 0
  document.getElementById('sectionid').value = 0;

  document.getElementById('pv_newsdate').textContent = '';
  document.getElementById('pv_title').textContent = '';
  document.getElementById('pv_img').innerHTML = '';
  document.getElementById('pv_message').textContent = '';

  if(newsid > 0) {
    getcont(newsid, 1);
  }
  document.getElementById('frm').style.visibility = "visible";
}

function clos() {
  if(flchng) {
    const userAnsv = confirm("На форме имеются изменения. \r\nЗакрыть окно без сохранения?");
    if( !userAnsv ) return;
  }
  document.getElementById('frm').style.visibility = "hidden";
}

async function nfind() {
  qw = 'listnews.php?';
  sectionid = document.getElementById('findsection').value;
  if( sectionid > 0 ) {qw = qw + 'sectionid=' + sectionid + '&';}
  newsvis = document.getElementById('newsvis').value;
  if( newsvis !== 'all' ) {
    qw = qw + 'newsvis=' + newsvis;
  }
  await fetch(qw, {
      method: 'GET',
  })
  .then(response => response.text())
  .then(data => setlistnews(data))
}
function setlistnews(data) {
  document.getElementById('lft_bott').innerHTML = data;
}

function si(numimgnews) {
  document.getElementById('numimgnews').value = numimgnews;
}

function chng() {
  flchng = true;
}


</script>


</head>

<body>


  <div class="container">
    
    <div class="lft_top" id="lft_top">
      <div class="top1">
        <form method="post" action="">
          <legend>новости</legend>
          <select type="select" name="findsection" id="findsection">
            <option value="0">все разделы</option>
            <option value="1">Тренды мировой экономики</option>
            <option value="2">Мировые финансы сегодня</option>
            <option value="3">Лидеры и эксперты: факты и мнения</option>
            <option value="4">Образование</option>
          </select>
          <select type="select" name="newsvis" id="newsvis">
            <option value="all"></option>
            <option value="vis">Видимые</option>
            <option value="hid">Невидимые</option>
            <option value="f10">Последние 10</option>
          </select>
          <br>
          <input type="button" name="newsfind" value="Выбрать" onclick="nfind()">
        </form>
      </div>	
      <div class="top11">
        <a href="#2" id="cedit" onclick="e(0)">Добавить новость</a>
      </div>	
      <div class="top2">
        <a href="index.php?exit" id="cexit" onclick="cexit()">Завершить работу</a>
      </div>	
    </div>

    <div class="lft_bott" id="lft_bott">
      <?php include 'listnews.php';?>
    </div>

  </div>    

  <div class="cfrm" id="frm">
    <div id="errpop">
        <h3>ВНИМАНИЕ!</h3>
        <div><h id="errmsg"></h></div>
        <br><br>
        <button onclick="hidePopup()" id="errok">Закрыть окно</button>
    </div>
    <div id="okpop">
        <h3>Записано</h3>
    </div>
    <div class="lftfrm" id="lftfrm">
      <?php include 'inclform.php' ?>
    </div>
    <div class="listimg">
        <?php include 'listimg.php';?>
    </div>
      <div class="rgtfrm">
        <div id="pv_newsdate"></div>
        <div id="pv_title"></div>
        <div id="pv_img"></div>
        <div id="pv_message"></div>
      </div>
  </div>

</body>