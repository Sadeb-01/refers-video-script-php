let profileinput = document.getElementById('profileinput');
let profileimage = document.getElementById('profileimage');
let update_btn = document.getElementById('update-btn');
if (profileinput) {
  profileinput.addEventListener('change', changeprofile);
}

function changeprofile() {
  let profileimagesrc = URL.createObjectURL(profileinput.files[0]);
  profileimage.src = `${profileimagesrc}`;
  update_btn.style.display = 'flex';
}