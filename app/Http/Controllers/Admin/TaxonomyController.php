<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class TaxonomyController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10, ['*'], 'categories_page');
        $tags = Tag::latest()->paginate(10, ['*'], 'tags_page');
        return view('admin.taxonomies.index', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:' . $request->type,
            'type' => 'required|in:categories,tags'
        ]);

        $model = $request->type === 'categories' ? Category::class : Tag::class;
        $model::create(['name' => $request->name]);

        return back()->with('success', ucfirst(substr($request->type, 0, -1)) . ' created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:' . $request->type . ',name,' . $id,
            'type' => 'required|in:categories,tags'
        ]);

        $model = $request->type === 'categories' ? Category::class : Tag::class;
        $item = $model::findOrFail($id);
        $item->update(['name' => $request->name]);

        return back()->with('success', ucfirst(substr($request->type, 0, -1)) . ' updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:categories,tags'
        ]);

        $model = $request->type === 'categories' ? Category::class : Tag::class;
        $item = $model::findOrFail($id);
        $item->delete();

        return back()->with('success', ucfirst(substr($request->type, 0, -1)) . ' deleted successfully.');
    }
}
