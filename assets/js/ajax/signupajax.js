const form = document.getElementById('Form-signup'); // Replace 'Form-login' with the ID of your form
form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission

    const From_response = document.getElementById('Form-response');
    const formData = new FormData(form);
    let nameerror = document.getElementById('nameerror');
    let lastnameerror = document.getElementById('lastnameerror');
    let emailerror = document.getElementById('emailerror');
    let passworderror = document.getElementById('passworderror');
    let loader = document.getElementById('loader');
    let confirmpasserror = document.getElementById('confirmpasserror');
    formData.append('isajax', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = 'actions/registerauth.php';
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
                    nameerror.innerHTML = "";
                    lastnameerror.innerHTML = "";
                    emailerror.innerHTML = "";
                    passworderror.innerHTML = "";
                    confirmpasserror.innerHTML = "";
                    loader.style.display = "none";
                    form.reset();
                    From_response.innerHTML = jsonResponse.message;
                }, 2000);
                setTimeout(() => {
                    From_response.innerHTML = "";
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
        From_response.innerHTML = "SomeThing Went Wrong Please Try Again Later!";
        console.error('Network error');
    };

    // Send the request with form data
    xhr.send(formData);
});
