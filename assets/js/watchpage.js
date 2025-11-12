document.addEventListener('DOMContentLoaded', function () {
    const likeButton = document.getElementById('like-button');
    const dislikeButton = document.getElementById('dislike-button');
    const likeCount = document.getElementById('like-count');
    const dislikeCount = document.getElementById('dislike-count');
    let likeimage = document.getElementById('like-image');
    let dislikeimage = document.getElementById('dislike-image');
    let liked = false;
    let disliked = false;

    if (likeButton) {
        if (getComputedStyle(likeButton).backgroundColor === "rgb(0, 0, 0)") {
            likeimage.src = '../../assets/img/dark-mode-like.png';
            console.log("liked");
        }

        likeButton.addEventListener('click', function () {
            if (!liked) {
                if (getComputedStyle(likeButton).backgroundColor === "rgb(0, 0, 0)") {
                    liked = false;
                    likeimage.src = '../../assets/img/like.png';
                    likeButton.classList.remove('active');
                    likeCount.textContent = Math.max(parseInt(likeCount.textContent, 10) - 1, 0);
                } else {
                    if (getComputedStyle(dislikeButton).backgroundColor === "rgb(0, 0, 0)") {
                        dislikeCount.textContent = Math.max(parseInt(dislikeCount.textContent, 10) - 1, 0);
                    }
                    liked = true;
                    likeButton.classList.add('active');
                    dislikeButton.classList.remove('active');
                    dislikeimage.src = '../../assets/img/dislike.png';
                    likeimage.src = '../../assets/img/dark-mode-like.png';
                    likeCount.textContent = parseInt(likeCount.textContent, 10) + 1;
                }
                if (disliked) {
                    dislikeCount.textContent = Math.max(parseInt(dislikeCount.textContent, 10) - 1, 0);
                    disliked = false;
                }
                // Send the 'like' action to the server via AJAX
            } else {
                // Handle unliking if the user clicks the 'like' button again.
                liked = false;
                likeimage.src = '../../assets/img/like.png';
                likeButton.classList.remove('active');
                likeCount.textContent = Math.max(parseInt(likeCount.textContent, 10) - 1, 0);
                // Send the 'unlike' action to the server via AJAX
            }
        });
    }

    if (dislikeButton) {
        if (getComputedStyle(dislikeButton).backgroundColor === "rgb(0, 0, 0)") {
            dislikeimage.src = '../../assets/img/dark-mode-dislike.png';
            console.log("disliked");
        }

        dislikeButton.addEventListener('click', function () {
            if (!disliked) {
                if (getComputedStyle(dislikeButton).backgroundColor === "rgb(0, 0, 0)") {
                    disliked = false;
                    dislikeimage.src = '../../assets/img/dislike.png';
                    dislikeButton.classList.remove('active');
                    dislikeCount.textContent = Math.max(parseInt(dislikeCount.textContent, 10) - 1, 0);
                } else {
                    if (getComputedStyle(likeButton).backgroundColor === "rgb(0, 0, 0)") {
                        likeCount.textContent = Math.max(parseInt(likeCount.textContent, 10) - 1, 0);
                    }
                    disliked = true;
                    dislikeButton.classList.add('active');
                    likeButton.classList.remove('active');
                    dislikeimage.src = '../../assets/img/dark-mode-dislike.png';
                    likeimage.src = '../../assets/img/like.png';
                    dislikeCount.textContent = parseInt(dislikeCount.textContent, 10) + 1;
                }
                if (liked) {
                    likeCount.textContent = Math.max(parseInt(likeCount.textContent, 10) - 1, 0);
                    liked = false;
                }
                // Send the 'dislike' action to the server via AJAX
            } else {
                // Handle undisliking if the user clicks the 'dislike' button again.
                disliked = false;
                dislikeimage.src = '../../assets/img/dislike.png';
                dislikeButton.classList.remove('active');
                dislikeCount.textContent = Math.max(parseInt(dislikeCount.textContent, 10) - 1, 0);
                // Send the 'undislike' action to the server via AJAX
            }
        });
    }
});
