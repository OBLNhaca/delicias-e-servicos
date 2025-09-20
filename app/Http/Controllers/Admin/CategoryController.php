<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class CategoryController extends Controller
{
    public function index()
    {
        $i          = 0;
        $categories = Category::all();
        if (request()->ajax()) {

            return response()->json($categories);

        }

        return view('admin.categories.index', compact('categories', 'i'));

    }

    public function show(string $id)
    {

        $category = Category::findOrFail($id);

        if(request()->ajax()){
            return response()->json($category);
        }

        return view('admin.categories.show', compact('category'));
        
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        try {

            $validatedData = $request->validate([
                'name' => 'max:100|string|required',
                'description' => 'string|nullable'
            ]);

            $category = Category::create($validatedData);

            if(request()->ajax()){
                return response()->json($category, 201);
            }
            
            return Redirect::route('categories.create')->with('success', 'Categoria registada com sucesso');

        } catch (ValidationException $e) {
            return response()->json([
                'errors' => $e->getMessage()
            ], 422);
        }
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'max:100|string|required',
            'description' => 'string|nullable'
        ]);

        $category = Category::findOrFail($id);
        try {

            $category->name = $request->input('name');
            $category->description = $request->input('description');

            $category->save();

            if(request()->ajax()){
                return response()->json($category, 201);
            }
            return Redirect::route('categories.index')->with('success', 'Dados da categoria actualizadas com sucesso.');

        } catch(ValidationException $e) {
            return response()->json([
                'errors' => $e->getMessage()
            ], 422);
        }
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        if(request()->ajax()){
            return response()->json(['message' => 'Categoria apagada com sucesso.']);
        }

        return Redirect::route('categories.index')->with('success', 'Categoria apagada com sucesso.');
        
    }
}
