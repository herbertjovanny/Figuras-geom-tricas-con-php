<?php
// Obtención de datos
$n = $_POST['num_lados'];
$L = $_POST['longitud_lado'];
$ap = $_POST['apotema'];

// Lógica de cálculo
$perimetro = $n * $L;
$area = ($perimetro * $ap) / 2;

// Inyección de CSS
echo "<link rel='stylesheet' href='style.css'>";

echo "<div class='card'>";
echo "    <h2 style='color: #00d2ff;'>Resultados</h2>";
echo "    <p>Polígono de $n lados</p>";
echo "    <div style='background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; text-align: left;'>";
echo "        <p>📏 <b>Perímetro ($n x $L):</b> $perimetro</p>";
echo "        <p>📐 <b>Área:</b> $area</p>";
echo "    </div>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none; display:block;'>Volver</a>";
echo "</div>";
?>