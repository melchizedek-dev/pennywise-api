<?php

namespace App\Http\Controllers;

use App\Models\expenseType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseTypeController extends Controller
{

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            "image" => "required|image|mimes:jpg,jpeg,png|max:200048",
            "name" => "required|string",
        ]);

        $imgUrl = $request->file("image")->store("uploads/expense-type", "public");

        $expenseType = expenseType::create([
            "image" => $imgUrl,
            "name" => $validated["name"],
        ]);

        if (!$expenseType):
            return response()->json([
                "type" => "error",
                "message" => "Failed to create expense type"
            ]);
        endif;

        return response()->json([
            "type" => "success",
            "message" => "Expense type created",
            "expense_type" => $expenseType
        ]);
    }


}
