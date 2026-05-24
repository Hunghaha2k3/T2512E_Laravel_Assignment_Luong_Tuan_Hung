<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\FcmToken;
use App\Services\FirebaseService;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function index()
    {
        $bankAccounts = BankAccount::orderBy('created_at', 'desc')->paginate(10);

        return view('bank-accounts.index', compact('bankAccounts'));
    }

    public function create()
    {
        return view('bank-accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'digits:10', 'unique:bank_accounts,account_number'],
            'email' => ['required', 'email', 'max:255', 'unique:bank_accounts,email'],
            'phone' => ['required', 'string', 'max:20'],
            'balance' => ['nullable', 'numeric', 'min:0'],
        ]);

        BankAccount::create([
            'full_name' => $validated['full_name'],
            'account_number' => $validated['account_number'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'balance' => $validated['balance'] ?? 0,
        ]);

        // Send Firebase notification to all registered FCM tokens
        $this->sendNotification($validated['full_name'], $validated['account_number']);

        return redirect()->route('bank-accounts.create')
            ->with('success', 'Tài khoản đã lưu thành công.');
    }

    /**
     * Send Firebase notification about the new account creation
     */
    private function sendNotification($fullName, $accountNumber)
    {
        try {
            $tokens = FcmToken::pluck('token')->toArray();
            
            if (!empty($tokens)) {
                $title = 'Tài Khoản Mới';
                $body = "Tài khoản {$accountNumber} của {$fullName} đã được tạo thành công.";
                
                $this->firebaseService->sendToMultipleTokens($tokens, $title, $body, [
                    'account_number' => $accountNumber,
                    'full_name' => $fullName,
                    'type' => 'account_created',
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Error sending Firebase notification: ' . $e->getMessage());
        }
    }
}

