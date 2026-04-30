<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>YSEレジ</title>

<style>
body {
    background: #dcdcdc;
    font-family: Arial, Helvetica, sans-serif;
}

.container {
    width: 320px;
    margin: 40px auto;
    border: solid 2px black;
    padding: 20px;
    background: #fff; /* Thêm nền trắng để nhìn rõ hơn */
}

h1 {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 20px;
    text-align: center;
}

.display {
    background: black;
    color: white;
    height: 50px;
    font-size: 28px;
    text-align: right;
    padding: 10px;
    border: 4px solid #00ff00;
    box-sizing: border-box;
    margin-bottom: 10px;
}

/* Thêm CSS cho các trường nhập liệu mới */
.inputs {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.inputs input {
    height: 30px;
    font-size: 16px;
    padding: 5px;
    border: 1px solid #999;
    box-sizing: border-box;
}

#itemId {
    width: 65%;
}

#quantity {
    width: 30%;
}

.buttons {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
}

button {
    height: 55px;
    font-size: 18px;
    border: 2px solid #999;
    background: #f2f2f2;
    cursor: pointer;
}

button:hover {
    background: #e0e0e0;
}

.equal {
    grid-row: span 2;
}

.wide {
    grid-column: span 2;
}

/* Thêm hiệu ứng màu sắc khi bấm nút (khớp với JS của bạn) */
.active-operator, .active-number {
    background: #ccc;
    border-color: #333;
}
</style>
<script src="main.js" defer></script>

</head>
<body>

    <div class="container">
        <h1>YSEレジ</h1>

        <div id="display" class="display">0</div>
        
        <div class="inputs">
            <input type="text" id="itemId" placeholder="Item ID">
            <input type="number" id="quantity" placeholder="SL" value="1" min="1">
        </div>
        
        <div class="buttons">

            <button onclick="clearDisplay()" class="wide">AC</button>
            <button class="wide" onclick="handleOperator('tax')">税込み</button>

            <button onclick="appendNumber('7', this)">7</button>
            <button onclick="appendNumber('8', this)">8</button>
            <button onclick="appendNumber('9', this)">9</button>
            <button onclick="handleOperator('*', this)">×</button>

            <button onclick="appendNumber('4', this)">4</button>
            <button onclick="appendNumber('5', this)">5</button>
            <button onclick="appendNumber('6', this)">6</button>
            <button onclick="handleOperator('+', this)">＋</button>

            <button onclick="appendNumber('1', this)">1</button>
            <button onclick="appendNumber('2', this)">2</button>
            <button onclick="appendNumber('3', this)">3</button>
            <button class="equal" onclick="calculate()">＝</button>

            <button onclick="appendNumber('0', this)">0</button>
            <button onclick="checkout()">売上</button>
            <button onclick="total()">計上</button>

        </div>
    </div>

</body>
</html>