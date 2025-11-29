<?php
$result = "";
$display = isset($_POST['display']) ? $_POST['display'] : "";

if (isset($_POST['btn'])) {
    $btn = $_POST['btn'];

    if ($btn === 'C') {
        $display = "";
    } elseif ($btn === '=') {
        try {
            $result = eval("return " . $display . ";");
            $display = $result;
        } catch (Throwable $e) {
            $display = "Error";
        }
    } else {
        $display .= $btn;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pink Aesthetic Calculator</title>
<style>
    body{
        margin:0;
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background:linear-gradient(135deg, #ffe0f0, #ffc4e3);
        font-family:Arial, sans-serif;
    }
    .wrap{
        width:340px;
        background:white;
        padding:20px;
        border-radius:20px;
        box-shadow:0 10px 25px rgba(255,100,160,0.25);
        border:2px solid #ffb3d7;
    }
    .screen{
        width:100%;
        height:60px;
        background:#ffe6f2;
        border:none;
        border-radius:12px;
        margin-bottom:15px;
        font-size:28px;
        text-align:right;
        padding:10px;
        box-sizing:border-box;
        color:#b3005c;
    }
    .grid{
        display:grid;
        grid-template-columns:repeat(4, 1fr);
        gap:10px;
    }
    button{
        padding:18px;
        font-size:18px;
        border:none;
        border-radius:12px;
        cursor:pointer;
        background:#ff99c8;
        color:white;
        font-weight:bold;
        transition:0.15s;
    }
    button:active{transform:scale(0.95)}
    .op{background:#ff5fa2}
    .eq{background:#ff2d87}
    .clear{background:#ff7fbf}
</style>
</head>
<body>

<div class="wrap">
    <form method="post">
        <input class="screen" type="text" name="display" readonly value="<?php echo $display; ?>">

        <div class="grid">
            <button name="btn" value="7">7</button>
            <button name="btn" value="8">8</button>
            <button name="btn" value="9">9</button>
            <button class="op" name="btn" value="/">÷</button>

            <button name="btn" value="4">4</button>
            <button name="btn" value="5">5</button>
            <button name="btn" value="6">6</button>
            <button class="op" name="btn" value="*">×</button>

            <button name="btn" value="1">1</button>
            <button name="btn" value="2">2</button>
            <button name="btn" value="3">3</button>
            <button class="op" name="btn" value="-">−</button>

            <button name="btn" value="0">0</button>
            <button name="btn" value=".">.</button>
            <button class="clear" name="btn" value="C">C</button>
            <button class="op" name="btn" value="+">+</button>

            <button class="eq" name="btn" value="=" style="grid-column: span 4; padding:18px;">=</button>
        </div>
    </form>
</div>

</body>
</html>