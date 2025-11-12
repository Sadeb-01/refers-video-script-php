let submiterror = document.getElementById('Form-response');
function codeverificaion(){
    var code = document.getElementById('codeinput').value;

    if (code.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }
    if(code.match( /^[A-Za-z]+$/)){
        submiterror.innerHTML = 'Only Numbers';
        return false;
    }
    if(code.length < 6){
        submiterror.innerHTML = '6 Digits Required !';
        return false;
    }

    submiterror.innerHTML = 'Press button to verify code ...';
    return true;
}


function formvalidation(){
    if(!codeverificaion()){
        submiterror.innerHTML = 'Please Enter Valid Code';
        return false;
    }
    submiterror.innerHTML = "Verifying code please wait ...";
    return true;
}