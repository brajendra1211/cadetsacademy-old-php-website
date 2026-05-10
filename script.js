const phrases = ["Foundation Classes", "Weekend Batch", "Crash Courses"];
let currentPhraseIndex = 0;
let currentText = '';
let isDeleting = false;
const textElement = document.getElementById('dynamic-text');
const typingSpeed = 100; // Speed of typing in milliseconds
const deletingSpeed = 50; // Speed of deleting in milliseconds
const delayBetweenWords = 1000; // Delay between words in milliseconds

function updateText() {
    const currentPhrase = phrases[currentPhraseIndex];
    
    if (isDeleting) {
        currentText = currentPhrase.substring(0, currentText.length - 1);
    } else {
        currentText = currentPhrase.substring(0, currentText.length + 1);
    }

    textElement.textContent = currentText;

    let timeout = isDeleting ? deletingSpeed : typingSpeed;

    if (!isDeleting && currentText === currentPhrase) {
        timeout = delayBetweenWords;
        isDeleting = true;
    } else if (isDeleting && currentText === '') {
        isDeleting = false;
        currentPhraseIndex = (currentPhraseIndex + 1) % phrases.length;
        timeout = typingSpeed;
    }

    setTimeout(updateText, timeout);
}

// Start the cycle
updateText();
