<!DOCTYPE html>
<html>
<head>
    <title>Edad de La Persona</title>
    <link rel="stylesheet" href="styles_edad.css">
</head>
<body>
    <div class="container">
        <h2>Obtener la edad de una Persona en días, semanas, meses, horas y segundos</h2>
        <form action="calcular_edad.php" method="post">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" required>
            <br><br>
            <input type="submit" value="calcular">
        </form>
    </div>
</body>
</html>