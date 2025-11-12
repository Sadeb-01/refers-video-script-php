const element = document.querySelector('#thumbnail-area'); // Replace with your element
const label = document.querySelector('#label');
const arrow_image = document.querySelector('#arrow-image');
element.addEventListener('change', function() {
    const computedStyle = window.getComputedStyle(element);
    const backgroundImage = computedStyle.backgroundImage;

    if (backgroundImage !== 'none') {
        label.classList.add('mini-feature-btn');
        arrow_image.classList.add('small-icon-update-feature');

    } else {
        console.log('No background image.');
    }
});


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

document.getElementById('videofile-input').addEventListener('change', function() {
    const file = this.files[0];
    const video = document.createElement('video');
    video.preload = 'metadata'; // Load metadata only, not the whole video

    video.onloadedmetadata = function() {
      const duration = video.duration;
      const formattedDuration = formatTime(duration);
      document.getElementById('durationInput').value = formattedDuration; // Set duration in hidden input
      console.log(formattedDuration)
    };

    video.src = URL.createObjectURL(file);
  });

  function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = Math.floor(seconds % 60);
    const formattedSeconds = remainingSeconds < 10 ? `0${remainingSeconds}` : remainingSeconds;
    return `${minutes}:${formattedSeconds}`;
  }