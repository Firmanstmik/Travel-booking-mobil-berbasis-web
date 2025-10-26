<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $search = $request->input('search');
        $blogsByCategory = [];
        $currentCategoryId = null;

        // Check if categories exist before accessing first()
        if ($categories->isNotEmpty()) {
            $currentCategoryId = $request->get('category_id', $categories->first()->id);
            
            foreach ($categories as $category) {
                $query = Blog::with('category')->where('category_id', $category->id);

                if ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                }

                $blogsByCategory[$category->id] = $query->paginate(9);
            }
        } else {
            // If no categories exist, show all blogs without category filtering
            $query = Blog::with('category');
            
            if ($search) {
                $query->where('title', 'like', '%' . $search . '%');
            }
            
            $blogsByCategory['all'] = $query->paginate(9);
        }

        return view('front.blog.index', [
            'categories' => $categories,
            'blogsByCategory' => $blogsByCategory,
            'currentCategoryId' => $currentCategoryId,
            'search' => $search, 
        ]);
    }


    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        $relatedBlogs = Blog::where('id', '!=', $blog->id)
            ->where('category_id', $blog->category_id) 
            ->limit(3) 
            ->get();

        return view('front.blog.detail', compact('blog', 'relatedBlogs'));
    }
}
