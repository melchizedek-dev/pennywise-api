<?php

namespace App\Http\Controllers;

use App\Http\Resources\expenseResource;
use App\Models\expense;
use Auth;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{


    public function store(Request $request)
    {

        $validated = $request->validate([
            "amount" => "required|integer",
            "description" => "required|string",
            "expense_type_id" => "required|integer"
        ]);

        $user_id = Auth::user()->id;

        $expense = expense::create([
            "user_id" => $user_id,
            "amount" => $validated["amount"],
            "description" => $validated["description"],
            "expense_type_id" => $validated["expense_type_id"],
        ]);

        if (!$expense):
            return response()->json([
                "type" => "error",
                "message" => "Failed to create expense"
            ]);
        endif;

        return response()->json([
            "type" => "success",
            "message" => "Expense created succesfully",
            "expense" => new expenseResource($expense)
        ]);


    }

    public function show(expense $post)
    {

    }

    public function update(Request $request, expense $post)
    {


    }

    public function destroy(expense $post)
    {


    }
}



