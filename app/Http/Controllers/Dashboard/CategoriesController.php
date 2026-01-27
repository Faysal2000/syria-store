<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Rules\FilterRule;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Controllers\Dashboard\Str;
class CategoriesController extends Controller
{
    public function index()
    {
        // $categories = Category::all();
        return view('dashboard.pages.categories.index', [
            'all_categories' => Category::where('status', '=', 'active')->get()
        ]);
    }

    public function create()
    {
        $category = new Category();
        return view('dashboard.pages.categories.create', ['category' => $category]);

    }

    // public function store(Request $request)
    // {
    //     $category = new Category();
    //     $category->name = $request->name;
    //     $category->description = $request->description;
    //     $category->save();

    //     return view('dashboard.pages.categories.index');


    // }



    public function store(Request $request)
    {


        $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'between:2,100',
                    'filter'

                    // new FilterRule()
                    //     function ($attribute, $value, $fail) {

                    //         if ($value === 'dog') {
                    //             $fail("This {$attribute} is not allowed");
                    //         }
                    //     }
                    // ],
                ],

                'description' => [
                    'required',
                    'string',
                    'between:2,100',
                    'filter'
                ],
                'status' => 'required|in:active,inactive'

            ]
        );

        $category = new Category();
        $category->name = $request->name;
        $category->slug = \Illuminate\Support\Str::slug($request->name);
        $category->description = $request->description;
        $category->status = $request->status;
        $category->save();

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully');
    }




    public function edit($id)
    {
        $category = Category::find($id);
        return view('dashboard.pages.categories.edit', compact('category'));

    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        $category->name = $request->name;
        $category->slug = \Illuminate\Support\Str::slug($request->name);
        $category->description = $request->description;
        $category->save();
        return redirect()->route('categories.index')->with('update', 'Category updated successfully');
        ;


    }

    public function destroy($id)
    {
        $category = Category::find($id)->delete();
        return redirect()->route('categories.index')->with('delete', 'Category deleted successfully');
        ;

    }


}