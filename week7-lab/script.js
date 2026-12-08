console.log("Hello from script.js");

const studentName = "Anjela Benson";
const registrationYear = 2024;
let feePaid = 30000;
let registeredForExams = false;

console.log(studentName, typeof studentName);
console.log(registrationYear, typeof registrationYear);
console.log(feePaid, typeof feePaid);
console.log(registeredForExams, typeof registeredForExams);

let unassignedValue;
const emptyValue = null;
console.log("Additional types:", typeof unassignedValue, typeof emptyValue);

console.log('"5" + 3 =', "5" + 3);
console.log('"5" - 3 =', "5" - 3);
console.log('"5" * "2" =', "5" * "2");
console.log("10 / 4 =", 10 / 4);
console.log("10 % 4 =", 10 % 4);
console.log('Number("42") + 8 =', Number("42") + 8);
console.log('parseInt("42 shillings", 10) =', parseInt("42 shillings", 10));
console.log('Number("abc") =', Number("abc"));

const tuitionFee = 45500;
const amountPaid = 30000;
const balance = tuitionFee - amountPaid;
const percentagePaid = ((amountPaid / tuitionFee) * 100).toFixed(1);
const feeMessage =
    `Balance: KES ${balance} (${percentagePaid}% paid)`;
console.log(feeMessage);
document.getElementById("output").textContent = feeMessage;

console.log('5 == "5":', 5 == "5");
console.log('5 === "5":', 5 === "5");
console.log('5 != "5":', 5 != "5");
console.log('5 !== "5":', 5 !== "5");

const age = 20;
const hasId = false;
const adultWithId = age >= 18 && hasId;
const adultOrHasId = age >= 18 || hasId;
const missingId = !hasId;
console.log("18 or older and has ID:", adultWithId);
console.log("18 or older or has ID:", adultOrHasId);
console.log("Does not have ID:", missingId);

const marksToGrade = [-5, 0, 39, 40, 69, 70, 100, 105];

for (const mark of marksToGrade) {
    let grade;

    if (mark < 0 || mark > 100) {
        grade = "Invalid mark";
    } else if (mark >= 70) {
        grade = "A";
    } else if (mark >= 60) {
        grade = "B";
    } else if (mark >= 50) {
        grade = "C";
    } else if (mark >= 40) {
        grade = "D";
    } else {
        grade = "E";
    }

    console.log(`Mark ${mark}: ${grade}`);
}

const eligibilityResults = document.getElementById("eligibility-results");
const examCandidates = [
    { name: "Amina", feePaid: 40000, totalFee: 45500, attendance: 0.8 },
    { name: "Brian", feePaid: 30000, totalFee: 45500, attendance: 0.9 },
    { name: "Cynthia", feePaid: 40000, totalFee: 45500, attendance: 0.6 }
];

for (const candidate of examCandidates) {
    const feePercentage = candidate.feePaid / candidate.totalFee;
    let result;

    if (feePercentage >= 0.75 && candidate.attendance >= 2 / 3) {
        result = "eligible";
    } else {
        result = "not eligible";
    }

    const resultMessage = `${candidate.name}: ${result}`;
    console.log(resultMessage);

    const listItem = document.createElement("li");
    listItem.textContent = resultMessage;
    eligibilityResults.appendChild(listItem);
}

const day = 6;

switch (day) {
    case 1:
        console.log("Monday");
        break;
    case 2:
        console.log("Tuesday");
        break;
    case 3:
        console.log("Wednesday");
        break;
    case 4:
        console.log("Thursday");
        break;
    case 5:
        console.log("Friday");
        break;
    case 6:
    case 7:
        console.log("Weekend");
        break;
    default:
        console.log("Invalid day");
}

const status = balance <= 0 ? "Cleared" : "Owing";
console.log("Fee status:", status);

let tableNumber = 9;

for (let multiplier = 1; multiplier <= 12; multiplier += 1) {
    console.log(`${tableNumber} × ${multiplier} = ${tableNumber * multiplier}`);
}

let sum = 0;
let evenCount = 0;

for (let number = 1; number <= 100; number += 1) {
    sum += number;

    if (number % 2 === 0) {
        evenCount += 1;
    }

    if (number <= 3) {
        console.log("C2 breakpoint:", { number, sum, evenCount });
    }
}

console.log("Sum from 1 to 100:", sum);
console.log("Even numbers from 1 to 100:", evenCount);

let savedAmount = 0;
let months = 0;

while (savedAmount < tuitionFee) {
    savedAmount += 2000;
    months += 1;
}

console.log("Months to reach fee:", months);
console.log("Savings after final month:", savedAmount);

const correctedFee = 45500;
let correctedPaid = 30000;
correctedPaid += 5000;
let correctedCount = 0;

for (let payment = 1; payment <= 10; payment += 1) {
    correctedCount += 1;
}

console.log(
    "Paid:",
    correctedPaid,
    "Balance:",
    correctedFee - correctedPaid,
    "Count:",
    correctedCount
);

const fizzBuzzOutput = document.getElementById("fizzbuzz-output");
const fizzBuzzResults = [];

for (let number = 1; number <= 50; number += 1) {
    let result;

    if (number % 3 === 0 && number % 5 === 0) {
        result = "KibuBungoma";
    } else if (number % 3 === 0) {
        result = "Kibu";
    } else if (number % 5 === 0) {
        result = "Bungoma";
    } else {
        result = number;
    }

    fizzBuzzResults.push(result);
    console.log(result);
}

fizzBuzzOutput.textContent = fizzBuzzResults.join("\n");
