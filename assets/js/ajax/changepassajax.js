const form = document.getElementById('Change-password-form'); // Replace 'Form-login' with the ID of your form
form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('Form-response');
    const formData = new FormData(form);
    let loader = document.getElementById('loader');
    formData.append('isajax', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = 'actions/changepasswordauth.php';
    xhr.open('POST', url, true);
    disableform();
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                loader.style.display = "block";
                setTimeout(() => {
                    loader.style.display = "none";
                    From_response.innerHTML = jsonResponse.message;
                }, 2000);
                setTimeout(() => {
                    window.location = jsonResponse.url;
                }, 5000);
            } else if (jsonResponse.error) {
                enableform();
                loader.style.display = "none";
                From_response.innerHTML = jsonResponse.message;
            }
            // Perform actions based on the response here
        } else {
            console.error('AJAX request failed');
        }
    };


    function enableform() {
        var elements = form.elements;
        for (i = 0; i < elements.length; i++) {
            elements[i].disabled = false;
        }
    }
    function disableform() {
        var elements = form.elements;
        for (i = 0; i < elements.length; i++) {
            elements[i].disabled = true;
        }
    }

    xhr.onerror = function () {
        From_response.innerHTML = "Something Went Wrong Plesae Try Again Later!";
        console.error('Network error');
    };

    // Send the request with form data
    xhr.send(formData);
});
