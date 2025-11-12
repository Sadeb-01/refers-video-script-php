const form = document.getElementById('Form-video');
const progressStatus = document.getElementById('progress-status');
const From_response = document.getElementById('Form-response');

form.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(form);
    formData.append('additionalParam', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = 'actions/postauth.php';
    xhr.open('POST', url, true);

    disableform();
    // Upload progress event
    xhr.upload.addEventListener('progress', (event) => {
        if (event.lengthComputable) {
            progressStatus.style.display = "block";
            const percentComplete = (event.loaded / event.total) * 100;
            progressStatus.innerText = `${percentComplete.toFixed(2)}%`;
        }
    });
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                From_response.innerHTML = jsonResponse.message;
                document.getElementById("Form-video").reset();
                setTimeout(() => {
                    window.location = jsonResponse.url;
                }, 2000);
            } else if (jsonResponse.Error) {
                enableform();
                From_response.innerHTML = jsonResponse.message;
            }
            // Perform actions based on the response here
        } else {
            console.error('AJAX request failed');
        }
    };

    xhr.onerror = function () {
        From_response.innerHTML = "Something Went Wrong Plesae Try Again Later!";
        console.error('Network error');
    };
    

    function disableform() {
        var elements = form.elements;
        for (i = 0; i < elements.length; i++) {
            elements[i].disabled = true;
        }
    }
    function enableform() {
        var elements = form.elements;
        for (i = 0; i < elements.length; i++) {
            elements[i].disabled = false;
        }
    }
    // Start the circular progress bar animation

    // Send the request with form data
    xhr.send(formData);
});
