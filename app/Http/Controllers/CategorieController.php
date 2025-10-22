<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategorieController extends Controller
{
    /**
     * Display a listing of categories with their subcategories.
     */
    public function index()
    {
        $categories = Categorie::with('scategories')->get()->map(function ($category) {
            $category->category_image_url = $category->category_image 
                ? asset('storage/' . $category->category_image) 
                : null;
            return $category;
        });

        return response()->json($categories, 200);
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name'  => 'required|string|max:100|unique:categories,category_name',
            'category_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240'
        ]);

        // Handle image upload
        if ($request->hasFile('category_image')) {
            $path = $request->file('category_image')->store('categories', 'public');
            $validated['category_image'] = $path;
        }

        $categorie = Categorie::create($validated);

        // Add image URL to response
        $categorie->category_image_url = $categorie->category_image 
            ? asset('storage/' . $categorie->category_image) 
            : null;

        return response()->json([
            'message' => 'Category created successfully',
            'data'    => $categorie
        ], 201);
    }

    /**
     * Display the specified category with its subcategories.
     */
    public function show($id)
{
    // Eager-load scategories in one go
    $categorie = Categorie::with('scategories')->findOrFail($id);

    // Add computed image URL (fallback to placeholder if missing)
    $categorie->category_image_url = $categorie->category_image
        ? asset('storage/' . $categorie->category_image)
        : asset('assets/placeholder-category.jpg');

    return response()->json($categorie, 200);
}

    /*
     Update the specified category.
    */
    public function update(Request $request, $id)
    {
        try {
            $categorie = Categorie::findOrFail($id);
    
            $validated = $request->validate([
                'category_name'  => 'sometimes|required|string|max:100|unique:categories,category_name,' . $id,
                'category_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240'
            ]);
            // Handle image upload if present
            if ($request->hasFile('category_image')) {
                if ($categorie->category_image && Storage::disk('public')->exists($categorie->category_image)) {
                    Storage::disk('public')->delete($categorie->category_image);
                }
    
                $path = $request->file('category_image')->store('categories', 'public');
                $validated['category_image'] = $path;
            }
    
            if (!empty($validated)) {
                $categorie->update($validated);
            }
            // Add image URL for frontend
            $categorie->category_image_url = $categorie->category_image
                ? asset('storage/' . $categorie->category_image)
                : null;
    
            return response()->json([
                'message' => 'Category updated successfully',
                'data'    => $categorie->fresh()
            ], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'probleme de modification',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

     /* Remove the specified category.
     */
    public function destroy($id)
    {
        try {
            $categorie=Categorie::findOrFail($id);
            $categorie->delete();
            return response()->json("Category deleted successfully");
            } catch (\Exception $e) {
            return response()->json("Problem deleting category");
            }
    }
    
}

