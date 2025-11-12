let submiterror = document.getElementById('Form-response')
// main heading validation 
function main_heading_validation() {
    var name = document.getElementById('main_heading').value;

    if (name.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }
    if (name.length < 8) {
        submiterror.innerHTML = '8 Digits Required';
        return false;
    }
    if (name.length > 40) {
        submiterror.innerHTML = '22 Digits only';
        return false;
    }

    submiterror.innerHTML = 'Main heading validation Done ...';
    return true;
}


// mini heading validation 
function mini_heading_validation() {
    var lastname = document.getElementById('mini_heading').value;

    if (lastname.length == 0) {
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (lastname.length < 25) {
        submiterror.innerHTML = '30 digits Required';
        return false;
    }
    if (lastname.length > 60) {
        submiterror.innerHTML = '40 digits Only';
        return false;
    }

    submiterror.innerHTML = 'Mini Heading validation Done ...';
    return true;
}

// heading desc valiation 
function heading_desc_validation() {
    var title = document.getElementById('heading_desc').value;

    var Required = 250
    var left = Required - title.length
    const maxWordCount = 300;

    if (title.length > maxWordCount) {
        // Display an error message or perform actions for exceeding the word limit
        submiterror.style.color = "red";
        submiterror.innerHTML = 'Input exceeds ' +  Required +  ' words !';
        return false;
    }
    if (title.length == 0) {
        submiterror.style.color = "red";
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (left > 0) {
        submiterror.style.color = "red";
        submiterror.innerHTML = left + " Title more chracters left"
        return false;
    }

    submiterror.style.color = "red";
    submiterror.innerHTML = "Heading Desc Validation Done ...";
    return true;
}
// main text validation 
function main_text_validation() {
    var Desciption = document.getElementById('main_text').value;

    var Required = 400
    var left = Required - Desciption.length
    const maxWordCount = 1600;

    if (Desciption.length > maxWordCount) {
        // Display an error message or perform actions for exceeding the word limit
        submiterror.style.color = "red";
        submiterror.innerHTML = 'Input exceeds ' +  Required +  ' words !';
        return false;
    }
    if (Desciption.length == 0) {
        submiterror.style.color = "red";
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (left > 0) {
        submiterror.style.color = "red";
        submiterror.innerHTML = left + " Description more chracters left"
        return false;
    }

    submiterror.style.color = "red";
    submiterror.innerHTML = 'Main Text Validation Done ...';
    return true;
}


function formvalidation() {
    if (!main_heading_validation() || !mini_heading_validation() || !heading_desc_validation() || !main_text_validation()) {
        submiterror.innerHTML = "All Fields Required !!!d ";
        submiterror.style.color = "red";
        return false;
    }
    submiterror.innerHTML = "";
    return true;
}