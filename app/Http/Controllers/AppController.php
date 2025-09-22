<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppController extends Controller
{
    //
    public function one()
    {
        $arr = [];
        for ($i = 1; $i <= 100; $i++) {
            $out = $this->check($i);
            $arr[] = $out;
        }

        return implode(",", $arr);
    }

    private function check(int $num)
    {
        if ($num % 15 == 0) {
            return "Mari Berkarya";
        }

        if ($num % 3 == 0) {
            return "Mari";
        }

        if ($num % 5 == 0) {
            return "Berkarya";
        }

        return $num;
    }


    public function two()
    {
        // OLD

        /* for ($i = 9; $i > 0; $i--) { */
        /*     for ($k = 0; $k < $i; $k++) { */
        /*         echo "_"; */
        /**/
        /*     } */
        /*     for ($j = $i; $j > 0; $j--) { */
        /*         echo "*"; */
        /*     } */
        /**/
        /**/
        /*     echo "<br>"; */
        /* } */


        // FIXED

        $n = 9;

        for ($i = $n; $i >= 1; $i--) {
            for ($k = 0; $k < $n - $i; $k++) {
                echo "&nbsp;"; // ngga bisa pake " ". karena karakter spasi tidak punya width. idk
            }

            for ($j = 0; $j < $i - 1; $j++) {
                echo "*";
            }

            echo "<br>";
        }
    }
}
