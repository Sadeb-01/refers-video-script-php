let submiterror = document.getElementById('Form-response');

function oldpasswordvalidation() {
    var oldpassword = document.getElementById('old_password').value;

    if (oldpassword.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (oldpassword.length < 8) {
        submiterror.innerHTML = 'Must 8 Digits';
        return false;
    }

    submiterror.innerHTML = 'Password Validatin Done ...';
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

    submiterror.innerHTML = 'Password Validatin Done ...';
    return true;
}


function confirmpassvalidation(){
    var password = document.getElementById('passwordinput').value;
    var confrimpassword = document.getElementById('confirmpassinput').value;

    if (password.length == 0) {
        submiterror.innerHTML = 'Password Required !';
        return false;
    }

    if(password != confrimpassword ){
        submiterror.innerHTML = 'Password does not match';
        return false;
    }

    submiterror.innerHTML  =  'Confirm Password Validatin Done ...';
    return true;
}


function formvalidation(){
    if(!passwordvalidation() || !confirmpassvalidation()){
        submiterror.innerHTML = "Invalid input !";
        return false;
    }
    submiterror.innerHTML = "Loading Please Wait ...";
    return true;
}