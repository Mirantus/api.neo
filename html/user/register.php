<?
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['email', 'password']);

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        sendError('Поле Email заполнено неверно');
    }

    if (count(Users::retrieveByEmail($data['email']))) {
        sendError('Пользователь с таким Email уже зарегистрирован');
    }

    $user = new Users();
    $user->email = $data['email'];
    $user->password = password_hash($data['password'], PASSWORD_DEFAULT);
    $user->token = uniqid(rand());
    $user->expire = date('Y-m-d H:i:s', strtotime(' + 1 week'));
    $user->save();

    $result = [
        'token' => $user->token,
        'user' => ['email' => $user->email, 'id' => $user->id]
    ];

    exit(json_encode($result));