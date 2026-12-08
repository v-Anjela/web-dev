function getGreeting(hour) {
    if (hour < 12) {
        return "Good morning";
    }
    if (hour < 17) {
        return "Good afternoon";
    }
    return "Good evening";
}

function findEvent(eventId) {
    const option = Array.from(document.querySelectorAll("#event-name option"))
        .find((item) => item.value === eventId && item.dataset.eventName);
    const saveButton = Array.from(document.querySelectorAll(".save-event"))
        .find((item) => item.dataset.eventId === eventId);
    const source = option || saveButton;
    if (!source) {
        return null;
    }

    const price = Number(source.dataset.price);
    if (!source.dataset.eventName || !Number.isFinite(price) || price < 0) {
        return null;
    }

    return { id: eventId, name: source.dataset.eventName, price };
}

function calculateTicketTotal(ticketPrice, quantity) {
    if (!Number.isFinite(ticketPrice) || !Number.isInteger(quantity) || quantity < 1) {
        return null;
    }

    let total = 0;
    for (let ticket = 0; ticket < quantity; ticket += 1) {
        total += ticketPrice;
    }
    return total;
}

const themeButton = document.querySelector(".theme-toggle");
const themeStorageKey = "eventBookingTheme";

function applyTheme(theme) {
    const isDark = theme === "dark";
    document.body.classList.toggle("dark", isDark);
    if (themeButton) {
        themeButton.textContent = isDark ? "Light theme" : "Dark theme";
    }
}

if (themeButton) {
    const savedTheme = localStorage.getItem(themeStorageKey);
    applyTheme(savedTheme === "dark" ? "dark" : "light");

    themeButton.addEventListener("click", () => {
        const nextTheme = document.body.classList.contains("dark") ? "light" : "dark";
        localStorage.setItem(themeStorageKey, nextTheme);
        applyTheme(nextTheme);
    });
}

const greetingElement = document.getElementById("event-greeting");
if (greetingElement) {
    greetingElement.textContent =
        `${getGreeting(new Date().getHours())}! Ready to discover an event?`;
}

const menuButton = document.querySelector(".menu-toggle");
const siteNavigation = document.getElementById("site-navigation");

if (menuButton && siteNavigation) {
    menuButton.addEventListener("click", () => {
        const isOpen = siteNavigation.classList.toggle("is-open");
        menuButton.setAttribute("aria-expanded", String(isOpen));
        menuButton.textContent = isOpen ? "Close menu" : "Menu";
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && siteNavigation.classList.contains("is-open")) {
            siteNavigation.classList.remove("is-open");
            menuButton.setAttribute("aria-expanded", "false");
            menuButton.textContent = "Menu";
            menuButton.focus();
        }
    });
}

const eventSelect = document.getElementById("event-name");
const ticketCountInput = document.getElementById("ticket-count");
const bookingEstimate = document.getElementById("booking-estimate");
const bookingForm = document.getElementById("booking-form");
const bookingFeedback = document.getElementById("booking-feedback");

function validateBookingField(field) {
    const valid = field.isValid();
    field.error.textContent = valid ? "" : field.message;
    field.control.setAttribute("aria-invalid", String(!valid));
    return valid;
}

if (eventSelect && ticketCountInput && bookingEstimate) {
    const updateBookingEstimate = () => {
        const selectedEvent = findEvent(eventSelect.value);
        const ticketCount = Number(ticketCountInput.value);

        if (!selectedEvent) {
            bookingEstimate.textContent =
                "Choose an event and ticket quantity to see an estimate.";
            return;
        }

        if (!Number.isInteger(ticketCount) || ticketCount < 1 || ticketCount > 10) {
            bookingEstimate.textContent = "Choose between 1 and 10 tickets.";
            return;
        }

        const total = calculateTicketTotal(selectedEvent.price, ticketCount);
        bookingEstimate.textContent =
            `Estimated total: KSh ${total.toLocaleString("en-KE")} for ${ticketCount} ` +
            `${ticketCount === 1 ? "ticket" : "tickets"}.`;
    };

    eventSelect.addEventListener("change", updateBookingEstimate);
    ticketCountInput.addEventListener("input", updateBookingEstimate);
    updateBookingEstimate();
}

if (bookingForm && bookingFeedback) {
    const emailInput = document.getElementById("email");
    const phoneInput = document.getElementById("phone");
    const fullNameInput = document.getElementById("full-name");
    const ticketTypeField = document.getElementById("ticket-type-field");
    const bookingDateInput = document.getElementById("booking-date");
    const bookingConsentInput = document.getElementById("booking-consent");
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phonePattern = /^[0-9+][0-9+ ()-]{7,19}$/;
    const bookingFields = [
        {
            control: fullNameInput,
            error: document.getElementById("full-name-error"),
            message: "Enter your full name (at least 3 letters).",
            isValid: () => fullNameInput.value.trim().length >= 3
        },
        {
            control: emailInput,
            error: document.getElementById("email-error"),
            message: "Enter an email like name@example.com.",
            isValid: () => emailPattern.test(emailInput.value.trim())
        },
        {
            control: phoneInput,
            error: document.getElementById("phone-error"),
            message: "Enter a valid phone number.",
            isValid: () => phonePattern.test(phoneInput.value.trim())
        },
        {
            control: eventSelect,
            error: document.getElementById("event-name-error"),
            message: "Choose an event.",
            isValid: () => Boolean(findEvent(eventSelect.value))
        },
        {
            control: ticketTypeField,
            error: document.getElementById("ticket-type-error"),
            message: "Choose a ticket type.",
            isValid: () => Boolean(
                bookingForm.querySelector('input[name="ticket_type"]:checked')
            )
        },
        {
            control: ticketCountInput,
            error: document.getElementById("ticket-count-error"),
            message: "Choose between 1 and 10 tickets.",
            isValid: () => Number.isInteger(Number(ticketCountInput.value)) &&
                Number(ticketCountInput.value) >= 1 &&
                Number(ticketCountInput.value) <= 10
        },
        {
            control: bookingDateInput,
            error: document.getElementById("booking-date-error"),
            message: "Choose a booking date.",
            isValid: () => Boolean(bookingDateInput.value)
        },
        {
            control: bookingConsentInput,
            error: document.getElementById("booking-consent-error"),
            message: "Please confirm your booking details.",
            isValid: () => bookingConsentInput.checked
        }
    ];

    for (const field of bookingFields) {
        field.control.addEventListener("input", () => {
            validateBookingField(field);
            bookingFeedback.textContent = "";
        });
        field.control.addEventListener("change", () => {
            validateBookingField(field);
            bookingFeedback.textContent = "";
        });
    }

    bookingForm.addEventListener("submit", (event) => {
        let isValid = true;
        for (const field of bookingFields) {
            if (!validateBookingField(field)) {
                isValid = false;
            }
        }

        if (!isValid) {
            event.preventDefault();
            bookingFeedback.textContent = "Please correct the highlighted fields.";
            return;
        }

        bookingFeedback.textContent = "Submitting your booking request...";
    });
}

const eventCards = document.querySelector(".card-container");
const savedEventList = document.getElementById("saved-event-list");
const savedEventsMessage = document.getElementById("saved-events-message");
const savedEvents = [];

document.addEventListener("submit", (event) => {
    const form = event.target.closest("[data-confirm-delete]");
    if (form && !window.confirm("Delete this booking? This cannot be undone.")) {
        event.preventDefault();
    }
});

if (eventCards && savedEventList && savedEventsMessage) {
    const renderSavedEvents = () => {
        savedEventList.textContent = "";

        if (savedEvents.length === 0) {
            savedEventsMessage.textContent = "No events saved yet.";
            return;
        }

        savedEventsMessage.textContent = `${savedEvents.length} saved event` +
            `${savedEvents.length === 1 ? "" : "s"}.`;

        for (const savedEvent of savedEvents) {
            const item = document.createElement("li");
            item.classList.add("saved-event-item");

            const details = document.createElement("span");
            details.textContent =
                `${savedEvent.name} — KSh ${savedEvent.price.toLocaleString("en-KE")}`;

            const removeButton = document.createElement("button");
            removeButton.classList.add("event-action", "remove-saved-event");
            removeButton.type = "button";
            removeButton.dataset.eventId = savedEvent.id;
            removeButton.textContent = "Remove";

            item.append(details, removeButton);
            savedEventList.append(item);
        }
    };

    eventCards.addEventListener("click", (event) => {
        const saveButton = event.target.closest(".save-event");
        if (!saveButton) {
            return;
        }

        const selectedEvent = findEvent(saveButton.dataset.eventId);
        if (!selectedEvent) {
            savedEventsMessage.textContent = "That event could not be found.";
            return;
        }

        if (savedEvents.some((savedEvent) => savedEvent.id === selectedEvent.id)) {
            savedEventsMessage.textContent = `${selectedEvent.name} is already saved.`;
            return;
        }

        savedEvents.push(selectedEvent);
        renderSavedEvents();
    });

    savedEventList.addEventListener("click", (event) => {
        const removeButton = event.target.closest(".remove-saved-event");
        if (!removeButton) {
            return;
        }

        const savedEventIndex = savedEvents.findIndex(
            (savedEvent) => savedEvent.id === removeButton.dataset.eventId
        );
        if (savedEventIndex === -1) {
            return;
        }

        savedEvents.splice(savedEventIndex, 1);
        renderSavedEvents();
    });
}
