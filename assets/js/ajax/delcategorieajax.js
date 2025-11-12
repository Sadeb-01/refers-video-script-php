let confirmActions = document.querySelectorAll('#confirmAction');

confirmActions.forEach(function (confirmAction) {
    confirmAction.addEventListener("click", function (e) {

        // let userid = e.target.getAttribute('data-id');
        // history.pushState({}, '', `?user_id=${userid}`);
        let catid = e.target.getAttribute('data-id');
        let data = { catid: catid };
        let Form_response = document.getElementById('Form-response');
        let xhr = new XMLHttpRequest();
        let url = '../actions/categoriedeleteauth.php';
        console.log(data);
        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        Form_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
        xhr.onload = function () {
            if (xhr.status >= 200 && xhr.status < 300) {
                // Handling the response
                let jsonResponse = JSON.parse(xhr.responseText);
                // console.log('AJAX request successful');
                // console.log('Response:', jsonResponse);
                if (jsonResponse.success) {
                    Form_response.innerHTML = jsonResponse.message;
                    let videoparentelement = document.getElementById(`categorieid${catid}`)
                    videoparentelement.innerHTML = "";
                    // console.log(videoparentelement)
                }
                else if (jsonResponse.error) {
                    Form_response.innerHTML = jsonResponse.message;
                }
                // Perform actions based on the response here
            } else {
                console.error('AJAX request failed');
            }
        };

        xhr.onerror = function () {
            Form_response.innerHTML = "Something Went Wrong Please Try Again Later!";
            console.error('Network error');
        };

        // Send the request with data
        xhr.send(JSON.stringify(data));

        let modal = document.querySelectorAll('.modal');
        if (modal) {
            $(modal).modal('hide');
        }

    });
});

