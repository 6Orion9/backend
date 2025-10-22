<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['scategorie.categorie', 'images'])->get();

        return response()->json([
            'message' => 'Articles retrieved successfully',
            'data'    => $articles
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name'   => 'required|string|max:150|unique:articles,product_name',
            'brand'          => 'nullable|string|max:50',
            'model_code'     => 'required|string|max:50|unique:articles,model_code',
            'stock_quantity' => 'required|integer|min:0',
            'price'          => 'required|numeric|min:0',
            'main_image'     => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'scategorie_id'  => 'required|exists:scategories,id',
            'description'    => ['nullable','string'],
        ]);

        if ($request->hasFile('main_image')) {
            $path = $request->file('main_image')->store('articles', 'public');
            $validated['main_image'] = $path;
        }

        $article = Article::create($validated);

        return response()->json([
            'message' => 'Article created successfully',
            'data'    => $article->load(['scategorie.categorie', 'images'])
        ], 201);
    }

    public function show(Article $article)
    {
        return response()->json([
            'message' => 'Article retrieved successfully',
            'data'    => $article->load([
                'scategorie.categorie',
                'images' => function ($q) {
                    $q->orderBy('sort_order')->orderBy('id');
                }
            ])
        ], 200);
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'product_name'   => 'sometimes|required|string|max:150|unique:articles,product_name,' . $article->id,
            'brand'          => 'nullable|string|max:50',
            'model_code'     => 'sometimes|required|string|max:50|unique:articles,model_code,' . $article->id,
            'stock_quantity' => 'sometimes|required|integer|min:0',
            'price'          => 'sometimes|required|numeric|min:0',
            'main_image'     => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'scategorie_id'  => 'sometimes|required|exists:scategories,id',
            'description'    => ['sometimes','nullable','string'],
        ]);

        if ($request->hasFile('main_image')) {
            if ($article->main_image && Storage::disk('public')->exists($article->main_image)) {
                Storage::disk('public')->delete($article->main_image);
            }
            $path = $request->file('main_image')->store('articles', 'public');
            $validated['main_image'] = $path;
        }

        $article->update($validated);

        return response()->json([
            'message' => 'Article updated successfully',
            'data'    => $article->load(['scategorie.categorie', 'images'])
        ], 200);
    }

    public function destroy(Article $article)
    {
        if ($article->main_image && Storage::disk('public')->exists($article->main_image)) {
            Storage::disk('public')->delete($article->main_image);
        }

        $article->delete();

        return response()->json([
            'message' => 'Article deleted successfully'
        ], 200);
    }

    public function simpleSearch(Request $request)
    {
        $query = $request->input('q', '');

        if (empty($query) || strlen($query) < 2) {
            return response()->json([
                'message' => 'No results',
                'data'    => []
            ], 200);
        }

        $articles = Article::with(['scategorie.categorie', 'images'])
            ->where(function ($q) use ($query) {
                $q->where('product_name', 'LIKE', "%{$query}%")
                  ->orWhere('brand', 'LIKE', "%{$query}%")
                  ->orWhere('model_code', 'LIKE', "%{$query}%")
                  ->orWhereHas('scategorie', function ($sub) use ($query) {
                      $sub->where('subcategory_name', 'LIKE', "%{$query}%");
                  })
                  ->orWhereHas('scategorie.categorie', function ($cat) use ($query) {
                      $cat->where('category_name', 'LIKE', "%{$query}%");
                  });
            })
            ->where('stock_quantity', '>', 0)
            ->orderBy('product_name')
            ->limit(10)
            ->get();

        $results = $articles->map(function ($article) {
            return [
                'id'          => $article->id,
                'name'        => $article->product_name,
                'price'       => (float) $article->price,
                'description' => $article->brand ? "Brand: {$article->brand}" : null,
                'image'       => $article->main_image_url
            ];
        });

        return response()->json([
            'message' => 'Articles search results',
            'data'    => $results
        ], 200);
    }

    public function search(Request $request)
    {
        $query = Article::with(['scategorie.categorie', 'images']);

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('product_name', 'LIKE', "%{$keyword}%")
                  ->orWhere('brand', 'LIKE', "%{$keyword}%")
                  ->orWhere('model_code', 'LIKE', "%{$keyword}%")
                  ->orWhereHas('scategorie', function ($sub) use ($keyword) {
                      $sub->where('subcategory_name', 'LIKE', "%{$keyword}%");
                  })
                  ->orWhereHas('scategorie.categorie', function ($cat) use ($keyword) {
                      $cat->where('category_name', 'LIKE', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('scategorie.categorie', function ($cat) use ($request) {
                $cat->where('id', $request->input('category_id'));
            });
        }

        if ($request->filled('subcategory_id')) {
            $query->where('scategorie_id', $request->input('subcategory_id'));
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->input('brand'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        $sortBy    = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->input('per_page', 10);
        $results = $query->paginate($perPage);

        return response()->json([
            'message' => 'Articles search results',
            'data'    => $results
        ], 200);
    }

    public function getByScategorie($id, Request $request)
    {
        $query = Article::with(['images', 'scategorie.categorie'])
            ->where('scategorie_id', $id);

        if ($request->has('exclude')) {
            $query->where('id', '!=', $request->exclude);
        }

        $articles = $query->get();

        return response()->json([
            'message' => 'Articles fetched successfully',
            'data'    => $articles
        ]);
    }
}
