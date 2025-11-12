function validateInput() {
  const inputField = document.getElementById("video-size-input").value;
  const submiterror = document.getElementById('submiterror');
  
  if (!inputField.match(/^\d+$/)) {
    submiterror.innerHTML = 'Only Numbers are allowed';
    return false;
  }
  
  return true;
}



function formvalidation() {
  const submiterror = document.getElementById('submiterror');
  submiterror.innerHTML = 'Loading please wait !';
  if (!validateInput()) {
    submiterror.innerHTML = 'Please fix error to submit';
    return false;
  }
  return true;
}