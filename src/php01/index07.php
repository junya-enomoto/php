<?php
function triangle($a, $b)
{
    $mt = $a * $b / 2 ;
    echo "三角形の面積は" . $mt;
}
echo(triangle(5, 8)) . "<br />";

function squer($c, $d)
{
    $ms = $c * $d ;
    echo "四角形の面積は" . $ms;
}
echo(squer(625,78)) . "<br />";

function daikei($e, $f, $g)
{
    $wt = $e / 2 + $f /2 ;
    $mennseki = $wt * $g;
    echo $mennseki;
}
echo(daikei(5, 4, 9));