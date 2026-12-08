const pageTitle = document.getElementById("pageTitle");
console.log("Title by ID:", document.getElementById("pageTitle"));
console.log("Title by selector:", document.querySelector("#pageTitle"));
console.log("First navigation link:", document.querySelector("nav a"));
console.log("Elements with class unit:", document.querySelectorAll(".unit"));
console.log("All inputs:", document.querySelectorAll("input"));

const unitItems = document.querySelectorAll(".unit");
console.log("Unit count:", unitItems.length);
unitItems.forEach((unit) => console.log("Unit:", unit.textContent));

const firstUnit = document.querySelector(".unit");
console.log("Unit list parent ID:", firstUnit.parentElement.id);
console.log("Unit list child count:", firstUnit.parentElement.children.length);
console.log("Next unit:", firstUnit.nextElementSibling.textContent);

pageTitle.textContent = "Kibabii Student Portal";

const greetingDemo = document.querySelector("#greetingDemo");
greetingDemo.innerHTML = "<b>Hello</b>";
console.log("Rendered HTML:", greetingDemo.innerHTML);
greetingDemo.textContent = "<b>Hello</b>";
console.log("Rendered text:", greetingDemo.textContent);

const logo = document.getElementById("logo");
logo.setAttribute("src", "../images/kibabii-logo.svg");
logo.setAttribute("alt", "Kibabii University logo");

const universityLink = document.getElementById("uniLink");
universityLink.setAttribute("href", "https://www.kibu.ac.ke");
universityLink.setAttribute("target", "_blank");
universityLink.setAttribute("rel", "noopener noreferrer");
console.log("University URL:", universityLink.getAttribute("href"));

document.querySelector(".notice").classList.add("highlight");

const themeButton = document.getElementById("themeBtn");
themeButton.addEventListener("click", () => {
    const isDark = document.body.classList.toggle("dark");
    themeButton.textContent = isDark ? "Light mode" : "Dark mode";
});

const menuButton = document.getElementById("menuBtn");
const menu = document.getElementById("menu");
menuButton.addEventListener("click", () => {
    const isOpen = !menu.classList.toggle("hidden");
    menuButton.setAttribute("aria-expanded", String(isOpen));
});
document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !menu.classList.contains("hidden")) {
        menu.classList.add("hidden");
        menuButton.setAttribute("aria-expanded", "false");
        menuButton.focus();
    }
});

const nameInput = document.getElementById("nameInput");
const greeting = document.getElementById("greeting");
nameInput.addEventListener("input", () => {
    const name = nameInput.value.trim();
    greeting.textContent = name ? `Hello, ${name}!` : "Hello, guest!";
});

const units = [
    "CSC 2130 Web Development",
    "CSC 2110 Data Structures",
    "MAT 2101 Linear Algebra"
];
const unitList = document.getElementById("unitList");
unitList.textContent = "";

for (const unitName of units) {
    const item = document.createElement("li");
    item.classList.add("unit");
    item.textContent = unitName;
    unitList.append(item);
}

document.getElementById("clearUnitsBtn").addEventListener("click", () => {
    unitList.replaceChildren();
});

const unitSearch = document.getElementById("unitSearch");
unitSearch.addEventListener("input", () => {
    const query = unitSearch.value.trim().toLowerCase();
    unitList.querySelectorAll(".unit").forEach((unit) => {
        const matches = unit.textContent.toLowerCase().includes(query);
        unit.classList.toggle("hidden", !matches);
    });
});

const taskInput = document.getElementById("taskInput");
const taskButton = document.getElementById("addBtn");
const taskMessage = document.getElementById("taskMsg");
const taskList = document.getElementById("taskList");
const taskCount = document.getElementById("taskCount");

function updateCount() {
    const count = taskList.children.length;
    taskCount.textContent = `${count} ${count === 1 ? "task" : "tasks"}`;
}

function addTask() {
    const taskText = taskInput.value.trim();

    if (!taskText) {
        taskMessage.textContent = "Please type a task.";
        return;
    }

    const item = document.createElement("li");
    const taskLabel = document.createElement("span");
    taskLabel.classList.add("task-text");
    taskLabel.textContent = taskText;
    taskLabel.addEventListener("click", () => {
        taskLabel.classList.toggle("done");
    });

    const deleteButton = document.createElement("button");
    deleteButton.type = "button";
    deleteButton.textContent = "Delete";
    deleteButton.setAttribute("aria-label", `Delete task: ${taskText}`);
    deleteButton.addEventListener("click", () => {
        item.remove();
        updateCount();
    });

    item.append(taskLabel, deleteButton);
    taskList.append(item);
    taskMessage.textContent = "";
    taskInput.value = "";
    updateCount();
}

taskButton.addEventListener("click", addTask);
taskInput.addEventListener("keydown", (event) => {
    if (event.key === "Enter") {
        event.preventDefault();
        addTask();
    }
});
updateCount();

const contactForm = document.getElementById("contactForm");
const contactEmail = document.getElementById("contactEmail");
const contactMessage = document.getElementById("contactMessage");
const formMessage = document.getElementById("formMsg");
contactForm.addEventListener("submit", (event) => {
    event.preventDefault();
    const email = contactEmail.value.trim();
    const message = contactMessage.value.trim();

    if (!email || !message) {
        formMessage.textContent = "Please fill in both fields";
        return;
    }

    formMessage.textContent = `Thank you, we will reply to ${email}`;
    contactForm.reset();
});
