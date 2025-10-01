<?php

namespace App\Http\Controllers;

use App\Models\Coverter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CoverterController extends Controller
{
    public function index(): View
    {
        return view("index");
    }

    public function store(Request $request): View
    {
        $request->validate([
            "amount" => "numeric|min:1|required",
            "from_currency" => "string|required",
            "to_currency" => "string|required"
        ]);

        $amount = $request->amount;
        $from_currency = $request->from_currency;
        $to_currency = $request->to_currency;

        $converter = new Coverter();
        $result = $converter->convert($amount, $from_currency, $to_currency);
        
        return view("index", compact('result', 'amount', 'from_currency', 'to_currency'));
    }
}
