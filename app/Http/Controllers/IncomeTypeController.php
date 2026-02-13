<?php

namespace App\Http\Controllers;

use App\Models\incomeType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IncomeTypeController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            "image" => "required|image|mimes:jpg,jpeg,png|max:200048",
            "name" => "required|string",
        ]);

        $imgUrl = $request->file("image")->store("uploads/income-type", "public");

        $incomeType = incomeType::create([
            "image" => $imgUrl,
            "name" => $validated["name"],
        ]);

        if (!$incomeType):
            return response()->json([
                "type" => "error",
                "message" => "Failed to create income type"
            ]);
        endif;

        return response()->json([
            "type" => "success",
            "message" => "Income type created",
            "income_type" => $incomeType
        ]);
    }
}
