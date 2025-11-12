let nameerror = document.getElementById('nameerror');
let lastnameerror = document.getElementById('lastnameerror');
let checkbox = document.getElementById('checkbox');
let emailerror = document.getElementById('emailerror');
let passworderror = document.getElementById('passworderror');
let confirmpasserror = document.getElementById('confirmpasserror');
let submiterror = document.getElementById('Form-response');
let loader = document.getElementById('loader');
function namevalidation() {
    var name = document.getElementById('nameinput').value;

    if (name.length == 0) {
        nameerror.innerHTML = 'Required !';
        return false;
    }
    if (name.length < 4) {
        nameerror.innerHTML = '4 Digits';
        return false;
    }

    nameerror.innerHTML = '<img src="assets/img/checked.png">';
    return true;
}



function lastnamevalidation() {
    var lastname = document.getElementById('lastnameinput').value;

    if (lastname.length == 0) {
        lastnameerror.innerHTML = 'Required !';
        return false;
    }

    if (lastname.length < 4) {
        lastnameerror.innerHTML = '4 digits';
        return false;
    }

    lastnameerror.innerHTML = '<img src="assets/img/checked.png">';
    return true;
}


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



function confirmpassvalidation() {
    var password = document.getElementById('passwordinput').value;
    var confrimpassword = document.getElementById('confirmpassinput').value;

    if (password.length == 0) {
        confirmpasserror.innerHTML = 'Password Required !';
        return false;
    }

    if (password != confrimpassword) {
        confirmpasserror.innerHTML = 'Password does not match';
        return false;
    }

    confirmpasserror.innerHTML = '<img src="assets/img/checked.png">';
    return true;
}



// form validation
function formvalidation() {
    loader.style.display  = "block";
    submiterror.innerHTML = "Loading Please Wait ..."
    if (!namevalidation() || !lastnamevalidation() || !emailvalidation() || !passwordvalidation() || !confirmpassvalidation()) {
        loader.style.display  = "none"; 
        submiterror.innerHTML = 'All Fields Required !';
        return false;
    }
    else if(!checkbox.checked){
        loader.style.display  = "none"; 
        submiterror.innerHTML = "You have to accept all the terms & conditions !";
        return false;
    }

}