<?php

function blk_title_news($row) {
  static $sectionid = null;
  static $section;

  if( ($sectionid != null && $sectionid != $row['sectionid']) || is_null($row) ) {
    ?>
    </div><div class="news_show">
    <a class="news_show_link" href="index.php?sectid=<?php echo $sectionid;?>"><?php echo $section;?></a>
    </div>
  <?php 
    if( is_null($row) ) return;
  }

  if( $sectionid === null || ($sectionid != null && $sectionid != $row['sectionid']) ) {
    echo '<h1>'.$row['section'].'</h1><div class="list_end">';
    $sectionid = $row['sectionid'];
    $section = $row['section'];
  }

?>


    <div class="news-block">
      <div class="news-block__card">
        <a class="news-block__link" href="index.php?newsid=<?php echo $row['newsid'];?>"></a>
        <div class="news-block__marks"><span class="item__date"><?php echo DateTime::createFromFormat('Y-m-d', $row['newsdate'])->format('d.m.y');?></span></div>    
  
        <div class="news-block__img">
          <img src="img/news/<?php echo $row['numimgnews'].'.'.$row['filextimgnews'];?>" width=397 alt="<?php echo $row['title'];?>">
        </div> 
  
        <div class="news-block__body">
          <div class="news-block__title">
            <a href="index.php?newsid=<?php echo $row['newsid'];?>" title="<?php echo $row['title'];?>">
              <?php echo $row['title'];?>
            </a>
          </div>
        </div>
      </div>
    </div>

<?php


}





?>