<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return back()->with('error', 'First Login!');
        }

        // 2. Form Data Validation
        $request->validate([
            'product_id' => 'required|exists:tbl_products,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:191',
            'comment' => 'required|string|min:5',
        ]);

        try {
            // 3. Database mein entry
            Review::create([
                'product_id' => $request->product_id,
                'user_id' => Auth::id(),
                'rating' => $request->rating,
                'title' => $request->title,
                'comment' => $request->comment,
                'is_approved' => 1,
            ]);

            return back()->with('success', 'Thanks! Your Review has been submitted.');

        } catch (\Exception $e) {
            // Agar koi technical error aaye
            // return back()->with('error', 'There is an issue: ' . $e->getMessage());
            dd($e->getMessage());
            die();
        }
    }
}
