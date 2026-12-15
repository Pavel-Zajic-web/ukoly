<?php
$prices = [450, 1200, 320, 2500, 890, 1500, 3100];

<h2>Zakladni udaje</h2>
$prices[7] = 950;
<p>count($prices) : </p><br>;
echo $prices[0] : <br>;
echo $prices[7] : <br>;

<h2>Tabulka zaznamu</h2>
echo "<table border="1">"
foreach ($prices as $cena => $radek) {
echo "<tr><th>$cena</th><td>$radek</td></tr>";
}
echo "</table>"; 

<h2>Statistika</h2>
echo "<ul>";
foreach($prices as $price){
    
}
echo "</ul>";



<h2>Zpetny vypis</h2>
while($prices>0){
   echo "$prices|"
   $prices--;
}
