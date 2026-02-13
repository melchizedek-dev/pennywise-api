<?php

namespace App\Http\Controllers;

use App\Http\Resources\IncomeResource;
use App\Models\income;
use Auth;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function store(Request $request)
    {

        $validated = $request->validate([
            "amount" => "required|integer",
            "description" => "required|string",
            "income_type_id" => "required|integer"
        ]);

        $user_id = Auth::user()->id;

        $income = income::create([
            "user_id" => $user_id,
            "amount" => $validated["amount"],
            "description" => $validated["description"],
            "income_type_id" => $validated["income_type_id"],
        ]);

        if (!$income):
            return response()->json([
                "type" => "error",
                "message" => "Failed to create income"
            ]);
        endif;

        return response()->json([
            "type" => "success",
            "message" => "income created succesfully",
            "income" => new IncomeResource($income)
        ]);


    }
}
