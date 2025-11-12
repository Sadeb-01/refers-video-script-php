let passworderror = document.getElementById('passworderror');
let confirmpasserror = document.getElementById('confirmpasserror');
let oldpassworderror = document.getElementById('oldpasserror');
let submiterror = document.getElementById('Form-response');
let loader = document.getElementById('loader');

function oldpasswordvalidation() {
    var oldpassword = document.getElementById('oldpasswordinput').value;

    if (oldpassword.length == 0) {
        oldpassworderror.innerHTML = 'Required !';
        return false;
    }

    if (oldpassword.length < 8) {
        oldpassworderror.innerHTML = 'Must 8 Digits';
        return false;
    }

    oldpassworderror.innerHTML = '<img src="assets/img/checked.png">';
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


function confirmpassvalidation(){
    var password = document.getElementById('passwordinput').value;
    var confrimpassword = document.getElementById('confirmpassinput').value;

    if (password.length == 0) {
        confirmpasserror.innerHTML = 'Password Required !';
        return false;
    }

    if(confrimpassword != password ){
        confirmpasserror.innerHTML = 'Password does not match';
        return false;
    }

    confirmpasserror.innerHTML  =  '<img src="assets/img/checked.png">';
    return true;
}


function formvalidation(){
    submiterror.innerHTML = "Loading Please Wait ..."
    loader.style.display = "block";
    if(!oldpasswordvalidation() || !passwordvalidation() || !confirmpassvalidation()){
        loader.style.display  = "none";
        submiterror.innerHTML = "Fix Error To Submit";
        setTimeout(() =>{
            // submiterror.innerHTML = "";
        }, 2000)
        return false;
    }
}
