<?php

function param(...$param): void
{
    for($i = 0; $i < count(value: $param); $i++)
    {
        var_dump(value: $param[$i]);
    }

    // foreach($param as $p)
    // {
    //     if(is_array(value: $p))
    //     {
    //         foreach($p as $k => $v)
    //         {
    //            echo $k . " -> " . $v . PHP_EOL; 
    //         }
    //     }else{
    //         echo $p . PHP_EOL;
    //     }
    // }
}

param(1);
param(1,2,3);
param(['nom' => 'Tano', 'age' => 36]);
param('Papa', 'Maman');