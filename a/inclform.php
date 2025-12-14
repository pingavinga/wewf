      <form method="post" action="aded.php" id="fsnd" name="fsnd" enctype="multipart/form-data">
          <br><label for="section">раздел</label><br>
          <select type="select" name="sectionid" id="sectionid" required autofocus onchange="chng()">
              <option></option>
              <option value="1">Тренды мировой экономики</option>
              <option value="2">Мировые финансы сегодня</option>
              <option value="3">Лидеры и эксперты: факты и мнения</option>
              <option value="4">Образование</option>
          </select>

          <br><br><label for="newsdate">дата новости</label>
          <input type="date" id="newsdate" name="newsdate" class="dtn" size="10" maxlength="10" value="" required onchange="chng()">

          <br><br><label for="title">заголовок новости</label>
          <input type="text" id="title" name="title" value="" required onchange="chng()">

          <br><br><label for="message">текст новости</label>
          <textarea name="message" id="message" rows="14" cols="50" required onchange="chng()"></textarea>

          <br><br><label for="fileimgnews">загрузка картинки новости</label>
          <input type="file" name="fileimgnews" id="fileimgnews" onchange="chng()">
          <br><label for="numimgnews">или использовать картинку №</label>
          <input type="text" id="numimgnews" class="nnws" name="numimgnews" size="4" value="" onchange="chng()">

          <br><br><input type="checkbox" id="newsvis" class="check" name="newsvis" checked onchange="chng()"> 
          <label for="newsvis">показывать на главной странице</label>

          <input type="hidden" name="newsid" id="newsid" value="0">

          <br><br>
          <button type="submit">Сохранить</button>

          <br><br>
      </form>
      <div class="clos">
      <button id="clos" onclick="clos()">Закрыть</button></div><br>

