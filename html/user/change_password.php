<?
    /** @var array $result */
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['current_password', 'password', 'token']);

    checkAuth($data['token']);

    $user = getUserByToken($data['token']);

    if (!password_verify($data['current_password'], $user->password)) {
        sendError('Пароль указан неверно');
    }

    $user = Users::retrieveByPK($user->id);

    $user->password = password_hash($data['password'], PASSWORD_DEFAULT);
    $user->save();