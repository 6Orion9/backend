<?php

namespace App\Http\Controllers;

use App\Models\Scategorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ScategorieController extends Controller
{
    /**
     * Display a listing of subcategories with their parent category.
     */
    public function index(Request $request)
    {
        $query = Scategorie::with('categorie');
    
        // ✅ If a categorie_id is passed, filter by it
        if ($request->has('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }
    
        $subcategories = $query->get()->map(function ($subcategory) {
            $subcategory->subcategory_image_url = $subcategory->subcategory_image
                ? asset('storage/' . $subcategory->subcategory_image)
                : null;
            return $subcategory;
        });
    
        return response()->json($subcategories, 200);
    }

    /**
     * Store a newly created subcategory.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subcategory_name'  => 'required|string|max:100|unique:scategories,subcategory_name',
            'subcategory_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'categorie_id'      => 'required|exists:categories,id'
        ]);

        // Handle image upload
        if ($request->hasFile('subcategory_image')) {
            $path = $request->file('subcategory_image')->store('subcategories', 'public');
            $validated['subcategory_image'] = $path;
        }

        $scategorie = Scategorie::create($validated);

        // Add image URL to response
        $scategorie->subcategory_image_url = $scategorie->subcategory_image 
            ? asset('storage/' . $scategorie->subcategory_image) 
            : null;

        return response()->json([
            'message' => 'Subcategory created successfully',
            'data'    => $scategorie
        ], 201);
    }

    /**
     * Display the specified subcategory with its category.
     */
   public function show($id)
{
    $scategorie = Scategorie::with(['categorie', 'articles'])->findOrFail($id);

    // Add computed image URL (fallback to placeholder if missing)
    $scategorie->subcategory_image_url = $scategorie->subcategory_image
        ? asset('storage/' . $scategorie->subcategory_image)
        : null;

    return response()->json($scategorie, 200);
}
    /**
     * Update the specified subcategory.
     */
    
 public function update(Request $request, $id)
{
    $scategorie = Scategorie::findOrFail($id);

    $validated = $request->validate([
        'subcategory_name'  => 'sometimes|required|string|max:100|unique:scategories,subcategory_name,' . $id,
        'subcategory_image' => 'sometimes|file|image|mimes:jpg,jpeg,png,gif|max:2048',
        'categorie_id'      => 'sometimes|required|exists:categories,id'
    ]);

    // Remove empty values
    $validated = array_filter($validated, fn($value) => $value !== null && $value !== '');

    if ($request->hasFile('subcategory_image')) {
        if ($scategorie->subcategory_image && Storage::disk('public')->exists($scategorie->subcategory_image)) {
            Storage::disk('public')->delete($scategorie->subcategory_image);
        }
        $path = $request->file('subcategory_image')->store('subcategories', 'public');
        $validated['subcategory_image'] = $path;
    }

    if (!empty($validated)) {
        $scategorie->update($validated);
    }

    $scategorie->refresh();

    return response()->json([
        'message' => 'Subcategory updated successfully',
        'data'    => $scategorie
    ]);
}
    /**
     * Display subcategories by category ID.
     */
    public function showByCategory($categoryId)
    {
        $scategories = Scategorie::where('categorie_id', $categoryId)
            ->with(['categorie', 'articles'])
            ->get();

        return response()->json($scategories, 200);
    }
    public function destroy($id){
        try {
            $scategorie=Scategorie::findOrFail($id);
            $scategorie->delete();
            return response()->json("Subcategory deleted successfully");
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'probleme de suppression',
                    'error'   => $e->getMessage()
                ], 500);
            }
    }
}