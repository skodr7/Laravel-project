<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    //
    // // إضافة تقييم جديد
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Rating::create([
            'product_id' => $productId,
            'user_id' => Auth::id(),
            'rating_value' => $request->rating,
            'comment' => $request->comment, // حفظ التعليق
        ]);

        return redirect()->route('products.show', $productId)
            ->with('success', 'تم إضافة التقييم بنجاح ✅');

        // return redirect()->back()->with('success', 'تمت إضافة تقييمك مع التعليق 👍');
    }
}




