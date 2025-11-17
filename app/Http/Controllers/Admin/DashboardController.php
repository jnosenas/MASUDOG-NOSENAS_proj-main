<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSubscription;
use App\Models\SubscriptionPlan;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard with enhanced payment approval statistics
     */
    public function index()
    {
        // Enhanced statistics using improved model methods
        $stats = [
            'total_users' => User::where('role', 'customer')->count(),
            'active_subscriptions' => UserSubscription::active()->count(),
            'total_revenue' => PaymentTransaction::approved()->sum('amount'),
            'revenue_this_month' => PaymentTransaction::approved()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'pending_payments' => UserSubscription::withPendingPayments()->count(),
            'rejected_payments' => UserSubscription::where('payment_status', 'rejected')->count(),
            'expired_subscriptions' => UserSubscription::expired()->count(),
        ];

        $recentUsers = User::where('role', 'customer')
            ->latest()
            ->take(5)
            ->get();

        // Get pending payment subscriptions with enhanced data
        $pendingPayments = UserSubscription::withPendingPayments()
            ->with(['user', 'plan', 'payments'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'pendingPayments'));
    }

    /**
     * Show dedicated pending payments page
     */
    public function pendingPayments()
    {
        $pendingPayments = UserSubscription::withPendingPayments()
            ->with(['user', 'plan', 'payments'])
            ->latest()
            ->get();

        return view('admin.pending-payments', compact('pendingPayments'));
    }

    /**
     * Show all users with subscription information
     */
    public function users()
    {
        $users = User::where('role', 'customer')
            ->with(['subscriptions' => function($query) {
                $query->with('plan');
            }])
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    /**
     * Edit user with enhanced subscription display
     */
    public function editUser(User $user)
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        
        // Get active subscription using enhanced model method
        $activeSub = $user->subscriptions()
            ->active()
            ->latest()
            ->first();

        // Get all user subscriptions with their latest payments
        $allSubscriptions = $user->subscriptions()
            ->with(['plan', 'latestPayment'])
            ->latest()
            ->get();

        return view('admin.edit-user', compact('user', 'plans', 'activeSub', 'allSubscriptions'));
    }

    /**
     * Update user information
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Update user subscription with enhanced validation
     */
    public function updateSubscription(Request $request, User $user)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'action' => 'required|in:add,update',
            'subscription_id' => 'nullable|exists:user_subscriptions,id',
        ]);

        $plan = SubscriptionPlan::find($validated['plan_id']);

        if ($validated['action'] === 'update' && $validated['subscription_id']) {
            // Update existing subscription
            $subscription = UserSubscription::findOrFail($validated['subscription_id']);
            
            // Verify subscription belongs to this user
            if ($subscription->user_id !== $user->id) {
                return back()->with('error', 'Invalid subscription!');
            }

            $subscription->update([
                'plan_id' => $validated['plan_id'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => 'active',
                'payment_status' => 'approved', // Manually created subscriptions are considered approved
            ]);

            $message = 'Subscription updated successfully!';
        } else {
            // Deactivate all previous active subscriptions
            UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->update(['status' => 'cancelled']);

            // Create new subscription
            UserSubscription::create([
                'user_id' => $user->id,
                'plan_id' => $validated['plan_id'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => 'active',
                'payment_status' => 'approved', // Manually created subscriptions are considered approved
            ]);

            $message = 'New subscription added successfully!';
        }

        return redirect()->route('admin.edit-user', $user)
            ->with('success', $message);
    }

    /**
     * Toggle user active status
     */
    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', 'User status updated!');
    }

    /**
     * Delete user (enhanced with cleanup)
     */
    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        // Log user deletion for audit purposes
        Log::info('User deleted', [
            'deleted_user_id' => $user->id,
            'deleted_by' => Auth::id(),
            'user_email' => $user->email
        ]);

        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully!');
    }

    /**
     * Cancel user subscription
     */
    public function cancelSubscription(User $user, UserSubscription $subscription)
    {
        // Verify subscription belongs to this user
        if ($subscription->user_id !== $user->id) {
            return back()->with('error', 'Invalid subscription!');
        }

        // Cancel the subscription using enhanced model
        $subscription->update(['status' => 'cancelled']);

        // Also update related payments
        $subscription->payments()->update(['status' => 'cancelled']);

        return back()->with('success', 'Subscription cancelled successfully!');
    }

    /**
     * View detailed payment transaction information
     */
    public function viewTransaction(PaymentTransaction $transaction)
    {
        $transaction->load(['user', 'subscription.plan', 'approver']);
        
        return response()->json([
            'transaction' => [
                'id' => $transaction->id,
                'user' => $transaction->user->name,
                'user_email' => $transaction->user->email,
                'plan' => optional($transaction->subscription)->plan->name ?? 'Unknown',
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'payment_method' => $transaction->payment_method,
                'transaction_reference' => $transaction->transaction_reference,
                'status' => $transaction->status,
                'approval_status' => $transaction->approval_status,
                'submitted_at' => $transaction->created_at->format('M j, Y g:i A'),
                'approved_at' => $transaction->approved_at?->format('M j, Y g:i A'),
                'approver' => $transaction->approver?->name ?? 'N/A',
                'proof_path' => $transaction->payment_details['proof_path'] ?? null,
                'user_notes' => $transaction->payment_details['user_notes'] ?? null,
                'admin_notes' => $transaction->rejection_reason ?? null,
            ]
        ]);
    }

    /**
     * Get payment approval statistics for dashboard widgets
     */
    public function getPaymentStats()
    {
        $stats = [
            'pending_today' => UserSubscription::withPendingPayments()
                ->whereDate('created_at', today())
                ->count(),
            'pending_this_week' => UserSubscription::withPendingPayments()
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
            'approved_this_month' => UserSubscription::where('payment_status', 'approved')
                ->whereMonth('approved_at', now()->month)
                ->count(),
            'rejected_this_month' => UserSubscription::where('payment_status', 'rejected')
                ->whereMonth('approved_at', now()->month)
                ->count(),
        ];

        return response()->json($stats);
    }
}
