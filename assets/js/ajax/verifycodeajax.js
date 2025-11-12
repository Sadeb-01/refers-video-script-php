const form = document.getElementById('Form-code-verify'); // Replace 'Form-login' with the ID of your form
form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('Form-response');
    const formData = new FormData(form);
    let loader = document.getElementById('loader');
    formData.append('isajax', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = 'actions/codeverififationauth.php';
    xhr.open('POST', url, true);
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                setTimeout(() => {
                    From_response.innerHTML = jsonResponse.message;
                }, 2000);
                setTimeout(() => {
                    window.location = jsonResponse.url;
                }, 5000);
            } else if (jsonResponse.error) {
                setTimeout(() => {
                    loader.style.display = "none";
                    From_response.innerHTML = jsonResponse.message;
                }, 2000)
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

    // Send the request with form data
    xhr.send(formData);
});

const secondform = document.getElementById('Form-forget-pass'); // Replace 'Form-login' with the ID of your form
secondform.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('Form-response');
    const formData = new FormData(secondform);
    let loader = document.getElementById("loader");
    formData.append('isajax', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = 'actions/recoverpassauth.php';
    xhr.open('POST', url, true);

    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                From_response.innerHTML = jsonResponse.message;
                setTimeout(() => {
                    loader.style.display = "none";
                    form.reset();
                    window.location = jsonResponse.url;
                }, 5000);
            } else if (jsonResponse.error) {
                loader.style.display = "none";
                From_response.innerHTML = jsonResponse.message;
            }
            // Perform actions based on the response here
        } else {
            console.error('AJAX request failed');
        }
    };

    xhr.onerror = function () {
        console.error('Network error');
    };

    // Send the request with form data
    xhr.send(formData);
});
