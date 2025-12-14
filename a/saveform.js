    var applicantForm

    async function handleFormSubmit(event) {
        // Просим форму не отправлять данные самостоятельно
        event.preventDefault()
        console.log('Отправка!')
        console.log(Array.from(serializeForm(applicantForm).entries()))

        //toggleLoader()
        const data = serializeForm(event.target)
        //const { status, error } = 
        await sendData(data)        
        //toggleLoader()
    /*
        if (status === 200) {
            onSuccess(event.target)
        } else {
            onError(error)
        } */
    }

    function onError(error) {
        alert(error.message)
    }    

    window.onload = () => {
        applicantForm = document.getElementById('mars-once')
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
        
        //.then(data => console.log(data));
    }

    function toggleLoader() {
        const loader = document.getElementById('loader')
        loader.classList.toggle('hidden')
    }

    function onSuccess(formNode) {
        alert('Ваша заявка отправлена!')
        //formNode.classList.toggle('hidden')
    }

    function setid(data) {
        console.log(data)
        document.getElementById('nid').value = data
    }

