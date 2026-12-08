const phonePattern = /^0[17][0-9]{8}$/;
const bookingForm = document.getElementById("booking-form");
const nameInput = document.getElementById("name");
const phoneInput = document.getElementById("phone");
const bookingResult = document.getElementById("result");
const commentForm = document.getElementById("comment-form");
const commentInput = document.getElementById("comment");
const comments = document.getElementById("comments");
const commentStatus = document.getElementById("comment-status");

function setFieldError(input, message) {
    const error = document.getElementById(`${input.id}-error`);
    error.textContent = message;
    error.hidden = !message;
    input.setAttribute("aria-invalid", String(Boolean(message)));
}

function validateName() {
    const valid = nameInput.value.trim().length > 0;
    setFieldError(nameInput, valid ? "" : "Enter your name.");
    return valid;
}

function validatePhone() {
    const valid = phonePattern.test(phoneInput.value.trim());
    setFieldError(
        phoneInput,
        valid ? "" : "Enter a 10-digit phone number starting with 07 or 01."
    );
    return valid;
}

function validateComment() {
    const comment = commentInput.value.trim();
    let message = "";
    if (!comment) {
        message = "Enter a comment.";
    } else if (commentInput.value.length > 200) {
        message = "Comments must be 200 characters or fewer.";
    }

    setFieldError(commentInput, message);
    return !message;
}

nameInput.addEventListener("input", validateName);
phoneInput.addEventListener("input", validatePhone);
commentInput.addEventListener("input", validateComment);

bookingForm.addEventListener("submit", (event) => {
    event.preventDefault();
    bookingResult.textContent = "";

    const name = nameInput.value.trim();
    const validName = validateName();
    const validPhone = validatePhone();

    if (!validName || !validPhone) {
        (validName ? phoneInput : nameInput).focus();
        return;
    }

    bookingResult.textContent = `Appointment request received for ${name}.`;
    bookingForm.reset();
    setFieldError(nameInput, "");
    setFieldError(phoneInput, "");
});

commentForm.addEventListener("submit", (event) => {
    event.preventDefault();
    commentStatus.textContent = "";

    const comment = commentInput.value.trim();
    if (!validateComment()) {
        commentInput.focus();
        return;
    }

    const paragraph = document.createElement("p");
    paragraph.textContent = comment;
    comments.append(paragraph);
    commentInput.value = "";
    commentStatus.textContent = "Comment posted.";
});
