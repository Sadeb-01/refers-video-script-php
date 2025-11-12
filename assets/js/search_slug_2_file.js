document.addEventListener('DOMContentLoaded', function (e) {
  let header_form = document.getElementById('search-form-mobile');
  // calling this function for sending request in search page 
  header_form.addEventListener('submit', submitForm)

  
  // submit form funciton 
  function submitForm(event) {
    event.preventDefault(); // Prevent the form from submitting normally

    // Get the value of the search input
    var searchQuery = document.getElementById("searchInput").value;

    // Construct the URL
    var url = "../../results/" + encodeURIComponent(searchQuery);

    // Navigate to the constructed URL
    window.location.href = url;
  }
});
