let submiterror = document.getElementById('Form-response')
function validatetitle() {
    var title = document.getElementById('title').value;

    var required = 35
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

    var required = 200
    var left = required - Desciption.length
    const maxWordCount = 500;

    if (Desciption.length > maxWordCount) {
        // Display an error message or perform actions for exceeding the word limit
        submiterror.innerHTML = 'Input exceeds 500 words !';
        return false;
    }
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

function videos_and_thumbnail_validation(){
    let videofileinput = document.getElementById('videofile-input');
    let thumbnailinput = document.getElementById('thumbnail-input');

    if( videofileinput.files.length > 0 && thumbnailinput.files.length > 0 ){
        return true;
    }

    return false;
}

function formvalidation() {
    if (!validatetitle() || !validatedescription() || !videos_and_thumbnail_validation()) {
        submiterror.innerHTML = "All Fields Required!";
        return false;
    }
    submiterror.innerHTML = "";
    return true;
}