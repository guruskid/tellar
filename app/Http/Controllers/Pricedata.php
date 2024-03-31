<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dataprice;

class Pricedata extends Controller
{
    public function index()
    {
        $dataprice = Dataprice::all();
        return view('index', compact('dataprice'));
    }

    public function getPrice()
    {
        if (Request::ajax()) {
            $productCode = Request::input('productCode');
            $price = DataPrice::where('productCode', $productCode)->value('price');
            return $price; // Return price directly
        }
    }
}
