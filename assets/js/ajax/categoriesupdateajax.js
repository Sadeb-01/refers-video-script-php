function handleFormSubmission(form) {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        let cat_id = e.target.getAttribute('data-id');
        const From_response = document.getElementById('Form-response');
        const formData = new FormData(form);
        formData.append('additionalParam', 'someValue');
        let xhr = new XMLHttpRequest();
        let url = '../actions/categorieeditauth.php';
        xhr.open('POST', url, true);

        From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";

        xhr.onload = function () {
            if (xhr.status >= 200 && xhr.status < 300) {
                let jsonResponse = JSON.parse(xhr.responseText);
                // console.log('AJAX request successful');
                // console.log('Response:', jsonResponse);
                if (jsonResponse.success) {
                    let tableelement = document.getElementById(`categorieid${cat_id}`)
                    tableelement.innerHTML = jsonResponse.data;
                    From_response.innerHTML = jsonResponse.message;
                } else if (jsonResponse.error) {
                    From_response.innerHTML = jsonResponse.message;
                }
            } else {
                console.error('AJAX request failed');
            }
        };

        xhr.onerror = function () {
            From_response.innerHTML = "Something Went Wrong Please Try Again Later!";
            console.error('Network error');
        };

        xhr.send(formData);
        let modal = document.querySelectorAll('.modal');
        if (modal) {
            $(modal).modal('hide');
        }
    });
}

// Example: Get all forms with class 'ajax-form' and attach the event listener
document.querySelectorAll('.ajax-form-categories').forEach(function (form) {
    handleFormSubmission(form);
});

