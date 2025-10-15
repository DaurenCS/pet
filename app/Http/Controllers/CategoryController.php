<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();

        $category = Category::create($data);

        return response()->json($category, 201);
    }
    public function getCategories(){
        $categories = Category::query()
            ->get();

        return response()->json($categories);
    }

}
