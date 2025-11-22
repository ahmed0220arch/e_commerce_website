<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // Display all categories
    public function read_category()
    {
        $categories = Category::all();
        return view('admin.read_category', compact('categories'));
    }

    // Show form to create a new category
    public function add_category()
    {
        return view('admin.add_category');
    }

    // Store a new category
    public function create_category(Request $request)
    {
        $category = new Category();
        $category->category_name = $request->category_name;
        $category->save();
        return redirect()->route('read_category');
    }




    // Show form to edit a category
    public function edit_category($id)
    {
        $category = Category::find($id);
        return view('admin.edit_category', compact('category'));
    }

    // Update a category
    public function update_category(Request $request, $id)
    {
        $category = Category::find($id);
        $category->category_name =$request->category_name;
        $category->save();
        return redirect()->route('read_category');
    }

    // Delete a category
    public function delete_category($id)
    {
        $category = Category::find($id);
        $category->delete();
        return redirect()->back();
    }
}
