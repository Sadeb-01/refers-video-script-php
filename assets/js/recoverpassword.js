let emailerror = document.getElementById('emailerror');
let formerror = document.getElementById('Form-response');
function emailvalidation(){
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


function formvalidation(){
    formerror.innerHTML = "Loading Please Wait ..."
    loader.style.display  = "block";
    if(!emailvalidation()){
        loader.style.display  = "none";
        formerror.innerHTML = "Fix Error To Submit";
        setTimeout(() => {
            // formerror.innerHTML = "";
        }, 2000);
        return false;
    }
}


const form_forget = document.getElementById('Form-forget-pass');
form_forget.addEventListener('keypress', function (e) {
    if (e.keyCode === 13) {
        e.preventDefault();
    }
});

