<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Calculadora de Hipotenusa</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #820e4e, #683381);
    color: #f5f5f5;
    margin: 0;
    height: 100vh;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}


.container {
    max-width: 500px;
    background: rgba(255,255,255,0.1);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0,0,0,0.4);
    text-align: center;
}


h2 {
    margin-bottom: 20px;
}


input[type="number"], input[type="submit"] {
    padding: 10px;
    margin: 8px;
    border-radius: 6px;
    border: none;
    width: 140px;
    text-align: center;
}

input[type="number"] {
    background: #f5f5f5;
    color: #333;
}

input[type="submit"] {
    background: #400a46;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

input[type="submit"]:hover {
    background: #2a222b;
    transform: scale(1.05);
}


.result {
    margin-top: 20px;
    background: #e3f2fd;
    padding: 15px;
    border-radius: 8px;
    color: #000;
    font-size: 1.2em;
}


.error {
    margin-top: 20px;
    background: #ffebee;
    padding: 15px;
    border-radius: 8px;
    color: #c62828;
}


.triangle-container {
    margin-top: 40px;
    background: white;
    padding: 15px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="container">
    <h2>Calculadora de Hipotenusa</h2>

    <form method="post">
        <label>Lado A:</label><br>
        <input type="number" name="a" step="any" min="0" required>
        <br>

        <label>Lado B:</label><br>
        <input type="number" name="b" step="any" min="0" required>
        <br><br>

        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = (float)$_POST["a"];
        $b = (float)$_POST["b"];

        if ($a > 0 && $b > 0) {
            $hipotenusa = sqrt(pow($a, 2) + pow($b, 2));
            echo "<div class='result'>La hipotenusa es: " . number_format($hipotenusa, 2) . "</div>";
        } else {
            echo "<div class='error'>Por favor ingresa valores positivos para los lados.</div>";
        }
    }
    ?>
</div>


<div class="triangle-container">
    <img src="triangulo.png" alt="Triángulo rectángulo" width="320">
</div>

</body>
</html>