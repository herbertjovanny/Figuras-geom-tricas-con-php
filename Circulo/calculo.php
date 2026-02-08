<?php
// Recibimos el radio
$radio = $_POST['radio'];

// Constante Pi y Cálculos
$pi = pi();
$area = $pi * pow($radio, 2); // pi * r^2
$circunferencia = 2 * $pi * $radio; // 2 * pi * r

// Inyectamos el estilo
echo "<link rel='stylesheet' href='style.css'>";

echo "<div class='card'>";
echo "    <h2 style='color: #00d2ff;'>Círculo</h2>";
echo "    <p>Radio: <b>$radio</b></p>";
echo "    <div style='background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; text-align: left;'>";
echo "        <p>🔴 <b>Área:</b> " . round($area, 2) . "</p>";
echo "        <p>📏 <b>Circunferencia:</b> " . round($circunferencia, 2) . "</p>";
echo "    </div>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none; display:block;'>Calcular otro</a>";
echo "</div>";
?>