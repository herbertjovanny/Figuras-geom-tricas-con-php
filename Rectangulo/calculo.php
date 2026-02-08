<?php
// Recibimos los datos del formulario mediante POST
$base = $_POST['base'];
$altura = $_POST['altura'];

// Fórmulas matemáticas
$area = $base * $altura;
$perimetro = 2 * ($base + $altura);

// Inyectamos el CSS para mantener el diseño
echo "<link rel='stylesheet' href='style.css'>";

echo "<div class='card'>";
echo "    <h2 style='color: #00d2ff;'>Resultados</h2>";
echo "    <p style='text-align: left;'>Dimensiones: <b>$base x $altura</b></p>";
echo "    <div style='background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; text-align: left;'>";
echo "        <p>📏 <b>Área:</b> $area</p>";
echo "        <p>🔄 <b>Perímetro:</b> $perimetro</p>";
echo "    </div>";
echo "    <br>";
echo "    <a href='index.html' class='btn-calcular' style='text-decoration:none; display:block;'>Regresar</a>";
echo "</div>";
?>