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
        background:linear-gradient(135deg,#ffd6ea,#ffb8d9,#ffcce9,#ff9ec4);
        background-size:400% 400%;
        animation:bgShift 12s ease infinite;
        font-family:'Poppins',sans-serif;
    }

    @keyframes bgShift{
        0%{background-position:0% 50%;}
        50%{background-position:100% 50%;}
        100%{background-position:0% 50%;}
    }

    .wrap{
        width:360px;
        background:rgba(255,255,255,0.35);
        padding:25px;
        border-radius:28px;
        backdrop-filter:blur(15px) saturate(160%);
        -webkit-backdrop-filter:blur(15px) saturate(160%);
        border:1px solid rgba(255,255,255,0.5);
        box-shadow:0 15px 40px rgba(255,80,150,0.25);
        animation:floatUp 4s ease-in-out infinite alternate;
    }


    .screen{
        width:90%;
        height:70px;
        border:none;
        border-radius:18px;
        margin-bottom:18px;
        font-size:32px;
        font-weight:600;
        text-align:right;
        padding:15px;
        color:#b30057;
        box-shadow:inset 0 0 5px rgba(255,80,150,0.25);
    }

    .grid{
        display:grid;
        grid-template-columns:repeat(4,1fr);
        gap:12px;
    }

    button{
        padding:20px;
        font-size:20px;
        border:none;
        border-radius:15px;
        background:linear-gradient(135deg, #ffb6dd, #ff8cc8, #ff6ab8);
        background-size:200% 200%;
        animation:btnGradient 4s ease infinite;
        color:white;
        font-weight:600;
        cursor:pointer;
        box-shadow:0 6px 14px rgba(255,80,150,0.25);
        transition:0.25s;
    }

    button:hover{
        transform:translateY(-4px);
        box-shadow:0 12px 22px rgba(255,80,150,0.35);
    }

    button:active{
        transform:scale(0.94);
    }

    .op{
        background:linear-gradient(135deg, #ff7ac7, #ff4fb0, #ff2b94);
        background-size:200% 200%;
        animation:btnGradient 4s ease infinite;
    }    
    .eq{
        background:linear-gradient(135deg, #ff4fb0, #ff1a87, #ff0070);
        background-size:200% 200%;
        animation:btnGradient 4s ease infinite;
    }    
    .clear{
        background:linear-gradient(135deg, #ff94d2, #ff6ab8, #ff4fa8);
        background-size:200% 200%;
        animation:btnGradient 4s ease infinite;
    }  
@keyframes btnGradient{
        0%{background-position:0% 50%;}
        50%{background-position:100% 50%;}
        100%{background-position:0% 50%;}
    }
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
