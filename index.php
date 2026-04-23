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
}

h1 {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 20px;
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
    margin-bottom: 15px;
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
</style>
<script src="main.js" defer></script>

</head>
<body>

<div class="container">
    <h1>YSEレジ</h1>

    <div id="display" class="display">0</div>

    <div class="buttons">

        <!-- Hàng 1 -->
        <button onclick="clearDisplay()" class="wide">AC</button>
        <button class="wide" onclick="handleOperator('tax')">税込み</button>

        <!-- Hàng 2 -->
        <button onclick="appendNumber('7', this)">7</button>
        <button onclick="appendNumber('8', this)">8</button>
        <button onclick="appendNumber('9', this)">9</button>
        <button onclick="handleOperator('*', this)">×</button>

        <!-- Hàng 3 -->
        <button onclick="appendNumber('4', this)">4</button>
        <button onclick="appendNumber('5', this)">5</button>
        <button onclick="appendNumber('6', this)">6</button>
        <button onclick="handleOperator('+', this)">＋</button>

        <!-- Hàng 4 -->
        <button onclick="appendNumber('1', this)">1</button>
        <button onclick="appendNumber('2', this)">2</button>
        <button onclick="appendNumber('3', this)">3</button>
        <button class="equal" onclick="calculate()">＝</button>

        <!-- Hàng 5 -->
        <button onclick="appendNumber('0', this)">0</button>
        <button onclick="checkout()">売上</button>
        <button onclick="total()">計上</button>

    </div>
</div>

</body>
</html>