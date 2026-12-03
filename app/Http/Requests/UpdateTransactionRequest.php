<?php

namespace App\Http\Requests;

use App\Models\Transaction;

class UpdateTransactionRequest extends StoreTransactionRequest
{
    public function authorize(): bool
    {
        $transaction = $this->route('transaction');

        return $transaction instanceof Transaction
            && $transaction->user_id === $this->user()?->id;
    }
}