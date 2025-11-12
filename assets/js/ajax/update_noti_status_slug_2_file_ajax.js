document.addEventListener("DOMContentLoaded", function () {
  // Assuming you have a single element with the class "notification_icon"
  let notificationIcon = document.querySelector('#notification_btn');

  if (notificationIcon) {
    notificationIcon.addEventListener("click", function () {
      let userid = notificationIcon.getAttribute('data-id');
      // console.log('Clicked. UserID:', userid);

      // Prepare the data to be sent in the AJAX request
      let data = { userid: userid };
      let noti_num_rows = document.getElementById('num_rows');
      // Create an XMLHttpRequest object
      let xhr = new XMLHttpRequest();

      // Set up the request
      xhr.open('POST', '../../actions/notiauth.php', true);
      xhr.setRequestHeader('Content-Type', 'application/json');

      // Define the onload and onerror handlers
      xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
          // Handling the response
          let jsonResponse = JSON.parse(xhr.responseText);
          // console.log('AJAX request successful');
          // console.log('Response:', jsonResponse);

          if (jsonResponse.success) {
            if(noti_num_rows){
              noti_num_rows.innerHTML = "";
            }
          }
        } else {
          console.error('AJAX request failed');
        }
      };

      xhr.onerror = function () {
        console.error('Network error');
      };

      // Send the request with data
      xhr.send(JSON.stringify(data));
    });
  }
});
