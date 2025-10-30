<?php

namespace App\Http\Controllers;

use App\Classes\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BalanceController extends Controller
{
    protected $money;

    public function __construct(Money $money)
    {
        $this->money = $money;
    }

    // зачисление денег на депозит
    public function deposit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:user_balances,user_id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $result = $this->money->deposit($request->user_id, $request->amount, $request->comment);
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    // вывод средств со счета
    public function withdraw(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:user_balances,user_id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $result = $this->money->withdraw($request->user_id, $request->amount, $request->comment);
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    // перевод со счета на счет
    public function transfer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from_user_id' => 'required|integer|exists:user_balances,user_id',
            'to_user_id' => 'required|integer|exists:user_balances,user_id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $result = $this->money->transfer($request->from_user_id, $request->to_user_id, $request->amount, $request->comment);
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    // возврат данных о счете
    public function getBalance(Request $request)
    {
        $all = $request->all();
        $balance = $this->money->getBalance($all['user_id']);
        return response()->json(['user_id' => $all['user_id'], 'balance' => $balance], 200);
    }
}
