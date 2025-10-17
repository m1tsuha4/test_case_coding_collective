<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Http\Resources\TransactionResources;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $validated = $request->validate([
                "status" => "nullable",
                "per_page"=> "nullable",
            ]);

            $perPage = $validated["per_page"] ?? 10;

            $query = Transaction::with('user')->latest();

            if (!empty($validated['status'])) { 
                $query->where('status', $validated['status']);
            }

            $transactions = $query->paginate($perPage);

            $responseData = [
                'data' => $transactions->items(), 
                'pagination' => [
                    'current_page' => $transactions->currentPage(),
                    'last_page' => $transactions->lastPage(),
                    'per_page' => $transactions->perPage(),
                    'total' => $transactions->total(),
                ],
            ];
            return new TransactionResources(true, "Get Data Transaction Latest Success", $responseData);
        } catch (\Exception $e) {
            return new TransactionResources(false, $e->getMessage(), null);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateTransactionRequest $request)
    {
        try {
            $data = $request->validated();
            $user = Auth::user();

            $transaction = new Transaction($data);
            $transaction->user_id = $user->id;
            $transaction->save();

            return new TransactionResources(true, "Create Transaction Success", $transaction);
        } catch (\Exception $e) {
            return new TransactionResources(false, $e->getMessage(), null);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        try {
            if($transaction) {
                return new TransactionResources(true,'Get Data Transaction Success', $transaction);
            } else {
                return new TransactionResources(false,'Data Transaction Not Found', null);
            }
        } catch (\Exception $e) {
            return new TransactionResources(false, $e->getMessage(), null);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        try {
            $data = $request->validated();
            $transaction->fill($data);
            return new TransactionResources(true, 'Data Transaction Update Successfully', $transaction);
        } catch (\Exception $e) {
            return new TransactionResources(false, $e->getMessage(), null);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        try {
            $transaction->delete();
            return new TransactionResources(true, "Data Transaction Delete Successfully", null);
        } catch (\Exception $e) {
            return new TransactionResources(false, $e->getMessage(), null);
        }
    }
}
