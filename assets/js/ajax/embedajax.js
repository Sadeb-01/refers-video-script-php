document.addEventListener("DOMContentLoaded", function (e) {
    const form = document.getElementById('embedform'); // Replace 'Form-login' with the ID of your form
    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent the default form submission

        const formData = new FormData(form);
        // Add 'blog_submit' parameter to the form data
        formData.append('isajax', true);
        let response_data = document.getElementById('response_data');
        let video_title = document.getElementById('video_title');
        let video_description = document.getElementById('video_description');
        let preview_thumbnail = document.getElementById('preview_thumbnail');
        let form_response = document.getElementById('form-response');

        let xhr = new XMLHttpRequest();
        let url = '../actions/embedauth.php';
        xhr.open('POST', url, true);

        // here we disabled the form  
        disableform();
        form_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
        xhr.onload = function () {
            if (xhr.status >= 200 && xhr.status < 300) {
                // Handling the response
                let jsonResponse = JSON.parse(xhr.responseText);
                // let jsonResponse = xhr.responseText

                if (jsonResponse.success) {
                    console.log('AJAX request successful');
                    console.log('Response:', jsonResponse);
                    response_data.style.display = "block";
                    video_title.innerHTML = jsonResponse.video_title;
                    video_description.innerHTML = jsonResponse.video_desc;
                    preview_thumbnail.src = `../uploads/images/${jsonResponse.video_thumbnail}`;
                    form_response.innerHTML = jsonResponse.success;
                    form.reset();
                    enableform();
                }
                else if (jsonResponse.error) {
                    form_response.innerHTML = jsonResponse.error;
                    form.reset();
                    enableform();
                }


            } else {
                console.error('AJAX request failed');
            }
        };

        xhr.onerror = function () {
            form_response.innerHTML = "Something Went Wrong Please Try Again Later!";
            console.error('Network error');
        };

        // Send the request with form data
        xhr.send(formData);

        function disableform() {
            var elements = form.elements;
            for (var i = 0; i < elements.length; i++) {
                elements[i].disabled = true;
            }
        }

        function enableform() {
            var elements = form.elements;
            for (var i = 0; i < elements.length; i++) {
                elements[i].disabled = false;
            }
        }
    });

})
