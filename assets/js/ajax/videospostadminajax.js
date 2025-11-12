const form = document.getElementById('Form-video-admin'); // Replace 'Form-login' with the ID of your form
const progressStatus = document.getElementById('progress-status');
const From_response = document.getElementById('Form-response');
let progress_bar_parent = document.getElementById('progress_bar_parent');

form.addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(form);
    formData.append('additionalParam', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = '../actions/videosuploadbyadminauth.php';
    xhr.open('POST', url, true);

    // Upload progress event
    xhr.upload.addEventListener('progress', (event) => {
        if (event.lengthComputable) {
            progressStatus.style.display = "block";
            const percentComplete = (event.loaded / event.total) * 100;
            progressStatus.innerText = `${percentComplete.toFixed(2)}%`;
        }
    });
    disableform();
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                From_response.innerHTML = jsonResponse.message;
                From_response.classList.remove('alert-danger');
                From_response.classList.add('alert-success')
                progress_bar_parent.classList.remove('none')
                document.getElementById("Form-video-admin").reset();
                setTimeout(() => {
                    window.location = jsonResponse.url;
                }, 2000);
            } else if (jsonResponse.Error) {
                From_response.innerHTML = jsonResponse.message;
            }
            // Perform actions based on the response here
        } else {
            console.error('AJAX request failed');
        }
    };

    xhr.onerror = function () {
        From_response.innerHTML = "SomeThing Went Wrong Please Try Again Later!";
        console.error('Network error');
    };


    function disableform() {
        var elements = form.elements;
        for (i = 0; i < elements.length; i++) {
            elements[i].disabled = true;
        }
    }
    // Start the circular progress bar animation

    // Send the request with form data
    xhr.send(formData);
});

