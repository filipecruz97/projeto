<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct(
        private TransactionService $transactionService,
    ) {}

    public function index(Request $request)
    {
        $transactions = $request->user()
            ->transactions()
            ->with('category')
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->input('type'));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->filled('month'), function ($query) use ($request) {
                $query->whereMonth('date', $request->integer('month'));
            })
            ->when($request->filled('year'), function ($query) use ($request) {
                $query->whereYear('date', $request->integer('year'));
            })
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = $request->user()
            ->categories()
            ->orderBy('name')
            ->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    public function create(Request $request)
    {
        $categories = $request->user()
            ->categories()
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->transactionService->create($request->user(), $validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Lançamento cadastrado com sucesso.');
    }

    public function edit(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);

        $categories = $request->user()
            ->categories()
            ->orderBy('name')
            ->get();

        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validated();

        $this->transactionService->update($request->user(), $transaction, $validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Lançamento atualizado com sucesso.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->transactionService->delete($request->user(), $transaction);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Lançamento excluído com sucesso.');
    }
}
