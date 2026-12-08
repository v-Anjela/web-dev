function greet(name) {
    return `Hello, ${name}!`;
}

function calculateBalance(fee, paid) {
    return fee - paid;
}

function percentPaid(fee, paid) {
    if (fee <= 0) {
        return null;
    }
    return ((paid / fee) * 100).toFixed(1);
}

function getGrade(mark) {
    if (!Number.isFinite(mark) || mark < 0 || mark > 100) {
        return "Invalid";
    }
    if (mark >= 70) {
        return "A";
    }
    if (mark >= 60) {
        return "B";
    }
    if (mark >= 50) {
        return "C";
    }
    if (mark >= 40) {
        return "D";
    }
    return "E";
}

function average(numbers) {
    if (numbers.length === 0) {
        return null;
    }

    let total = 0;
    for (const number of numbers) {
        total += number;
    }
    return total / numbers.length;
}

console.log(greet("Achieng"));
console.log(greet("Brian"));
console.log(greet("Cynthia"));

for (const payment of [0, 30000, 45500]) {
    console.log(
        `Payment KES ${payment}: balance KES ${calculateBalance(45500, payment)}, ` +
        `${percentPaid(45500, payment)}% paid`
    );
}

for (const mark of [39, 40, 50, 60, 70, 100, -1, 101]) {
    console.log(`Mark ${mark}: ${getGrade(mark)}`);
}

const greetArrow = (name) => `Hello, ${name}!`;
const calculateBalanceArrow = (fee, paid) => fee - paid;
console.log(greetArrow("Achieng"));
console.log(calculateBalanceArrow(45500, 30000));

function squareWithoutReturn(number) {
    console.log(number * number);
}
const missingSquareResult = squareWithoutReturn(4);
console.log("Result without return:", missingSquareResult);

function square(number) {
    return number * number;
}
console.log("Returned square:", square(4));

const university = "Kibabii";
function showCourse() {
    const course = "BSc Computer Science";
    console.log(university);
    console.log(course);
}
showCourse();
console.log(university);
try {
    console.log(course);
} catch (error) {
    console.log(`${error.name}: course is local to showCourse`);
}

const marks = [68, 74, 55, 81, 90];
console.log("First mark:", marks[0]);
console.log("Last mark:", marks[marks.length - 1]);
console.log("Number of marks:", marks.length);

const units = ["CSC 2130", "CSC 2110"];
units.push("MAT 2101");
console.log("After push:", units);
units.unshift("COM 2100");
console.log("After unshift:", units);
units.pop();
console.log("After pop:", units);
console.log("Includes CSC 2130:", units.includes("CSC 2130"));
console.log("Position of CSC 2110:", units.indexOf("CSC 2110"));

let marksTotal = 0;
for (const mark of marks) {
    marksTotal += mark;
}
console.log("Marks total:", marksTotal);
console.log("Marks average:", average(marks));
console.log("Average of empty list:", average([]));
console.log("An empty list has no average:", average([]) === null);

marks.forEach((mark) => {
    console.log(`Mark ${mark} has grade ${getGrade(mark)}`);
});
const passingMarks = marks.filter((mark) => mark >= 40);
const markGrades = marks.map((mark) => getGrade(mark));
console.log("Passing marks:", passingMarks);
console.log("Grades:", markGrades);

const student = {
    name: "Achieng",
    regNo: "CSC/045/2025",
    year: 2,
    units: ["CSC 2130", "CSC 2110", "MAT 2101", "COM 2100"]
};
console.log("Student name:", student.name);
console.log("Registration number:", student["regNo"]);
student.email = "achieng@example.com";
student.year = 3;
console.log("Updated student:", student);
student.summary = function () {
    return `${this.name} (${this.regNo}), Year ${this.year}, ${this.units.length} units`;
};
console.log(student.summary());

const students = [
    { name: "Achieng", mark: 74 },
    { name: "Brian", mark: 81 },
    { name: "Carol", mark: 68 },
    { name: "David", mark: 90 }
];
let topStudent = students[0];
for (const classmate of students) {
    console.log(`${classmate.name}: ${getGrade(classmate.mark)}`);
    if (classmate.mark > topStudent.mark) {
        topStudent = classmate;
    }
}
console.log("Highest mark:", topStudent.name);

const helloButton = document.getElementById("helloBtn");
const message = document.getElementById("msg");
let clickCount = 0;

helloButton.addEventListener("click", (event) => {
    clickCount += 1;
    const now = new Date();
    const time = `${String(now.getHours()).padStart(2, "0")}:` +
        `${String(now.getMinutes()).padStart(2, "0")}`;
    message.textContent =
        `Hello! You clicked at ${time} (clicked ${clickCount} times)`;
    console.log(event.type, event.target);
});

const menuButton = document.getElementById("menuBtn");
const menu = document.getElementById("menu");
menuButton.addEventListener("click", () => {
    const isOpen = !menu.classList.toggle("hidden");
    menuButton.setAttribute("aria-expanded", String(isOpen));
});

const bio = document.getElementById("bio");
const characterCount = document.getElementById("charCount");

bio.addEventListener("input", () => {
    const count = bio.value.length;
    characterCount.textContent = `${count} / 100`;
    characterCount.classList.toggle("warning", 100 - count < 10);
});

bio.addEventListener("change", () => {
    console.log("bio changed");
});

const unitTitles = {
    "CSC 2130": "Introduction to Web Development",
    "CSC 2110": "Data Structures and Algorithms",
    "MAT 2101": "Linear Algebra"
};
const unitSelect = document.getElementById("unitSelect");
const unitInfo = document.getElementById("unitInfo");

unitSelect.addEventListener("change", () => {
    const title = unitTitles[unitSelect.value];
    unitInfo.textContent = title || "";
});

const contactForm = document.getElementById("contactForm");
const emailInput = document.getElementById("email");
const messageInput = document.getElementById("message");
const formMessage = document.getElementById("formMsg");

contactForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const email = emailInput.value.trim();
    const text = messageInput.value.trim();

    if (!email || !text) {
        formMessage.textContent = "Please fill in both fields";
        return;
    }

    formMessage.textContent = `Thank you, we will reply to ${email}`;
    contactForm.reset();
});

const marksForm = document.getElementById("marksForm");
const markUnitInput = document.getElementById("markUnit");
const markValueInput = document.getElementById("markValue");
const marksError = document.getElementById("marksError");
const marksList = document.getElementById("marksList");
const marksAverage = document.getElementById("marksAverage");
const overallGrade = document.getElementById("overallGrade");
const markEntries = [];

function renderMarkEntries() {
    marksList.textContent = "";

    for (const entry of markEntries) {
        const item = document.createElement("li");
        item.textContent = `${entry.unit}: ${entry.mark} (${entry.grade})`;
        marksList.appendChild(item);
    }

    const currentAverage = average(markEntries.map((entry) => entry.mark));
    if (currentAverage === null) {
        marksAverage.textContent = "Average mark: No marks yet";
        overallGrade.textContent = "Overall grade: —";
        return;
    }

    marksAverage.textContent = `Average mark: ${currentAverage.toFixed(1)}`;
    overallGrade.textContent = `Overall grade: ${getGrade(currentAverage)}`;
}

marksForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const unit = markUnitInput.value.trim();
    const mark = Number(markValueInput.value);

    if (!unit || !Number.isInteger(mark) || mark < 0 || mark > 100) {
        marksError.textContent = "Enter a unit code and a whole-number mark from 0 to 100.";
        return;
    }

    markEntries.push({ unit, mark, grade: getGrade(mark) });
    marksError.textContent = "";
    renderMarkEntries();
    marksForm.reset();
});
