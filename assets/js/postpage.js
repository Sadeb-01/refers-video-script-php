let thumbnailinput      = document.getElementById('thumbnail-input');
let thumbnail_area      = document.getElementById('thumbnail-area');

let videofile_input     = document.getElementById('videofile-input');
let span_selectedfile   = document.getElementById('span-selectedfile');
let text_content        = document.getElementById('text-content'); 
        
thumbnailinput.addEventListener('change', updatethumbnail);
// this function is for updating thumbnail 
function updatethumbnail() {
    let imagelink = URL.createObjectURL(thumbnailinput.files[0])
    thumbnail_area.style.backgroundImage = `url(${imagelink})`;
    text_content.textContent = "";
}


videofile_input.addEventListener('change', selectedfile);
// this funciton if for updating text of selected file  
function selectedfile() {
    let video_src = URL.createObjectURL(videofile_input.files[0]);
    span_selectedfile.innerHTML = `${video_src}`;
}