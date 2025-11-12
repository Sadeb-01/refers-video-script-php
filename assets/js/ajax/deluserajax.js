let confirmActions = document.querySelectorAll('#confirmAction');

confirmActions.forEach(function (confirmAction) {
    confirmAction.addEventListener("click", function (e) {

        // let userid = e.target.getAttribute('data-id');
        // history.pushState({}, '', `?user_id=${userid}`);
        let userid = e.target.getAttribute('data-id');
        let from_response = document.getElementById('Form-response');
        let data = { userid: userid };
        let xhr = new XMLHttpRequest();
        let url = '../actions/userpageauth.php';
        console.log(data);
        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        from_response.innerHTML = "Loading Please Wait This May Take SomeTime!";
        xhr.onload = function () {
            if (xhr.status >= 200 && xhr.status < 300) {
                // Handling the response
                let jsonResponse = JSON.parse(xhr.responseText);
                // console.log('AJAX request successful');
                // console.log('Response:', jsonResponse);
                if(jsonResponse.success){
                    from_response.innerHTML = jsonResponse.message;
                    let tableelement = document.getElementById(`userid${userid}`)
                    tableelement.innerHTML = "";
                    console.log(tableelement)
                }
                else if(jsonResponse.error){
                    from_response.innerHTML = jsonResponse.message;
                }
                // Perform actions based on the response here
            } else {
                console.error('AJAX request failed');
            }
        };

        xhr.onerror = function () {
            from_response.innerHTML = "Something Went Wrong Please Try Again Later!";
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

