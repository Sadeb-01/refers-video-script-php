let submiterror = document.getElementById('Form-response')
function validatetitle() {
    var title = document.getElementById('title').value;

    var required = 6
    var left = required - title.length
    const maxWordCount = 160;

    if (title.length > maxWordCount) {
        // Display an error message or perform actions for exceeding the word limit
        
        submiterror.innerHTML = 'Input exceeds 160 words !';
        return false;
    }
    if (title.length == 0) {
        
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (left > 0) {
        
        submiterror.innerHTML = left + " Title more chracters left"
        return false;
    }

    
    submiterror.innerHTML = "Title Validation Done ...";
    return true;
}
function validatedescription() {
    var Desciption = document.getElementById('Description').value;
    const maxWordCount = 350;

    if (Desciption.length > maxWordCount) {
        // Display an error message or perform actions for exceeding the word limit
        
        submiterror.innerHTML = 'Input exceeds 350 words !';
        return false;
    }
    var required = 120
    var left = required - Desciption.length

    if (Desciption.length == 0) {
        
        submiterror.innerHTML = 'Required !';
        return false;
    }

    if (left > 0) {
        
        submiterror.innerHTML = left + " Description more chracters left"
        return false;
    }

    
    submiterror.innerHTML = 'Desciption Validation Done ...';
    return true;
}


function formvalidation() {
    if (!validatetitle() || !validatedescription()) {
        submiterror.innerHTML = "All Fields Required !!! ";
        
        return false;
    }
    submiterror.innerHTML = "";
    return;
}