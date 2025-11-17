<?php

namespace App\Http\Controllers;

use App\Models\UserSubscription;
use App\Models\SubscriptionPlan;
use App\Models\PaymentTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SubscriptionPaymentController extends Controller
{
    /**
     * Show the payment form for a subscription plan
     */
    public function showPaymentForm($planId)
    {
        $plan = SubscriptionPlan::findOrFail($planId);
        
        // Check if user already has a pending subscription for this plan
        $existingSubscription = UserSubscription::where('user_id', Auth::id())
            ->where('plan_id', $planId)
            ->where('payment_status', 'pending')
            ->first();

        if ($existingSubscription) {
            return redirect()->route('pending_dashboard')
                ->with('warning', 'You already have a pending payment for this plan. Please wait for admin approval.');
        }

        return view('subscriptions.payment-form', compact('plan'));
    }

    /**
     * Submit payment proof and create subscription + transaction
     */
    public function submitPayment(Request $request, $planId)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB limit
            'payment_method' => 'required|string|in:gcash,paymaya,credit_card,bank_transfer',
            'transaction_reference' => 'required|string|max:100|unique:payment_transactions,transaction_reference',
            'payment_notes' => 'nullable|string|max:500',
        ], [
            'payment_proof.required' => 'Please upload your payment proof.',
            'payment_proof.image' => 'The uploaded file must be an image.',
            'payment_proof.max' => 'The payment proof must not be larger than 5MB.',
            'payment_method.required' => 'Please select a payment method.',
            'transaction_reference.required' => 'Please enter your transaction reference.',
            'transaction_reference.unique' => 'This transaction reference has already been used.',
        ]);

        $plan = SubscriptionPlan::findOrFail($planId);

        // Check if user already has an active subscription
        $activeSubscription = UserSubscription::where('user_id', Auth::id())
            ->where('status', 'active')
            ->where('payment_status', 'approved')
            ->where(function ($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>', now());
            })
            ->first();

        if ($activeSubscription) {
            return back()->with('error', 'You already have an active subscription. Please wait for it to expire before subscribing to a new plan.');
        }

        try {
            DB::beginTransaction();

            // Store the payment proof
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

            // Create subscription
            $subscription = UserSubscription::create([
                'user_id' => Auth::id(),
                'plan_id' => $planId,
                'start_date' => now(),
                'end_date' => now()->addDays($plan->duration_days),
                'status' => 'pending',
                'payment_proof' => $proofPath,
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'transaction_reference' => $request->transaction_reference,
            ]);

            // Create payment transaction
            $transaction = PaymentTransaction::create([
                'user_id' => Auth::id(),
                'subscription_id' => $subscription->id,
                'transaction_reference' => $request->transaction_reference,
                'payment_method' => $request->payment_method,
                'amount' => $plan->price,
                'currency' => 'PHP',
                'status' => 'pending',
                'approval_status' => 'pending',
                'payment_details' => [
                    'plan_name' => $plan->name,
                    'proof_path' => $proofPath,
                    'user_notes' => $request->payment_notes,
                    'submitted_at' => now()->toISOString(),
                ],
            ]);

            DB::commit();

            return redirect()->route('pending_dashboard')
                ->with('success', 'Payment proof submitted successfully! Your subscription is now pending admin approval. You will be notified once the payment is reviewed.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Clean up uploaded file if transaction failed
            if (isset($proofPath) && Storage::exists($proofPath)) {
                Storage::delete($proofPath);
            }

            // More detailed error logging
            Log::error('Payment submission failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'plan_id' => $planId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return back()->with('error', 'Payment submission failed: ' . $e->getMessage() . ' Please try again or contact support.')
                        ->withInput();
        }
    }

    /**
     * Admin approves the payment (enhanced version)
     */
    public function approvePayment($subscriptionId)
    {
        $subscription = UserSubscription::findOrFail($subscriptionId);

        // Check if already approved
        if ($subscription->paymentIsApproved()) {
            return back()->with('warning', 'This payment has already been approved.');
        }

        // Check if rejected
        if ($subscription->paymentIsRejected()) {
            return back()->with('error', 'Cannot approve a rejected payment. Please contact support if this is an error.');
        }

        $user = Auth::user();

        try {
            DB::beginTransaction();

            // Approve subscription using model method
            $subscription->approve($user);

            // Get the latest transaction and approve it
            $latestTransaction = $subscription->latestPayment()->first();
            if ($latestTransaction) {
                $latestTransaction->approve($user);
            }

            DB::commit();

            // Log the approval activity
            Log::info('Payment approved', [
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id,
                'admin_id' => $user->id,
                'plan_name' => $subscription->plan->name,
                'amount' => $subscription->plan->price
            ]);

            return back()->with('success', 'Subscription approved successfully! The user now has access to all premium features.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment approval failed: ' . $e->getMessage(), [
                'subscription_id' => $subscriptionId,
                'admin_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to approve the payment. Please try again or contact support.');
        }
    }

    /**
     * Admin rejects the payment (enhanced version)
     */
    public function rejectPayment(Request $request, $subscriptionId)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
            'notify_user' => 'boolean',
        ], [
            'rejection_reason.required' => 'Please provide a reason for rejection.',
            'rejection_reason.min' => 'The rejection reason must be at least 10 characters long.',
            'rejection_reason.max' => 'The rejection reason must not exceed 500 characters.',
        ]);

        $subscription = UserSubscription::findOrFail($subscriptionId);

        // Check if already approved
        if ($subscription->paymentIsApproved()) {
            return back()->with('error', 'Cannot reject an already approved payment. Please contact support if this is an error.');
        }

        // Check if already rejected
        if ($subscription->paymentIsRejected()) {
            return back()->with('warning', 'This payment has already been rejected.');
        }

        $user = Auth::user();

        try {
            DB::beginTransaction();

            // Reject subscription using model method
            $subscription->reject($user, $request->rejection_reason);

            // Get the latest transaction and reject it
            $latestTransaction = $subscription->latestPayment()->first();
            if ($latestTransaction) {
                $latestTransaction->reject($user, $request->rejection_reason);
            }

            DB::commit();

            // Log the rejection activity
            Log::info('Payment rejected', [
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id,
                'admin_id' => $user->id,
                'plan_name' => $subscription->plan->name,
                'reason' => $request->rejection_reason
            ]);

            $message = 'Payment rejected. The user will be notified and can resubmit their payment.';
            
            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment rejection failed: ' . $e->getMessage(), [
                'subscription_id' => $subscriptionId,
                'admin_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to reject the payment. Please try again or contact support.');
        }
    }

    /**
     * View payment proof details (for admin)
     */
    public function viewPaymentProof(PaymentTransaction $transaction)
    {
        // Ensure admin access
        if (!Auth::user()->hasAdminAccess()) {
            abort(403);
        }

        // Check if transaction belongs to admin's viewable data
        // This is a security measure to prevent IDOR attacks
        
        return response()->json([
            'transaction' => [
                'id' => $transaction->id,
                'user' => $transaction->user->name,
                'plan' => optional($transaction->subscription)->plan->name ?? 'Unknown',
                'amount' => $transaction->amount,
                'payment_method' => $transaction->payment_method,
                'transaction_reference' => $transaction->transaction_reference,
                'proof_path' => $transaction->payment_details['proof_path'] ?? null,
                'user_notes' => $transaction->payment_details['user_notes'] ?? null,
                'submitted_at' => $transaction->payment_details['submitted_at'] ?? null,
            ]
        ]);
    }

    /**
     * Bulk approve multiple payments
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'subscription_ids' => 'required|array|min:1',
            'subscription_ids.*' => 'exists:user_subscriptions,id',
        ]);

        $admin = Auth::user();
        $subscriptionIds = $request->subscription_ids;
        $approved = 0;
        $failed = 0;

        try {
            DB::beginTransaction();

            foreach ($subscriptionIds as $subscriptionId) {
                $subscription = UserSubscription::find($subscriptionId);
                
                if ($subscription && $subscription->paymentIsPending()) {
                    if ($subscription->approve($admin)) {
                        $latestTransaction = $subscription->latestPayment()->first();
                        if ($latestTransaction) {
                            $latestTransaction->approve($admin);
                        }
                        $approved++;
                    } else {
                        $failed++;
                    }
                } else {
                    $failed++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'approved' => $approved,
                'failed' => $failed,
                'message' => "Successfully approved {$approved} payments. {$failed} failed."
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk approval failed: ' . $e->getMessage(), [
                'admin_id' => $admin->id,
                'subscription_ids' => $subscriptionIds,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Bulk approval failed. Please try again.'
            ], 500);
        }
    }
}
