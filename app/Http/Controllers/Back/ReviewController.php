<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        
        $reviews = Review::all();

        return view('back.reviews.index', compact('reviews'));
    }
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        $review->delete();

        return redirect()->route('reviews.index')->with('success', 'Review deleted successfully.');
    }
}
