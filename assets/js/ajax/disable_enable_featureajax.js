const disableenableform = document.getElementById('disable_enable_feature_form'); // Replace 'Form-login' with the ID of your form
disableenableform.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('response');
    const formData = new FormData(disableenableform);
    formData.append('additionalParam', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = '../actions/disablefeatureauth.php';
    xhr.open('POST', url, true);
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            let btnstatus = document.getElementById('btnstatus');
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                From_response.innerHTML = jsonResponse.message;
                btnstatus.innerHTML = jsonResponse.status_data;
            } else if (jsonResponse.error) {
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

    // Send the request with form data
    xhr.send(formData);
});
