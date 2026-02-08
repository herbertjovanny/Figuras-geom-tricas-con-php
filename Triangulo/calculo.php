<?php
// Recibimos los datos
$base = $_POST['base'];
$altura = $_POST['altura'];


// Cálculos
$area = ($base * $altura) / 2;
$perimetro = $base * 3;

// Inyectamos el estilo
echo "<link rel='stylesheet' href='style.css'>";

echo "<div class='card'>";
echo "    <h2 style='color: #00d2ff;'>Resultados</h2>";
echo "    <p>Triángulo con Base: <b>$base</b> y Altura: <b>$altura</b></p>";
echo "    <div style='background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; text-align: left;'>";
echo "        <p>📐 <b>Área:</b> $area</p>";
echo "        <p>📏 <b>Perímetro:</b> $perimetro</p>";
echo "    </div>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none; display:block;'>Volver</a>";
echo "</div>";
?>