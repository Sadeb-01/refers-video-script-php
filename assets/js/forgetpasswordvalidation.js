let submiterror = document.getElementById('Form-response');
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
// form validation
function formvalidation() {
    if (!emailvalidation()) {
        submiterror.innerHTML = 'All Fields Required !';
        return false;
    }
    submiterror.innerHTML = "Loading Please Wait ..."
    return true;
}