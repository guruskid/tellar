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

    public function getPrice(Request $request)
    {
        if ($request->ajax()) {
            $productCode = $request->input('productCode');
            $price = Dataprice::where('productCode', $productCode)->value('price');
            return $price;
        }

        return response()->json(['message' => 'Invalid request.'], 400);
    }
}
