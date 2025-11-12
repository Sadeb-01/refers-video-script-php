
let submiterror =  document.getElementById('Form-response');

function emailvalidation() {
    var email = document.getElementById('emailinput').value;

    if (email.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (!email.match(/^[A-Za-z\._\-[0-9]*[@][A-Za-z]*[\.][a-z]{2,4}$/)) {
        submiterror.innerHTML = 'Invalid Email';
        return false;
    }
    submiterror.innerHTML = 'Email Validation Done ...';
    return true;
}



function passwordvalidation() {
    var password = document.getElementById('passwordinput').value;

    if (password.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (password.length < 8) {
        submiterror.innerHTML = 'Must 8 Digits';
        return false;
    }
    submiterror.innerHTML = 'Password Validation Done ...';
    return true;
}


function formvalidation() {
    submiterror.innerHTML = "Loading Please Wait ...";  
    if (!emailvalidation() || !passwordvalidation()) {
        submiterror.innerHTML = 'All Fields Required !';
        setTimeout(() => {
            // submiterror.innerHTML = "";
        }, 2000);
        return false;
    }
}

document.getElementById("passwordinput").addEventListener("keydown", function(event) {
    // Check if the pressed key is "Enter"
    if (event.key === "Enter") {
        // Prevent the default form submission behavior
        event.preventDefault();

    }
});