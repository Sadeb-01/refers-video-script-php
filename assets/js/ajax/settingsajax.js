const form_setting = document.getElementById('update_website_info'); // Replace 'Form-login' with the ID of your form
form_setting.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('Form-response');
    const formData = new FormData(form_setting);
    formData.append('isajax', 'someValue');    
    let xhr = new XMLHttpRequest();
    let url = '../actions/settingsauth.php';
    xhr.open('POST', url, true);
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            console.log('AJAX request successful');
            console.log('Response:', jsonResponse);
            if (jsonResponse.message) {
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

    // Send the request with form data
    xhr.send(formData);
});
