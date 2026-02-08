<?php
// Recibimos el valor del formulario
$lado = $_POST['lado'];

// Lógica matemática
$area = $lado * $lado;
$perimetro = $lado * 4;

// Respondemos con el diseño inyectado
echo "<link rel='stylesheet' href='style.css'>";
echo "<div class='card'>";
echo "    <h2 style='color: #e94560;'>Cálculo Finalizado</h2>";
echo "    <p>Lado ingresado: <strong>$lado</strong></p>";
echo "    <hr style='border: 0.5px solid #0f3460;'>";
echo "    <p>El Área es: <strong>$area</strong></p>";
echo "    <p>El Perímetro es: <strong>$perimetro</strong></p>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none;'>Nuevo Cálculo</a>";
echo "</div>";
?>