let codeerror = document.getElementById('codeerror');
let submiterror = document.getElementById('Form-response');
let loader = document.getElementById('loader');
function codeverificaion(){
    var code = document.getElementById('codeinput').value;

    if (code.length == 0) {
        codeerror.innerHTML = 'Required !';
        return false;
    }
    if(code.match( /^[A-Za-z]+$/)){
        codeerror.innerHTML = 'Only Numbers';
        return false;
    }
    if(code.length < 6){
        codeerror.innerHTML = '6 Digits Required !';
        return false;
    }

    codeerror.innerHTML = '<img src="assets/img/checked.png">';
    return true;
}


function formvalidation(){
    submiterror.innerHTML = "Verifying code please wait ...";
    loader.style.display = "block";
    if(!codeverificaion()){
        loader.style.display = "none";
        submiterror.innerHTML = 'Fix Error To Submit';
        setTimeout(() => {
            // submiterror.innerHTML = "";
        }, 2000);
        return false;

    }
}

function resendbtnresponse(){
    submiterror.innerHTML = "Sending Email Please Wait ...";
    loader.style.display = "block";
}