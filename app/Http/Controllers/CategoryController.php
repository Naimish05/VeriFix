<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        abort_if(! Auth::user()->isAdmin(), 403);

        $ticketCounts = Ticket::selectRaw('Category, COUNT(*) as total')
            ->groupBy('Category')
            ->pluck('total', 'Category');

        $query = Category::orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->get()->map(function ($category) use ($ticketCounts) {
            $category->tickets_count = $ticketCounts[$category->name] ?? 0;

            return $category;
        });

        if ($request->ajax() || $request->boolean('partial')) {
            return view('categories.partials.table', compact('categories'));
        }

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_if(! Auth::user()->isAdmin(), 403);

        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        Category::create([
            'name' => trim($request->name),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Category Added Successfully!']);
        }

        return redirect()->route('categories.index')->with('success', 'Category Added Successfully!');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_if(! Auth::user()->isAdmin(), 403);

        $category->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Category Deleted Successfully!']);
        }

        return redirect()->route('categories.index')->with('success', 'Category Deleted Successfully!');
    }
}
