let currentInput = "";
let previousInput = "";
let operator = null;
let shouldResetScreen = false;
let totalAmount = 0; // dùng cho 計上 (total)

const display = document.getElementById('display');

function resetAllButtonStyles() {
    document.querySelectorAll('button').forEach(btn => {
        btn.classList.remove('active-operator', 'active-number');
    });
}

function appendNumber(number, element) {
    if (element) {
        document.querySelectorAll('.active-number')
            .forEach(btn => btn.classList.remove('active-number'));
        element.classList.add('active-number');
    }

    if (display.innerText === "0" || shouldResetScreen) {
        display.innerText = number;
        shouldResetScreen = false;
    } else {
        display.innerText += number;
    }

    currentInput = display.innerText;
}

function handleOperator(op, element) {

    // ===== TAX (税込み) =====
    if (op === 'tax') {
        let value = parseFloat(display.innerText);
        if (isNaN(value)) return;

        value = Math.floor(value * 1.1);
        display.innerText = value;
        currentInput = value.toString();
        shouldResetScreen = true;
        return;
    }

    // Nếu đã có phép tính trước đó
    if (operator !== null && !shouldResetScreen) {
        calculate();
    }

    resetAllButtonStyles();
    if (element) element.classList.add('active-operator');

    previousInput = display.innerText;
    operator = op;
    shouldResetScreen = true;
}

function calculate() {
    if (operator === null) return;

    const prev = parseFloat(previousInput);
    const current = parseFloat(display.innerText);

    if (isNaN(prev) || isNaN(current)) return;

    let result;

    switch (operator) {
        case '+': result = prev + current; break;
        case '-': result = prev - current; break;
        case '*': result = prev * current; break;
        case '/':
            if (current === 0) {
                alert("0で割ることはできません");
                return;
            }
            result = prev / current;
            break;
        default: return;
    }

    display.innerText = result;
    previousInput = result.toString();
    operator = null;
    shouldResetScreen = true;
    resetAllButtonStyles();
}

function clearDisplay() {
    display.innerText = "0";
    currentInput = "";
    previousInput = "";
    operator = null;
    shouldResetScreen = false;
    resetAllButtonStyles();
}

// ===== 計上 (Total) =====
function total() {
    const value = parseFloat(display.innerText);
    if (isNaN(value)) return;

    totalAmount += value;
    display.innerText = totalAmount;
    shouldResetScreen = true;
}

// ===== 売上 (Checkout) =====
function checkout() {

    const itemInput = document.getElementById('itemId');
    const qtyInput = document.getElementById('quantity');

    if (!itemInput) {
        alert("Item ID not found!");
        return;
    }

    const itemId = itemInput.value.trim();
    if (itemId === "") {
        alert("Vui lòng nhập Item ID!");
        return;
    }

    const formData = new FormData();
    formData.append('item_id', itemId);
    formData.append('result', display.innerText);

    fetch('save_calculation.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        alert("✅ Lưu thành công");
        itemInput.value = "";
        if (qtyInput) qtyInput.value = "1";
    })
    .catch(err => {
        alert("ERROR");
        console.error(err);
    });
}