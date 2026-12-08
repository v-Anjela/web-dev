const regForm = document.getElementById("regForm");
const fullNameInput = document.getElementById("fullName");
const emailInput = document.getElementById("email");
const ageInput = document.getElementById("age");
const passwordInput = document.getElementById("password");
const confirmInput = document.getElementById("confirm");
const formMessage = document.getElementById("formMsg");
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const hasDigit = /[0-9]/;
const draftStorageKey = "week10RegistrationDraft";

const jsonExamples = [
    '{"name": "Wanjiku", "year": 2}',
    '{name: "Wanjiku", year: 2}',
    "{'name': 'Wanjiku'}",
    '["HTML", "CSS", "JavaScript",]',
    '{"units": ["CSC 2130", "CSC 2110"], "active": true}'
];

jsonExamples.forEach((example, index) => {
    try {
        JSON.parse(example);
        console.log(`B1 example ${index + 1}: valid JSON`);
    } catch (error) {
        if (!(error instanceof SyntaxError)) {
            throw error;
        }
        console.log(`B1 example ${index + 1}: invalid JSON`);
    }
});

const student = {
    name: "Wanjiku",
    registrationYear: 2024,
    units: ["CSC 2130", "CSC 2110", "MAT 2101"],
    fees: { paid: 30000, balance: 15500 }
};
const studentJson = JSON.stringify(student);
console.log("B2 compact JSON:", studentJson);
console.log("B2 formatted JSON:\n", JSON.stringify(student, null, 2));
console.log("B4 typeof before stringify:", typeof student);
console.log("B4 typeof after stringify:", typeof studentJson);
console.log("B4 typeof after parse:", typeof JSON.parse(studentJson));

const booksText =
    '[{"title":"Things Fall Apart","copies":3},{"title":"The River Between","copies":5}]';
const books = JSON.parse(booksText);
console.log("B3 second book title:", books[1].title);
console.log("B3 number of books:", books.length);

function showError(input, message) {
    input.nextElementSibling.textContent = message;
    input.classList.add("invalid");
    input.setAttribute("aria-invalid", "true");
}

function clearError(input) {
    input.nextElementSibling.textContent = "";
    input.classList.remove("invalid");
    input.setAttribute("aria-invalid", "false");
}

const fields = [
    {
        input: fullNameInput,
        isValid: () => fullNameInput.value.trim().length >= 3,
        message: "Enter your full name (at least 3 letters)."
    },
    {
        input: emailInput,
        isValid: () => emailPattern.test(emailInput.value.trim()),
        message: "Enter an email like name@example.com."
    },
    {
        input: ageInput,
        isValid: () => {
            const age = Number(ageInput.value);
            return ageInput.value.trim() !== "" &&
                Number.isInteger(age) &&
                age >= 16 &&
                age <= 100;
        },
        message: "Age must be a number from 16 to 100."
    },
    {
        input: passwordInput,
        isValid: () => passwordInput.value.length >= 8 && hasDigit.test(passwordInput.value),
        message: "Use 8 or more characters, including a number."
    },
    {
        input: confirmInput,
        isValid: () => confirmInput.value === passwordInput.value,
        message: "Passwords do not match."
    }
];

function validateField(field) {
    clearError(field.input);
    if (!field.isValid()) {
        showError(field.input, field.message);
        return false;
    }
    return true;
}

function validateForm() {
    fields.forEach((field) => clearError(field.input));
    let isValid = true;

    for (const field of fields) {
        if (!validateField(field)) {
            isValid = false;
        }
    }

    return isValid;
}

for (const field of fields) {
    field.input.addEventListener("input", () => {
        validateField(field);
        formMessage.textContent = "";

        if (field.input === passwordInput && confirmInput.value) {
            validateField(fields[4]);
        }
    });
}

regForm.addEventListener("submit", (event) => {
    event.preventDefault();

    if (!validateForm()) {
        formMessage.textContent = "Please correct the highlighted fields.";
        return;
    }

    formMessage.textContent = "Registration successful";
    localStorage.removeItem(draftStorageKey);
    regForm.reset();
});

const greeting = document.getElementById("greeting");
const preferredNameInput = document.getElementById("prefName");
const preferenceMessage = document.getElementById("prefMsg");
const preferredNameKey = "week10PreferredName";

const savedPreferredName = localStorage.getItem(preferredNameKey);
if (savedPreferredName) {
    greeting.textContent = `Welcome back, ${savedPreferredName}`;
}

document.getElementById("saveName").addEventListener("click", () => {
    const preferredName = preferredNameInput.value.trim();

    if (!preferredName) {
        preferenceMessage.textContent = "Type a preferred name before saving.";
        return;
    }

    localStorage.setItem(preferredNameKey, preferredName);
    greeting.textContent = `Welcome back, ${preferredName}`;
    preferenceMessage.textContent = "Preferred name saved.";
});

document.getElementById("forgetName").addEventListener("click", () => {
    localStorage.removeItem(preferredNameKey);
    preferredNameInput.value = "";
    greeting.textContent = "Welcome";
    preferenceMessage.textContent = "Preferred name removed.";
});

const themeSelect = document.getElementById("theme");

function applyTheme(theme) {
    const isDark = theme === "dark";
    document.body.classList.toggle("dark", isDark);
    themeSelect.value = isDark ? "dark" : "light";
}

function getCookie(name) {
    const prefix = `${encodeURIComponent(name)}=`;
    const cookie = document.cookie.split(";").map((part) => part.trim())
        .find((part) => part.startsWith(prefix));
    return cookie ? decodeURIComponent(cookie.slice(prefix.length)) : null;
}

const savedTheme = getCookie("theme");
applyTheme(savedTheme === "dark" ? "dark" : "light");

themeSelect.addEventListener("change", () => {
    applyTheme(themeSelect.value);
    document.cookie =
        `theme=${encodeURIComponent(themeSelect.value)}; max-age=2592000; path=/; SameSite=Lax`;
    document.getElementById("cookieMsg").textContent =
        `Theme saved in a cookie: ${themeSelect.value}.`;
});

document.getElementById("deleteThemeCookie").addEventListener("click", () => {
    document.cookie = "theme=; max-age=0; path=/; SameSite=Lax";
    document.getElementById("cookieMsg").textContent = "Theme cookie deleted.";
});

document.getElementById("setLangCookie").addEventListener("click", () => {
    document.cookie = "lang=en; max-age=2592000; path=/; SameSite=Lax";
    console.log(document.cookie);
    document.getElementById("cookieMsg").textContent =
        "Set lang=en. The current cookies were logged in the Console.";
});

const tasksStorageKey = "week10Tasks";
const taskInput = document.getElementById("taskInput");
const taskMessage = document.getElementById("taskMsg");
const taskList = document.getElementById("taskList");
const taskCount = document.getElementById("taskCount");

function loadTasks() {
    const savedTasks = localStorage.getItem(tasksStorageKey);
    if (!savedTasks) {
        return [];
    }

    try {
        const parsedTasks = JSON.parse(savedTasks);
        if (Array.isArray(parsedTasks) && parsedTasks.every((task) => typeof task === "string")) {
            return parsedTasks;
        }
    } catch (error) {
        if (!(error instanceof SyntaxError)) {
            throw error;
        }
    }

    localStorage.removeItem(tasksStorageKey);
    taskMessage.textContent = "Saved tasks were invalid and have been cleared.";
    return [];
}

let tasks = loadTasks();

function saveTasks() {
    localStorage.setItem(tasksStorageKey, JSON.stringify(tasks));
}

function updateTaskCount() {
    const count = tasks.length;
    taskCount.textContent = `${count} ${count === 1 ? "task" : "tasks"}`;
}

function renderTasks() {
    taskList.textContent = "";

    for (const [index, task] of tasks.entries()) {
        const item = document.createElement("li");
        const label = document.createElement("span");
        label.textContent = task;

        const deleteButton = document.createElement("button");
        deleteButton.type = "button";
        deleteButton.textContent = "Delete";
        deleteButton.addEventListener("click", () => {
            tasks.splice(index, 1);
            saveTasks();
            renderTasks();
        });

        item.append(label, deleteButton);
        taskList.append(item);
    }

    updateTaskCount();
}

function addTask() {
    const task = taskInput.value.trim();
    if (!task) {
        taskMessage.textContent = "Please type a task.";
        return;
    }

    tasks.push(task);
    saveTasks();
    taskInput.value = "";
    taskMessage.textContent = "";
    renderTasks();
}

document.getElementById("addTask").addEventListener("click", addTask);
taskInput.addEventListener("keydown", (event) => {
    if (event.key === "Enter") {
        event.preventDefault();
        addTask();
    }
});
renderTasks();

function saveRegistrationDraft() {
    const draft = {
        name: fullNameInput.value,
        email: emailInput.value,
        age: ageInput.value
    };
    localStorage.setItem(draftStorageKey, JSON.stringify(draft));
}

const savedDraft = localStorage.getItem(draftStorageKey);
if (savedDraft) {
    try {
        const draft = JSON.parse(savedDraft);
        if (draft && typeof draft === "object" && !Array.isArray(draft)) {
            fullNameInput.value = typeof draft.name === "string" ? draft.name : "";
            emailInput.value = typeof draft.email === "string" ? draft.email : "";
            ageInput.value = typeof draft.age === "string" ? draft.age : "";
        } else {
            localStorage.removeItem(draftStorageKey);
        }
    } catch (error) {
        if (!(error instanceof SyntaxError)) {
            throw error;
        }
        localStorage.removeItem(draftStorageKey);
        formMessage.textContent = "An invalid saved draft was cleared.";
    }
}

for (const input of [fullNameInput, emailInput, ageInput]) {
    input.addEventListener("input", saveRegistrationDraft);
}
