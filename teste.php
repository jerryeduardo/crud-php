<?php

function media($lista)

{

     $atual = 0;

     for ($i = 0; $i <count($lista); $i++)

     {

              $atual += ($lista[$i] - $atual) / ($i+1);

      }

    return $atual;

}

$a = array(1, 2, 3.5, 7.5);

echo media($a);

?>