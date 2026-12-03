<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;

class TransactionService
{
    public function create(User $user, array $data): Transaction
    {
        $this->ensureCategoryBelongsToUser($user, $data['category_id']);

        return $user->transactions()->create($data);
    }

    public function update(User $user, Transaction $transaction, array $data): bool
    {
        $this->ensureTransactionBelongsToUser($user, $transaction);
        $this->ensureCategoryBelongsToUser($user, $data['category_id']);

        return $transaction->update($data);
    }

    public function delete(User $user, Transaction $transaction): bool
    {
        $this->ensureTransactionBelongsToUser($user, $transaction);

        return $transaction->delete() === true;
    }

    private function ensureTransactionBelongsToUser(User $user, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $user->id, 403);
    }

    private function ensureCategoryBelongsToUser(User $user, int|string $categoryId): void
    {
        $categoryBelongsToUser = $user->categories()
            ->where('id', $categoryId)
            ->exists();

        abort_unless($categoryBelongsToUser, 403);
    }
}
