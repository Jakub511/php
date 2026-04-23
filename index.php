<?php
for ($i = 1; $i <= 100; $i++) {
    echo $i;
}
?>

<?php
for ($i = 1; $i <= 100; $i++){
    if ($i<=50){
        echo $i;
    }
    else {
        echo "hodně";}}
?>

<?php
for ($i = 1; $i <= 100; $i++) {
    if ($i % 2 == 0)
        echo $i;
}
?>

<?php
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 == 0)
        {echo $i;}
}
?>

<?php
for ($i = 1; $i <= 100; $i++) {
    if ($i % 15 == 0)
        {echo "prásk";}
    elseif ($i % 3 == 0)
        {echo "bum";}
    elseif ($i % 5 == 0)
        {echo "prásk";}
    else {echo "$i";}
}
?>

/*<?php
$zvirata = ["žralok", "klokan", "koala", "krokodýl", "kobra", "gepard", "myš", "brhlík"];
foreach ($zvirata as $zvire) {
    echo $zvire;
}
?>*/

<?php
$zvirata = ["žralok", "klokan", "koala", "krokodýl", "kobra", "gepard", "myš", "brhlík"];
foreach ($zvirata as $zvire) {
    if (strlen($zvire)>5) 
        echo strtoupper("$zvire");
    else 
        echo $zvire;
    }
?>

<br>

<?php 
$jmeno = "Jakub" ;
$vek = "sestnact" ;
echo "Ahoj, jmenuji se $jmeno a je mi $vek.";
?>

<br>

<?php
$i = rand(1, 6);
echo $i;
?>

<br>

<?php
$podmet = ["Kočka", "Pes", "Veverka"];
$prisudek = ["jí", "vidí", "nese"];
$predmet = ["jablko", "batoh", "list"];
$a = rand(0,2);
$b = rand(0,2);
$c = rand(0,2);
echo $podmet[$a]."".$prisudek[$b]."".$predmet[$c];
?>