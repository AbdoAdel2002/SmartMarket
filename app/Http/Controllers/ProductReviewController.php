<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        if (! Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar'
                    ? 'يرجى تسجيل الدخول أولاً'
                    : 'Please login first',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ], [
            'rating.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار تقييم'
                : 'Please select a rating',
            'rating.min' => app()->getLocale() === 'ar'
                ? 'التقييم يجب أن يكون من 1 إلى 5'
                : 'Rating must be between 1 and 5',
            'rating.max' => app()->getLocale() === 'ar'
                ? 'التقييم يجب أن يكون من 1 إلى 5'
                : 'Rating must be between 1 and 5',
            'comment.max' => app()->getLocale() === 'ar'
                ? 'التعليق لا يتجاوز 2000 حرف'
                : 'Comment cannot exceed 2000 characters',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $review = ProductReview::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id' => Auth::id(),
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
                'is_visible' => true,
            ]
        );

        $review->load('user');

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'ar'
                ? 'تم حفظ تقييمك بنجاح'
                : 'Your review has been saved',
            'review' => [
                'id' => $review->id,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'user' => [
                    'name' => $review->user->name,
                ],
                'created_at' => $review->created_at->diffForHumans(),
            ],
        ]);
    }

    public function update(Request $request, ProductReview $review)
    {
        if (! Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar'
                    ? 'يرجى تسجيل الدخول أولاً'
                    : 'Please login first',
            ], 401);
        }

        if ($review->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar'
                    ? 'ليس لديك صلاحية تعديل هذا التقييم'
                    : 'You are not authorized to edit this review',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ], [
            'rating.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار تقييم'
                : 'Please select a rating',
            'rating.min' => app()->getLocale() === 'ar'
                ? 'التقييم يجب أن يكون من 1 إلى 5'
                : 'Rating must be between 1 and 5',
            'rating.max' => app()->getLocale() === 'ar'
                ? 'التقييم يجب أن يكون من 1 إلى 5'
                : 'Rating must be between 1 and 5',
            'comment.max' => app()->getLocale() === 'ar'
                ? 'التعليق لا يتجاوز 2000 حرف'
                : 'Comment cannot exceed 2000 characters',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'ar'
                ? 'تم تحديث التقييم بنجاح'
                : 'Your review has been updated',
            'review' => [
                'id' => $review->id,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'user' => [
                    'name' => $review->user->name,
                ],
                'created_at' => $review->created_at->diffForHumans(),
            ],
        ]);
    }

    public function destroy(ProductReview $review)
    {
        if (! Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar'
                    ? 'يرجى تسجيل الدخول أولاً'
                    : 'Please login first',
            ], 401);
        }

        if ($review->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar'
                    ? 'ليس لديك صلاحية حذف هذا التقييم'
                    : 'You are not authorized to delete this review',
            ], 403);
        }

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'ar'
                ? 'تم حذف التقييم بنجاح'
                : 'Your review has been deleted',
        ]);
    }
}