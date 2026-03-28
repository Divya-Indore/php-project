<!DOCTYPE html>
<html>
<head>
    <title>Phone Style PHP Calculator</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f2f2f2;
            font-family: Arial, sans-serif;
        }

        .calculator {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            padding: 20px;
            width: 260px;
        }

        .display {
            background: #e6e6e6;
            border-radius: 5px;
            padding: 15px;
            font-size: 24px;
            text-align: right;
            margin-bottom: 10px;
            min-height: 40px;
            overflow-x: auto;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-gap: 10px;
        }

        button {
            padding: 20px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover { opacity: 0.8; }
        .btn-number { background: #f2f2f2; }
        .btn-operator { background: #ff9500; color: white; }
        .btn-equal { background: #34c759; color: white; grid-column: span 2; }
        .btn-ac { background: #ff3b30; color: white; grid-column: span 2; }
    </style>
</head>
<body>

<div class="calculator">
    <div class="display">
        <?php
        session_start();
        echo $_SESSION['current'] ?? '0';
        ?>
    </div>
    <form method="post" class="buttons">
        <button name="action" value="AC" class="btn-ac">AC</button>
        <button name="operator" value="/" class="btn-operator">÷</button>
        <button name="operator" value="*" class="btn-operator">×</button>

        <button name="number" value="7" class="btn-number">7</button>
        <button name="number" value="8" class="btn-number">8</button>
        <button name="number" value="9" class="btn-number">9</button>
        <button name="operator" value="-" class="btn-operator">-</button>

        <button name="number" value="4" class="btn-number">4</button>
        <button name="number" value="5" class="btn-number">5</button>
        <button name="number" value="6" class="btn-number">6</button>
        <button name="operator" value="+" class="btn-operator">+</button>

        <button name="number" value="1" class="btn-number">1</button>
        <button name="number" value="2" class="btn-number">2</button>
        <button name="number" value="3" class="btn-number">3</button>
        <button name="action" value="=" class="btn-equal">=</button>

        <button name="number" value="0" class="btn-number">0</button>
        <button name="number" value="." class="btn-number">.</button>
    </form>
</div>

<?php
if(!isset($_SESSION['current'])) $_SESSION['current'] = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['number'])) {
        $_SESSION['current'] .= $_POST['number'];
    } elseif(isset($_POST['operator'])) {
        $_SESSION['current'] .= $_POST['operator'];
    } elseif(isset($_POST['action'])) {
        if($_POST['action'] === 'AC') {
            $_SESSION['current'] = '';
        } elseif($_POST['action'] === '=') {
            try {
                $_SESSION['current'] = eval('return '.$_SESSION['current'].';');
            } catch (Throwable $e) {
                $_SESSION['current'] = 'Error';
            }
        }
    }
    header('Location: '.$_SERVER['PHP_SELF']); // refresh page to show updated display
    exit;
}
?>
</body>
</html>
