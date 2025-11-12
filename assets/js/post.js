const element = document.querySelector('#thumbnail-area'); // Replace with your element
const mini_update_icon = document.querySelector('#mini-update-icon');
const label = document.querySelector('#label');
const arrow_image = document.querySelector('#arrow-image');
element.addEventListener('change', function () {
  const computedStyle = window.getComputedStyle(element);
  const backgroundImage = computedStyle.backgroundImage;

  if (backgroundImage !== 'none') {
    label.classList.add('mini-feature-btn');
    arrow_image.classList.add('small-icon-update-feature');

  } else {
    console.log('No background image.');
  }
});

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

