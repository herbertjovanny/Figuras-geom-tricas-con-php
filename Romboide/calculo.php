<?php
// Captura de datos
$base = $_POST['base'];
$altura = $_POST['altura'];
$lado = $_POST['lado'];

// Lógica matemática
$area = $base * $altura;
$perimetro = 2 * ($base + $lado);

// Inyección de estilo y respuesta
echo "<link rel='stylesheet' href='style.css'>";

echo "<div class='card'>";
echo "    <h2 style='color: #00d2ff;'>Resultados</h2>";
echo "    <p>Romboide calculado con éxito</p>";
echo "    <div style='background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; text-align: left;'>";
echo "        <p>📐 <b>Área:</b> $area</p>";
echo "        <p>📏 <b>Perímetro:</b> $perimetro</p>";
echo "    </div>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none; display:block;'>Nuevo cálculo</a>";
echo "</div>";
?>