<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function fetch()
    {
        return response()->json([
            'data' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $images = [];

        if ($request->hasFile('product_image')) {
            foreach ($request->file('product_image') as $img) {
                $name = time().'_'.$img->getClientOriginalName();
                $img->move(public_path('uploads'), $name);
                $images[] = $name;
            }
        }

        Product::create([
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'product_description' => $request->product_description,
            'product_image' => $images
        ]);

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        return response()->json(Product::find($id));
    }

    // public function update(Request $request, $id)
    // {
    //     $product = Product::find($id);
    //     $images = $product->product_image ?? [];

    //     if ($request->hasFile('product_image')) {
    //         foreach ($request->file('product_image') as $img) {
    //             $name = time().'_'.$img->getClientOriginalName();
    //             $img->move(public_path('uploads'), $name);
    //             $images[] = $name;
    //         }
    //     }

    //     $product->update([
    //         'product_name' => $request->product_name,
    //         'product_price' => $request->product_price,
    //         'product_description' => $request->product_description,
    //         'product_image' => $images
    //     ]);

    //     return response()->json(['success' => true]);
    // }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        $images = $product->product_image ?? [];

        if ($request->hasFile('product_image')) {

        if ($product->product_image) 
            {
            foreach ($product->product_image as $oldImg) {
                $path = public_path('uploads/' . $oldImg);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }

        $images = [];
        foreach ($request->file('product_image') as $img) {
            $name = time().'_'.$img->getClientOriginalName();
            $img->move(public_path('uploads'), $name);
            $images[] = $name;
        }
    }

    $product->update([
        'product_name' => $request->product_name,
        'product_price' => $request->product_price,
        'product_description' => $request->product_description,
        'product_image' => $images
    ]);

    return response()->json(['success' => true]);
}


    public function destroy($id)
    {
        Product::find($id)->delete();
        return response()->json(['success' => true]);
    }
}
