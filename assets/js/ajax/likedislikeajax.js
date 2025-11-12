const likeButton = document.getElementById('like-button');
const dislikeButton = document.getElementById('dislike-button');
const videoid = document.getElementById('videoid').getAttribute('data_id');
if(likeButton){
    likeButton.addEventListener('click', function (e) {
        // calling this function for like action 
        updateActtion(videoid, "like");
    });
}

if(dislikeButton){
    dislikeButton.addEventListener('click', function (e) {
        // calling this function for like action 
        updateActtion(videoid, "dislike");
    });
    
}
function updateActtion(videoid, action) {
    // let userid = e.target.getAttribute('data-id');
    // history.pushState({}, '', `?user_id=${userid}`);
    action = action;
    videoid = videoid;
    let data = { action : action, videoid : videoid};
    let xhr = new XMLHttpRequest();
    let url = '../../actions/likedislikeauth.php';
    // console.log(data);
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
            // Handling the response
            let jsonResponse = JSON.parse(xhr.responseText);
            // console.log('AJAX request successful');
            // console.log('Response:', jsonResponse);
            if (jsonResponse.success) {
                console.log('AJAX request successful success response');
            }
            else if(jsonResponse.Error_location){
                window.location = jsonResponse.url;
            }
            // Perform actions based on the response here
        } else {
            console.error('AJAX request failed');
        }
    };

    xhr.onerror = function () {
        console.error('Network error');
    };

    // Send the request with data
    xhr.send(JSON.stringify(data));

}

