const form = document.getElementById('adsmanemnentform'); // Replace 'Form-login' with the ID of your form
form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('Form-response');
    const formData = new FormData(form);
    // Add 'blog_submit' parameter to the form data
    formData.append('addsajax', true);
    
    let xhr = new XMLHttpRequest();
    let url = '../actions/updateaddauth.php';
    xhr.open('POST', url, true);

    From_response.innerHTML = "Loading Please Wait This May Take Sometime!";

    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            console.log('AJAX request successful');
            console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                From_response.innerHTML = jsonResponse.message;
            } else if (jsonResponse.error) {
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

    // Send the request with form data
    xhr.send(formData);
});
