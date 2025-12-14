<!DOCTYPE html>
<html lang="ru">
<head>

<style>
/* <link rel="stylesheet" type="text/css" href="css/style.css"> */

html,body,#head_container {margin:0;padding:0;border:0;outline:0;vertical-align:baseline;background:transparent;font-family:Arial,Helvetica,sans-serif;font-size:1em}

h1 {font-family: Arial,Helvetica,sans-serif; font-size:xx-large; text-align: center;}

.head_container {
    height:90px; 
    border-bottom: solid 3px rgb(253, 2, 2);
    font-family: sans-serif; 
    font-size: 1em;
    display:flex; 
    position: -webkit-sticky; 
    position: sticky; 
    top: 0;
    direction: ltr;
    background-color: #fdc570;
    z-index: 10000;
}

.hcd1 {
    display: flex;
    flex-basis: 170px; 
    flex-direction: row;
    /* border: dotted 1px rgb(96, 139, 168); */
    justify-content: center;
    align-items: center;
}

.hcd2 {
  display: flex;
  flex: auto; 
  /* border: dotted 1px rgb(168, 128, 96); */
  align-items: center;
  padding: 20px;
  font-size: x-large;
  font-weight: bold;
  font-family: sans-serif;
  color: rgb(253, 2, 2);
}

.hcd3 {
  display: flex;
  flex-basis: 150px; 
  /* border: dotted 1px rgb(10, 148, 240); */
  justify-content: center;
  align-items: center;
}

/* меню */

.dropdown-content {
  display: none;  
  position: absolute; 
  top: 15px;
  right: 15px;
  background-color: #fdc570;
  min-width: max-content;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 10000;

  transition-delay: 1s;
  transition: opacity 0.5s ease, transform 0.5s ease;
}

.dropdown-content a {
  color: rgb(173, 2, 2);
  padding: 12px 16px;
  display: block;
}

.dropdown-content a:hover {
  background-color: rgb(253, 2, 2);
  color:rgb(250, 248, 248)
}

/* hover для сенсорных устройств */
@media (hover: hover) or (pointer: fine) {
  .hcd3:hover .dropdown-content {
    display: block;
  }
}

.list_end {
  justify-content: space-evenly;
}

.list_end
{
  display:-webkit-box;display:-ms-flexbox;
  display:flex;
  -ms-flex-wrap:wrap;
  flex-wrap:wrap
}

.news-block
{
  border:1px solid #FE9900;
  margin:0 0 30px 0;
  -webkit-transition:-webkit-box-shadow 0.2s;
  transition:-webkit-box-shadow 0.2s;
  transition:box-shadow 0.2s;
  transition:box-shadow 0.2s, -webkit-box-shadow 0.2s
}
.news-block {-webkit-box-flex:0;-ms-flex:0 1 396px;flex:0 1 396px}
.news-block {margin-right:16px;margin-left:16px}
.news-block:hover{
  -webkit-box-shadow:0 2px 15px 2px rgba(202,202,202,.9);
  box-shadow:0 2px 15px 2px rgba(202,202,202,.9)
}
.news-block:hover .news-block__now{color:#db0000}

.news-block__card {
  display:-webkit-box;
  display:-ms-flexbox;
  display:flex;
  -webkit-box-orient:vertical;
  -webkit-box-direction:normal;
  -ms-flex-direction:column;
  flex-direction:column;
  width:100%;
  height:100%;
  position:relative;
  z-index: 1;
}
  
.news-block__link{position:absolute;top:0;left:0;width:100%;height:100%}.news-block__img{margin-bottom:15px}.news-block__img{line-height:0}
.news-block__body{padding:0 15px 20px 15px;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column;-webkit-box-flex:1;-ms-flex:1 1 auto;flex:1 1 auto}
.news-block__title
{
  -webkit-box-flex:1;
  -ms-flex:1 1 auto;
  flex:1 1 auto;
  margin-bottom:25px;
}

.news-block__title a {
  text-decoration: none;
  font-weight:500;
  color:#000;
  font-size: 1.35rem;
}

.news-block__marks{position:absolute;top:0;display:-webkit-box;display:-ms-flexbox;display:flex}

.item__date{color:#fff;padding:13px 20px;background:#FE9900}

.news_show{margin-bottom:30px}

.news_show_link{display:block;margin:0 auto;width:100%;padding:20px 0;text-align:center;border-radius:30px;
font-weight:600;-webkit-transition:all 0.2s;transition:all 0.2s;color:#fff;
width:395px;background:#C00}


.exmpl {
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
}
.exmpl img {
  height: 100%;
  width: auto;
}

.logoi {
  height: 70px;
  width: auto;
}

.dropbtn {
  height: 40px;
  width: auto;
}

@media (min-resolution: 2dppx) {
  .h1, html, body {
    font-size: 1.5rem;
  }

  .logoi {
    height: 100px;
    width: auto;
  }  

  .dropbtn {
    height: 60px;
    width: auto;
  }

  .head_container {
    height:120px;   
  }

  .hcd2 {
    font-size: 1.5rem;
  }  
  
  .news_show_link{width:820px}

  .news-block-msg {-webkit-box-flex:0;-ms-flex:0 1 820px;flex:0 1 820px}
}




</style>

<script>
var flm
function menushow() {
  flm = true;
  el = document.getElementById('dropdown-content').style;
  el.display = "block";
  //el.pointerEvents = 'auto';
}
function menuclose() {
  if(flm) { flm = false; return;}
  
  if( document.getElementById('dropdown-content').style.display === 'block' ) {
    document.getElementById('dropdown-content').style.display = "none";
  }
}
</script>



	<meta charset="utf-8">
	<title>Мировая экономика и мировые финансы</title>
	<meta name="description" content="Мировая экономика и мировые финансы - информационный ресурс">
	<link rel="canonical" href="http://www.wewf-inform.ru/">
	<meta property="og:title" content="Мировая экономика и мировые финансы">
	<meta name="mrc__share_title" content="Мировая экономика и мировые финансы">
	<meta property="og:type" content="article">
	<meta name="twitter:card" content="summary">
	<meta name="twitter:title" content="Мировая экономика и мировые финансы">
	<meta property="og:url" content="http://www.wewf-inform.ru">
	<meta name="twitter:url" content="http://www.wewf-inform.ru">
	<meta property="og:site_name" content="wewf-inform.ru">
	<meta property="og:locale" content="ru_RU">
	<meta property="og:description" content="Мировая экономика и мировые финансы - информационный ресурс">
	<meta name="mrc__share_description" content="Мировая экономика и мировые финансы - информационный ресурс">
	<meta name="twitter:description" content="Мировая экономика и мировые финансы - информационный ресурс">
  
	<link rel="icon" type="image/png" href="img/favicon-96x96.png" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="img/favicon.svg" />
	<link rel="shortcut icon" href="img/favicon.ico" />
	<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png" />
	<link rel="manifest" href="img/site.webmanifest" />

</head>

<body onclick="menuclose()">
	<header class="head_container">
    <div class="hcd1"><a href="http://www.wewf-inform.ru"><img src="img/wewf.png" class="logoi" alt="wewf-inform.ru - Мировая экономика и мировые финансы"></a></div>
    <div class="hcd2">Мировая экономика и мировые финансы</div>
    <div class="hcd3">
      <img class="dropbtn" src="img/sandwich.png" alt="навигация" onclick="menushow()">
      <div class="dropdown-content" id="dropdown-content">
        <a href="index.php">Главная страница</a>
        <a href="index.php?sectid=1">Тренды мировой экономики</a>
        <a href="index.php?sectid=2">Мировые финансы сегодня</a>
        <a href="index.php?sectid=3">Лидеры и эксперты: факты и мнения</a>
        <a href="index.php?sectid=4">Образование</a>
        <a href="index.php?cont">Контакты</a>
      </div>
    </div>

  </header>

  <?php
    include 'setup.php';
    include 'routes.php';
  ?>

</body></html>