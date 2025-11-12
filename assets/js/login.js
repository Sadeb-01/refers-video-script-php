let emailerror = document.getElementById('emailerror');
let passworderror = document.getElementById('passworderror');
let submiterror =  document.getElementById('Form-response');

function emailvalidation() {
    var email = document.getElementById('emailinput').value;

    if (email.length == 0) {
        emailerror.innerHTML = 'Required !';
        return false;
    }

    if (!email.match(/^[A-Za-z\._\-[0-9]*[@][A-Za-z]*[\.][a-z]{2,4}$/)) {
        emailerror.innerHTML = 'Invalid Email';
        return false;
    }

    emailerror.innerHTML = '<img src="assets/img/checked.png">';
    return true;
}



function passwordvalidation() {
    var password = document.getElementById('passwordinput').value;

    if (password.length == 0) {
        passworderror.innerHTML = 'Required !';
        return false;
    }

    if (password.length < 8) {
        passworderror.innerHTML = 'Must 8 Digits';
        return false;
    }

    passworderror.innerHTML = '<img src="assets/img/checked.png">';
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

