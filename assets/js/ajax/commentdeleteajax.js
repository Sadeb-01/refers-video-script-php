let toastBox = document.getElementById('toast-box');
let confirmActions = document.querySelectorAll('.confirmAction');
const From_response = document.getElementById('Comment_form_response');
let currentToast = null; // Variable to hold the current toast

confirmActions.forEach(function (confirmAction) {
    confirmAction.addEventListener('click', function (e) {
        if (currentToast) {
            currentToast.remove(); // Remove the current toast if it exists
        }
        let response = document.getElementById('Comment_form_response');
        let commentid = e.target.getAttribute('data-id');
        let toast = document.createElement('div');
        let successMessage = 'Do you want to delete the video ?' 
        + '<button class="btn-design secondaciton" id="confirm-btn">'
        + '<img src="../../assets/img/tick.png" class="secondaciton" id="secondbtn-aciton">Yes ?</button>';

        toast.classList.add('toast');
        toast.innerHTML = successMessage;
        toastBox.appendChild(toast); // Assuming toastBox is defined somewhere
        currentToast = toast; // Set the new toast as the current toast

        if (commentid) {
            let confirmbtn = document.getElementById('confirm-btn');
            confirmbtn.setAttribute('data-id', commentid);
            let secondbtn_aciton = document.getElementById('secondbtn-aciton');
            secondbtn_aciton.setAttribute('data-id', commentid);
        }

        let confirmActionss = document.querySelectorAll('.secondaciton');

        confirmActionss.forEach(function (confirmAction) {
            confirmAction.addEventListener("click", function (e) {
                console.log("nothing")
                toast.remove();
                let commentid = e.target.getAttribute('data-id');
                console.log(commentid)
                let data = { commentid: commentid };
                let xhr = new XMLHttpRequest();
                let url = '../../actions/delelecommentauth.php';
                console.log(data);
                xhr.open('POST', url, true);
                xhr.setRequestHeader('Content-Type', 'application/json');
                From_response.innerHTML = "Loading Please Wait This May Take SomeTime!";

                xhr.onload = function () {                 
                    if (xhr.status >= 200 && xhr.status < 300) {
                        let jsonResponse = JSON.parse(xhr.responseText);
                        if (jsonResponse.success) {
                            response.innerHTML = jsonResponse.message;
                            let videoparentelement = document.getElementById(`commentid${commentid}`)
                            videoparentelement.innerHTML = "";
                            console.log(videoparentelement)
                        }
                        else if(jsonResponse.error){
                            response.innerHTML = jsonResponse.message;
                        }
                    } else {
                        // console.error('AJAX request failed');
                    }
                };

                xhr.onerror = function () {
                    From_response.innerHTML = "Something Went Wrong Please Try Again Later!";
                    console.error('Network error');
                };

                xhr.send(JSON.stringify(data));

            })
        });

        setTimeout(() => {
            toast.remove(); // Remove the toast after 6000 milliseconds (6 seconds)
            currentToast = null; // Reset the currentToast variable after removing the toast
        }, 6000);
    });
});
