<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{

    public function index()
    {

        $categories=Category::with("posts")->latest()->paginate(10);
        $countposts=DB::table("posts")->count();

        return view("admin.categories.index", compact('categories','countposts'));


    }
    public function create()
    {
       return view("admin.categories.craetecategory");
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name',
        ], [
            'name.required' => 'The category name is required.',
            'name.unique' => 'This category already exists.',
        ]);

        Category::insert(
            [
            "name"=>$request->name,
            "slug"=>Str::slug($request->name)
            ]
            );

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }


    public function edit(string $id)
    {
        $category=Category::find($id);
       return view("admin.categories.Updatecategory",compact("category"));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
        $category=Category::find($id);

        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id
        ], [
            'name.required' => 'The category name is required.',
            'name.unique' => 'This category already exists.',
        ]);

        $category->name=$request->name;
        $category->slug=Str::slug($request->name);
        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }


    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');

    }
}
