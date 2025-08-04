<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\product;
use Illuminate\Http\Request;
use Storage;

class ProductController extends Controller
{
    public function index()
    {
        $product = product::latest()->get();
        $res     = [
            'success' => true,
            'data'    => $product,
            'message' => 'List Product',
        ];
        return response()->json($res, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product              = new product;
        $product->name        = $request->name;
        $product->description = $request->description;
        $product->price       = $request->price;

        // upload image
        if ($request->hasFile('image')) {
            $path           = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        // buat response
        $res = [
            'success' => true,
            'data'    => $product,
            'message' => 'Store Product',
        ];
        return response()->json($res, 201);
    }

    public function show($id)
    {
        $product = product::find($id);
        if (! $product) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $product,
            'message' => 'Show Data',
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product              = product::find($id);
        $product->name        = $request->name;
        $product->description = $request->description;
        $product->price       = $request->price;

        // upload image
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                // hapus foto sebelumnya
                Storage::disk('public')->delete($product->image);
            }
            // upload foto baru
            $path           = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        // buat response
        $res = [
            'success' => true,
            'data'    => $product,
            'message' => 'Update Product',
        ];
        return response()->json($res, 201);
    }

    public function destroy($id)
    {
        $product = product::find($id);
        if (! $product) {
            return response()->json(['message' => 'Data Not Found'], 404);
        }

        // delete image di storage
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data Deleted',
        ], 200);
    }
}
