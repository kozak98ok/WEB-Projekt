<?php

echo "<h1 style='color: #2c3e50;' > Vyhodnoceni pisemneho testu</h1>";

$points = [18,24,12,30,27,9,21,15];

echo "<h2 style='color: #f147e2;'>Zakladni udaje</h2>";

$points[8] = 24;
echo "Celkovy pocet bodu: ". count($points) . "<br>";
echo "Prvni vysledek: " . $points[0] . "<br>";
echo "Posledni vysledek: " .$points[8];

echo "<h2 style='color: #f147e2;'>Seznam vysledku</h2>";

echo "<ol>";
foreach ($points as $point) {
echo "<li>$point bodu</li> ";
}
echo "</ol>";

echo "<h2 style='color: #f147e2;'>Soucet a pruměr</h2>";

$sum = 0;
foreach ($points as $point) {
    $sum += $point;
}
echo  "Celkovy soucet bodu: " . $sum;
$average = $sum / count($points);
$prumer =round($average,2);
echo "<br>Prumer bodu: " . $prumer;

echo "<h2 style='color: #f147e2;'>Uspesnost zaku</h2>";

$splnilo = 0;
$nesplnilo = 0;
foreach ($points as $point) {
    if ($point >= 15) {
        $splnilo++;
    }else $nesplnilo++;
}
echo  "Splnilo: " . $splnilo . " zaku<br>";
echo  "Nesplnilo: " . $nesplnilo . " zaku<br>";

echo "<h2 style='color: #f147e2;'>Vyborni a maximum</h2>";

$vybrny = 0;
$max = 0;
foreach ($points as $point) {
    if ($point >= 25) {
        $vybrny++;
        if ($max < $point){
            $max = $point;
        }

    }
}
echo "Pocet vybornych zaku: " . $vybrny . "<br>";
echo  "Nejvysi dosazeni body: " . $max;