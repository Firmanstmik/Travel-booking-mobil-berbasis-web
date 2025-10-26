<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::latest()->paginate(6);
        return view('front.rental.index', compact('cars'));
    }
    public function detail($slug)
    {
        $car = Car::with(['galleries', 'reviews.user'])->where('slug', $slug)->firstOrFail();

        return view('front.rental.detail', compact('car'));
    }
    public function booking()
    {
        return view('front.rental.book');
    }
    public function showByCategory($slug)
    {
        $category = Category::where('slug', $slug)->first();

        if (!$category) {
            
            abort(404);
        }
        $cars = Car::whereHas('category', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })
            ->with(['category', 'reviews' => function ($query) {
                $query->select('car_id', DB::raw('avg(rating) as average_rating'))
                    ->groupBy('car_id');
            }])
            ->paginate(6); 
        foreach ($cars as $car) {
            $car->average_rating = $car->reviews->isNotEmpty() ? $car->reviews[0]->average_rating : null;
        }

        return view('front.rental.byslug', compact('cars', 'category'));
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'car_id' => 'required|exists:cars,id',
            'province' => 'required|string',
            'regency' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
            'pickup_location' => 'required|string|max:255',
            'pickup_date' => 'required|date',
            'car_price' => 'required|numeric',
        ]);

        CarRequest::create($validatedData);

        return redirect()->back()->with('success', 'Review submitted successfully!');
    }
}

