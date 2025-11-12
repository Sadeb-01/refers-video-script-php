let passworderror = document.getElementById('passworderror');
let confirmpasserror = document.getElementById('confirmpasserror');
let loader = document.getElementById('loader');
let submiterror = document.getElementById('Form-response');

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

    if(password != confrimpassword ){
        confirmpasserror.innerHTML = 'Password does not match';
        return false;
    }

    confirmpasserror.innerHTML  =  '<img src="assets/img/checked.png">';
    return true;
}


function formvalidation(){
    submiterror.innerHTML = "Loading Please Wait ...";
    loader.style.display  = "block"; 
    if(!passwordvalidation() || !confirmpassvalidation()){
        loader.style.display = "none";
        submiterror.innerHTML = "Fix Error To Submit";
        setTimeout(() =>{
            // submiterror.innerHTML = "";
        }, 2000)
        return false;
    }
}