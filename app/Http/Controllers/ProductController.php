<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'name' => ['required', 'min:3'],
            'price' => ['required', 'min:0', 'numeric'],
            'description' => ['nullable', 'min:5'],
            'quantity' => ['required', 'integer', 'min:0']
        ]);

        $product = Product::query()->create([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'description' => $request->description
        ]);

        return response()->json([
            "message" => "category sored successfuly",
            "data" => $product,
        ], 201);
    }

       public function update(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'min:3'],
            'price' => ['required', 'min:0', 'numeric'],
            'description' => ['nullable', 'min:5'],
            'quantity' => ['required', 'integer', 'min:0']
        ]);

        $product = Product::find($id);

        if($product){

            $product->update([
                'name' => $request->name,
                'price' => $request->price,
                'quantity' => $request->quantity,
                'description' => $request->description
            ]);

                return response()->json([
                'message' => 'Book updated successfully',
                'data' => $product
            ], 200);
        }

        else{
               return response()->json([
                'message' => 'product does not found',
            ], 404); 
        }
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        $product->delete();

       return response()->json([
            'message' => 'Book deleted successfully'
        ], 200);
    }

    public function index()
    {
        $product = Product::all();

        return response()->json([
            'message' => 'Books retrieved successfully',
            'data'    => $product
        ], 200);
    }

     public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Book retrieved successfully',
            'data' => $product
        ], 200);
    }
}
