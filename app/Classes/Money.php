<?php


namespace App\Classes;


use App\Models\UserBalance;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Money
{
    public function deposit(int $userId, float $amount, string $comment): array
    {
        // Начало операции
        DB::beginTransaction();

        try {
            $balance = UserBalance::firstOrCreate(['user_id' => $userId], ['balance' => 0]);
            $balance->increment('balance', $amount);

            // транзакция коммит

            DB::commit();

            // возврат данных
            return [
                'user_id' => $userId,
                'balance' => $balance->balance,
                'comment' => $comment,
            ];
        } catch (\Exception $e) {
            // откат

            DB::rollBack();
            throw new ValidationException('Ошибка при зачислении средств: ' . $e->getMessage());
        }
    }

    public function withdraw(int $userId, float $amount, string $comment): array
    {
        // Начало операции
        DB::beginTransaction();

        try {
            $balance = UserBalance::where('user_id', $userId)->firstOrFail();

            // если баланс меньше запрошенной суммы amount, то возврат ошибки
            if ($balance->balance < $amount) {
                throw new ValidationException('Недостаточно средств на счете.');
            }

            // если успех,то списываем сумму со счета
            $balance->decrement('balance', $amount);

            // Логика для записи транзакции - коммит

            DB::commit();

            return [
                'user_id' => $userId,
                'balance' => $balance->balance,
                'comment' => $comment,
            ];
        } catch (\Exception $e) {
            // откат

            DB::rollBack();
            throw new ValidationException('Ошибка при списании средств: ' . $e->getMessage());
        }
    }

    public function transfer(int $fromUserId, int $toUserId, float $amount, string $comment): array
    {
        // начало операции
        DB::beginTransaction();

        try {
            // баланс отправителя
            $fromBalance = UserBalance::where('user_id', $fromUserId)->firstOrFail();
            // баланс получателя
            $toBalance = UserBalance::firstOrCreate(['user_id' => $toUserId], ['balance' => 0]);

            // если баланс отправителя меньше суммы amount, то ошибка
            if ($fromBalance->balance < $amount) {
                throw new ValidationException('Недостаточно средств для перевода.');
            }

            // в случае успеха перевод денег гарантирован
            $fromBalance->decrement('balance', $amount);
            $toBalance->increment('balance', $amount);

            // Коммит
            DB::commit();

            // Возврат данных
            return [
                'from_user_id' => $fromUserId,
                'to_user_id' => $toUserId,
                'amount' => $amount,
                'from_balance' => $fromBalance->balance,
                'to_balance' => $toBalance->balance,
                'comment' => $comment,
            ];

        } catch (\Exception $e) {
            // откат
            DB::rollBack();
            throw new ValidationException('Ошибка при переводе средств: ' . $e->getMessage());
        }
    }

    public function getBalance(int $userId): float
    {
        // возврат баланса счета
        $balance = UserBalance::where('user_id', $userId)->first();

        return $balance ? $balance->balance : 0;
    }
}
