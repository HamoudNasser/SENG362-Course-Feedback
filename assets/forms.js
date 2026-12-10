"use strict";

const feedbackForm = document.querySelector("[data-feedback]");
if (feedbackForm) {
    const comment = feedbackForm.elements.comment;
    const counter = feedbackForm.querySelector("[data-count]");

    function validateComment() {
        const length = Array.from(comment.value.trim()).length;
        counter.textContent = length + " / 600 characters";
        const invalid = length < 10 || length > 600;
        comment.setCustomValidity(invalid ? "Write a comment between 10 and 600 characters." : "");
    }

    comment.addEventListener("input", validateComment);
    feedbackForm.addEventListener("submit", (event) => {
        validateComment();
        if (!feedbackForm.reportValidity()) event.preventDefault();
    });
    validateComment();
}
