<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleImageController extends Controller
{
    // List images for an article
    public function index(Article $article)
    {
        return response()->json(
            $article->images()->orderBy('sort_order')->orderBy('id')->get()
        );
    }

    // Show a single image
    public function show(Article $article, ArticleImage $image)
    {
        abort_unless($image->article_id === $article->id, 404);
        return response()->json($image);
    }

    // Store a new image
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'url'        => 'nullable|string',
            'caption'    => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_main'    => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['url'] = $request->file('image')->store('article_images', 'public');
        }

        if (empty($validated['url'])) {
            return response()->json(['message' => 'Provide image file or url'], 422);
        }

        $validated['article_id'] = $article->id;

        if (!empty($validated['is_main'])) {
            $article->images()->update(['is_main' => false]);
        }

        $image = ArticleImage::create($validated);

        return response()->json([
            'message' => 'Article image created successfully',
            'data'    => $image
        ], 201);
    }

    // Update image metadata
    public function update(Request $request, Article $article, ArticleImage $image)
    {
        abort_unless($image->article_id === $article->id, 404);

        $validated = $request->validate([
            'caption'    => ['nullable','string','max:255'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_main'    => ['nullable','boolean'],
        ]);

        if (!empty($validated['is_main'])) {
            $article->images()->update(['is_main' => false]);
        }

        $image->update($validated);

        return response()->json($image);
    }

    // Delete image
    public function destroy(Article $article, ArticleImage $image)
    {
        abort_unless($image->article_id === $article->id, 404);

        if ($image->url && Storage::disk('public')->exists($image->url)) {
            Storage::disk('public')->delete($image->url);
        }

        $image->delete();

        return response()->json(null, 204);
    }
}

