<?php
// Recolección de datos
$B = $_POST['B_mayor'];
$b = $_POST['b_menor'];
$h = $_POST['altura'];
$c = $_POST['lado_c'];
$d = $_POST['lado_d'];

// Fórmulas matemáticas
$area = (($B + $b) * $h) / 2;
$perimetro = $B + $b + $c + $d;

// Inyección de diseño
echo "<link rel='stylesheet' href='style.css'>";

echo "<div class='card'>";
echo "    <h2 style='color: #00d2ff;'>Resultados</h2>";
echo "    <p>Cálculo de Trapecio completo</p>";
echo "    <div style='background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; text-align: left;'>";
echo "        <p>📐 <b>Área:</b> $area</p>";
echo "        <p>📏 <b>Perímetro:</b> $perimetro</p>";
echo "    </div>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none; display:block;'>Reiniciar</a>";
echo "</div>";
?>