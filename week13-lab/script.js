document.addEventListener("submit", (event) => {
    const form = event.target.closest("[data-confirm-delete]");
    if (form && !window.confirm("Delete this patient? This cannot be undone.")) {
        event.preventDefault();
    }
});
