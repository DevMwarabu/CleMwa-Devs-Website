<?php

namespace App\Http\Controllers;

use App\Models\FlagshipProduct;

class AppsSolutionsController extends Controller
{
    public function index()
    {
        $solutions = FlagshipProduct::ordered();

        return view('apps-solutions', compact('solutions'));
    }
}
