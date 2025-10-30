<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление балансом</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Управление балансом пользователей</h1>

    <!-- Форма для пополнения баланса -->
    <h2>Пополнение баланса</h2>
    <form action="{{ route('deposit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="user_id_deposit">ID пользователя</label>
            <input type="number" class="form-control" id="user_id_deposit" name="user_id" required>
        </div>
        <div class="form-group">
            <label for="amount_deposit">Сумма</label>
            <input type="number" step="0.01" class="form-control" id="amount_deposit" name="amount" required>
        </div>
        <div class="form-group">
            <label for="comment_deposit">Комментарий</label>
            <input type="text" class="form-control" id="comment_deposit" name="comment">
        </div>
        <button type="submit" class="btn btn-primary">Пополнить</button>
    </form>

    <!-- Форма для списания средств -->
    <h2 class="mt-5">Списание средств</h2>
    <form action="{{ route('withdraw') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="user_id_withdraw">ID пользователя</label>
            <input type="number" class="form-control" id="user_id_withdraw" name="user_id" required>
        </div>
        <div class="form-group">
            <label for="amount_withdraw">Сумма</label>
            <input type="number" step="0.01" class="form-control" id="amount_withdraw" name="amount" required>
        </div>
        <div class="form-group">
            <label for="comment_withdraw">Комментарий</label>
            <input type="text" class="form-control" id="comment_withdraw" name="comment">
        </div>
        <button type="submit" class="btn btn-danger">Списать</button>
    </form>

    <!-- Форма для перевода между пользователями -->
    <h2 class="mt-5">Перевод между пользователями</h2>
    <form action="{{ route('transfer') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="from_user_id">ID отправителя</label>
            <input type="number" class="form-control" id="from_user_id" name="from_user_id" required>
        </div>
        <div class="form-group">
            <label for="to_user_id">ID получателя</label>
            <input type="number" class="form-control" id="to_user_id" name="to_user_id" required>
        </div>
        <div class="form-group">
            <label for="amount_transfer">Сумма</label>
            <input type="number" step="0.01" class="form-control" id="amount_transfer" name="amount" required>
        </div>
        <div class="form-group">
            <label for="comment_transfer">Комментарий</label>
            <input type="text" class="form-control" id="comment_transfer" name="comment">
        </div>
        <button type="submit" class="btn btn-success">Перевести</button>
    </form>

    <!-- Форма для получения баланса -->
    <h2 class="mt-5">Получение баланса</h2>
    <form action="{{ route('balance') }}" method="GET">
        @csrf
        <div class="form-group">
            <label for="user_id_balance">ID пользователя</label>
            <input type="number" class="form-control" id="user_id_balance" name="user_id" required>
        </div>
        <button type="submit" class="btn btn-info">Получить баланс</button>
    </form>
</div>
</body>
</html>
