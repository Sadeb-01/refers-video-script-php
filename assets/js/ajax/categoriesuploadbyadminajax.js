const form = document.getElementById('Form-categories'); // Replace 'Form-login' with the ID of your form
form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('Form-response');
    const formData = new FormData(form);
    formData.append('additionalParam', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = '../actions/categoriesuploadbyadminauth.php';
    xhr.open('POST', url, true);
    disableform();
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            enableform()
            if (jsonResponse.success) {
                From_response.innerHTML = jsonResponse.message;
                document.getElementById("Form-categories").reset();
                From_response.classList.remove('alert-danger');
                From_response.classList.add('alert-success')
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
        From_response.innerHTML = "Something Went Wrong Please Try Again Later!";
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
    // Send the request with form data
    xhr.send(formData);
});
