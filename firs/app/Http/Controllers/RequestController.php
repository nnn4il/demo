<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index()
    {
        $requests = Auth::user()->requests()->latest()->get();

        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        return view('requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_name' => ['required', 'string', 'max:200'],
            'desired_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', 'in:cash,card,installment'],
        ]);

        Auth::user()->requests()->create([
            ...$data,
            'status' => 'new',
        ]);

        return redirect()->route('requests.index')->with('success', 'Заявка создана');
    }

    public function review(Request $request, EnrollmentRequest $enrollmentRequest)
    {
        if ($enrollmentRequest->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$enrollmentRequest->canLeaveReview()) {
            return back()->withErrors(['review' => 'Отзыв можно оставить только после завершения обучения']);
        }

        $data = $request->validate([
            'review' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $enrollmentRequest->update([
            'review' => $data['review'],
            'review_published_at' => now(),
        ]);

        return back()->with('success', 'Отзыв сохранён');
    }
}
