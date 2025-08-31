<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            ['id' => 1, 'name' => 'Pizza', 'price' => 250],
            ['id' => 2, 'name' => 'Burger', 'price' => 150],
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Product created',
            'data' => $request->all()
        ], 201);
    }
}
