<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class ExampleController
{
    public function create()
    {
        return view('example.create');
    }

    public function result(Request $request)
    {
        $n = $request->input('n');

        $seq = [];
        $a = $n;
        $b = $n + 1;

        for ($i = 0; $i < 10; $i++) {
            $seq[] = $a;
            [$a, $b] = [$b, $a + $b];
        }

        return view('example.result', ['seq' => $seq]);
    }


}
