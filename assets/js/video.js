// Get references to elements with the "paragraph" class and the desired maximum length
const elementsToShorten = document.querySelectorAll('.title');
const maxLength = 20;
const originalTextMap = new Map();

// Check the viewport width and update text accordingly
function updateText() {
    const viewportWidth = window.innerWidth || document.documentElement.clientWidth;

    elementsToShorten.forEach((element) => {
        const originalText = originalTextMap.get(element);

        if (viewportWidth <= 1400 && viewportWidth > 1020) {
            // Shorten the text
            const shortenedText = originalText.slice(0, maxLength);
            element.textContent = shortenedText + '...';
        } else {
            // Restore the original text
            element.textContent = originalText;
        }
    });
}

// Store the original text for each element
elementsToShorten.forEach((element) => {
    originalTextMap.set(element, element.textContent);
});

// Initially check and update the text based on the viewport width
updateText();

// Add an event listener to update the text when the window is resized
window.addEventListener('resize', updateText);