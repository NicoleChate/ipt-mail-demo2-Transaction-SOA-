<?php

namespace App\Http\Controllers;

use App\Mail\TransactionInfoMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('account.customer')
            ->latest()
            ->paginate(20);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $accounts = Account::with('customer')
            ->where('status', 'active')
            ->get();

        return view('transactions.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'transaction_number' => 'required|string|unique:transactions',
            'type' => 'required|in:disbursement,payment',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|string',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $transaction = DB::transaction(function () use ($validated) {

            $account = Account::with('customer')->findOrFail($validated['account_id']);

            // Adjust balance logic
            if ($validated['type'] === 'disbursement') {
                $newBalance = $account->balance - $validated['amount']; // money goes out
            } else {
                $newBalance = $account->balance + $validated['amount']; // money comes in
            }

            $transaction = Transaction::create([
                'account_id' => $validated['account_id'],
                'transaction_number' => $validated['transaction_number'],
                'type' => $validated['type'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'balance_after' => $newBalance,
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'],
                'notes' => $validated['notes'],
                'processed_by' => Auth::id(),
            ]);

            // Update account balance and status
            $account->balance = $newBalance;
            $account->status = $newBalance <= 0 ? 'paid' : 'active';
            $account->save();

            return $transaction;
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction created successfully.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('account.customer', 'processedBy');
        return view('transactions.show', compact('transaction'));
    }

    /**
     * SEND EMAIL BUTTON ACTION VIA QUEUE
     */
    public function sendEmail(Transaction $transaction)
    {
        $transaction->load('account.customer');

        try {
            // Queue the email instead of sending immediately
            Mail::to($transaction->account->customer->email)
                ->queue(new TransactionInfoMail($transaction));

            return redirect()->back()
                ->with('success', 'Transaction email has been queued successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to queue email: ' . $e->getMessage());
        }
    }

    public function edit(Transaction $transaction)
    {
        $accounts = Account::with('customer')->get();
        return view('transactions.edit', compact('transaction', 'accounts'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'payment_method' => 'nullable|string',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {

            $account = $transaction->account;

            // Revert balance based on transaction type
            if ($transaction->type === 'disbursement') {
                $account->balance += $transaction->amount; // money back in
            } else {
                $account->balance -= $transaction->amount; // money removed
            }

            // Update account status if needed
            if ($account->balance > 0 && $account->status === 'paid') {
                $account->status = 'active';
            }

            $account->save();
            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }
}
