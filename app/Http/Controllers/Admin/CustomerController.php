<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Review;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = User::query()->where('role', 'customer')->withCount('orders')->latest()->paginate(15);

        return view('admin.customers.index', ['customers' => $customers]);
    }

    public function toggleCustomer(User $user): RedirectResponse
    {
        if (! $user->isAdmin()) {
            $user->update(['is_active' => ! $user->is_active]);
        }

        return back()->with('success', 'Customer status updated.');
    }

    public function destroyCustomer(User $user): RedirectResponse
    {
        if (! $user->isAdmin()) {
            $user->delete();
        }

        return back()->with('success', 'Customer removed.');
    }

    public function subscribers(): View
    {
        return view('admin.customers.subscribers', [
            'subscribers' => Subscriber::query()->latest()->paginate(20),
        ]);
    }

    public function destroySubscriber(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber removed.');
    }

    public function reviews(): View
    {
        return view('admin.customers.reviews', [
            'reviews' => Review::query()->with('product')->latest()->paginate(15),
        ]);
    }

    public function toggleReview(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('success', 'Review approval toggled.');
    }

    public function destroyReview(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }

    public function messages(): View
    {
        return view('admin.customers.messages', [
            'messages' => ContactMessage::query()->latest()->paginate(15),
        ]);
    }

    public function markMessageReplied(ContactMessage $message): RedirectResponse
    {
        $message->update(['status' => 'replied']);

        return back()->with('success', 'Message marked as replied.');
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Message deleted.');
    }
}
