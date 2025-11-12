let submiterror = document.getElementById('Form-response');
function namevalidation() {
    var name = document.getElementById('nameinput').value;

    if (name.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }
    if (name.length < 4) {
        submiterror.innerHTML = '4 Digits';
        return false;
    }

    submiterror.innerHTML = 'First Name validation Done ...';
    return true;
}



function lastnamevalidation() {
    var lastname = document.getElementById('lastnameinput').value;

    if (lastname.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (lastname.length < 4) {
        submiterror.innerHTML = '4 digits';
        return false;
    }

    submiterror.innerHTML = 'Last Name validation Done ...';
    return true;
}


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

    submiterror.innerHTML = 'Email validation Done ...';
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

    submiterror.innerHTML = 'Password validation Done ...';
    return true;
}



function confirmpassvalidation() {
    var password = document.getElementById('passwordinput').value;
    var confrimpassword = document.getElementById('confirmpassinput').value;

    if (password.length == 0) {
        submiterror.innerHTML = 'Password Required !';
        return false;
    }

    if (password != confrimpassword) {
        submiterror.innerHTML = 'Password does not match';
        return false;
    }

    submiterror.innerHTML = 'Confirm Password validation Done ...';
    return true;
}



// form validation
function formvalidation() {
    submiterror.innerHTML = "Loading Please Wait ..."
    if (!namevalidation() || !lastnamevalidation() || !emailvalidation() || !passwordvalidation() || !confirmpassvalidation()) {
        loader.style.display  = "none"; 
        submiterror.innerHTML = 'All Fields Required !';
        return false;
    }
}