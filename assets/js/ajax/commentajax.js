const form = document.getElementById('comment_form'); // Replace 'Form-login' with the ID of your form
form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission
    const From_response = document.getElementById('Comment_form_response');
    const first_comment = document.getElementById('first_comment');
    const alert_container = document.getElementById('alert_container');
    let comment_form_button = document.getElementById('comment-form-button');


    From_response.innerHTML = "Loading Please Wait This May Take Some Time!";
    comment_form_button.disabled = true;


    const formData = new FormData(form);
    formData.append('additionalParam', 'someValue');
    let xhr = new XMLHttpRequest();
    let url = '../../actions/commentauth.php';
    xhr.open('POST', url, true);
    From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            comment_form_button.disabled = false;
           
            if (jsonResponse.success) {
                From_response.innerHTML = jsonResponse.message;
                form.reset();
                // here we are creating a div for latest comment 
                latestcommentbox = document.createElement('div');
                latestcommentbox.innerHTML = jsonResponse.data;
                // here we are apending data on latest comment container 
                first_comment.appendChild( latestcommentbox );
                // we are hiding alret container if someone add comment
                if(alert_container){
                    alert_container.style.display = "none";
                }
                // this condition if for json error 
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

    // Send the request with form data
    xhr.send(formData);
});
