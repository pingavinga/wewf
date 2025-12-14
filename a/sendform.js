  var applicantForm
  var flchng = false;

  async function handleFormSubmit(event) {
    // Просим форму не отправлять данные самостоятельно
    event.preventDefault()
    console.log('Отправка!')
    console.log(Array.from(serializeForm(applicantForm).entries()))

    //toggleLoader()
    const data = serializeForm(event.target)

    //const { status, error } = 
    await sendData(data)        
  }

  function onError(error) {
    alert(error.message)
  }    

  window.onload = () => {
    applicantForm = document.getElementById('fsnd')
    applicantForm.addEventListener('submit', handleFormSubmit)
  };

  function serializeForm(formNode) {
    return new FormData(formNode)
  }

  async function sendData(data) {
    await fetch('aded.php', {
        method: 'POST',
        body: data,
    })
    .then(response => response.text())
    .then(data => setid(data))
  }

  function toggleLoader() {
    const loader = document.getElementById('loader')
    loader.classList.toggle('hidden')
  }

  //function onSuccess(formNode) {
  //}

  function setid(data) {
      const darr = data.split(';', 2)
      console.log(darr)
      if( darr[0] > 0 ) {
        document.getElementById('newsid').value = darr[0];
        getcont(darr[0]);
        pause();
        flchng = false;
      }
      if( darr[1] ) {
        errpop.style.display = "block";
        document.getElementById('errmsg').innerHTML = darr[1];
      }
  }

  function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
  }
  async function pause() {
    el = document.getElementById('okpop').style
    el.display = 'block';
    await sleep(1000);
    el.display = 'none';
  }

  function hidePopup() {
    errpop.style.display = 'none';
  }    

  async function getcont(newsid, flf) {
    await fetch('getnews.php?newsid=' + newsid, {
        method: 'GET',
    })
    .then(response => response.text())
    .then(data => setcont(data, flf))
  }

  function setcont(data, flf) {
    const jO = JSON.parse(data);
    document.getElementById('pv_newsdate').textContent = jO.newsdate;
    document.getElementById('pv_title').textContent = jO.title;
    if(jO.img) { 
      document.getElementById('pv_img').innerHTML = jO.img; 
    } else {
      document.getElementById('pv_img').innerHTML = '';
    }
    document.getElementById('pv_message').textContent = jO.message;
    if(flf) {
      document.getElementById('newsid').value = jO.id;
      document.getElementById('sectionid').value = jO.sectionid;
      document.getElementById('newsdate').value = jO.newsdate;
      document.getElementById('title').value = jO.title;
      document.getElementById('message').value = jO.message;
      document.getElementById('numimgnews').value = jO.numimgnews;
      document.getElementById('newsvis').checked = (jO.newsvis == 1)
    }
  }    
