<?php

function blk_newspage($row) {
  
?>
  
  <h1><?php echo $row['title']; ?></h1><div class="list_end">

    <div class="news-block news-block-msg">
      <div class="news-block__card">
        <div class="news-block__marks"><span class="item__date"><?php echo DateTime::createFromFormat('Y-m-d', $row['newsdate'])->format('d.m.y');?></span></div>    
  
        <div class="news-block__img">
          <img src="img/news/<?php echo $row['numimgnews'].'.'.$row['filextimgnews'];?>" width="397" alt="<?php echo $row['title']; ?>">
        </div> 
  
        <div class="news-block__body">
          <div class="news-block__title">
                          
            <?php echo $row['message']; ?>

          </div>
        </div>
      </div>
    </div>




    </div><div class="news_show">
    <a class="news_show_link" href="index.php?sectid=<?php echo $row['sectionid'];?>"><?php echo $row['section'];?></a>
    </div>
  


<?php

}

?>