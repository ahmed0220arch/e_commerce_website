<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Products;
use App\Models\Cart;



class ProductController extends Controller
{
    // Display all Products
    public function read_product()
    {
        $Products = Products::all();
        return view('admin.read_product', compact('Products'));
    }

    // Show form to create a new product
    public function add_product()
    {
        $categories = Category::all();
        return view('admin.add_product',compact('categories'));
    }

    // Store a new product
    public function create_product(Request $request)
    {
        $product = new Products();
        $product->title = $request->title;
        $product->category_id = $request->category_id;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->Qty = $request->Qty;
        $image = $request->image;
        $photoname = time().'.'.$image->getClientOriginalExtension();
        $image->move('photo_products',$photoname);
        $product->image = $photoname;
        $product->save();
        return redirect()->route('read_product');
    }




    // Show form to edit a product
    public function edit_product($id)
    {
        $product = Products::find($id);
        $categories = Category::all();
        return view('admin.edit_product', compact('product','categories'));
    }

    // Update a product
    public function update_product(Request $request, $id)
    {
        $product = Products::find($id);
        $product->title = $request->title;
        $product->category_id = $request->category_id;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->Qty = $request->Qty;
        $image = $request->image;
        if($image){
            unlink('photo_products/'.$product->image);
            $photoname = time().'.'.$image->getClientOriginalExtension();
            $image->move('photo_products',$photoname);
            $product->image = $photoname;
        }
        $product->save();
        return redirect()->route('read_product');
    }

    // Delete a product
    public function delete_product($id)
    {
        $product = Products::find($id);
        unlink('photo_products/'.$product->image);
        $product->delete();
        return redirect()->back();
    }
    public function frontend_shop(){
        $products = Products::all();
        return view("frontend.shop",compact('products'));
    }
    public function frontend_index(){
        $products = Products::all();
        return view("frontend.index",compact('products'));
    }
    //product details
    public function product_detail($id){
        $product = Products::find($id);
        return view('frontend.product_detail',compact('product'));
    }
    public function add_cart(Request $request, $id){
        if(Auth::id()){
            $user = Auth::User();
            $cart = new Cart();
            $product = Products::find($id);
            $cart->user_id = $user->id;
            $cart->name = $user->name;
            $cart->email = $user->email;
            $cart->product_id = $product->id;
            $cart->price = $product->price * $request->Qty;
            $cart->title = $product->title;
            $cart->image = $product->image;
            $cart->Qty = $request->Qty;
            $cart->save();

            return redirect()->route('show_cart');
        }
        else{
            return redirect()->route('login');
        }
    }
    public function show_cart(){
        if(Auth::id()){
            $user_id = Auth::User();
            $carts = Cart::where('user_id',$user_id->id)->get();
            return view('frontend.cart',compact('carts'));
        }
        else{
            return redirect()->route('login');
        }
    }
    public function remove_cart($id){
        if(Auth::id()){
            $cart = Cart::find($id);
            if($cart && $cart->user_id == Auth::id()){
                $cart->delete();
            }
            return redirect()->back();
        }
        else{
            return redirect()->route('login');
        }
    }
}
