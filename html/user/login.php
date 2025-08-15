<?
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['email', 'password']);

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        sendError('Поле Email заполнено неверно');
    }

    $user = Users::sql(
        "SELECT * FROM users WHERE email=:email",
        Users::FETCH_ONE,
        ['email' => $data['email']]
    );

    if (!$user || !password_verify($data['password'], $user->password)) {
        sendError('Email или пароль указаны неверно');
    }

    $user = Users::retrieveByPK($user->id);

    $user->token = uniqid(rand());
    $user->expire = date('Y-m-d H:i:s', strtotime(' + 1 week'));
    $user->save();

    $result = [
        'token' => $user->token,
        'user' => ['email' => $user->email, 'id' => $user->id]
    ];

    exit(json_encode($result));
