<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function destroy($id, Request $request){
        $user=$request->user();
        $product=Product::find($id);

        if($product->userid==$user->id){
            $product->delete();
            return response()->json('product deleted successfully',200);

        }
        else{
            return response()->json("این کاربر به این محصول دسترسی ندارد");
        }

    }
}
