<?php
// Recibimos los datos por POST
$D = $_POST['D_mayor'];
$d = $_POST['d_menor'];
$lado = $_POST['lado'];

// Fórmulas del Rombo
$area = ($D * $d) / 2;
$perimetro = 4 * $lado;

// Inyectamos el estilo para el resultado
echo "<link rel='stylesheet' href='style.css'>";

echo "<div class='card'>";
echo "    <h2 style='color: #00d2ff;'>Resultados</h2>";
echo "    <p>Cálculo del Rombo finalizado</p>";
echo "    <div style='background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; text-align: left;'>";
echo "        <p>💎 <b>Área:</b> $area</p>";
echo "        <p>📏 <b>Perímetro:</b> $perimetro</p>";
echo "    </div>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none; display:block;'>Regresar</a>";
echo "</div>";
?>