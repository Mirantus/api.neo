<?
    /** @var array $result */
    require '../../app/init.php';

    checkMethod('GET');
    checkFields($_GET, ['email']);

    $user = Users::retrieveByEmail($_GET['email'], Users::FETCH_ONE);

    if (!$user) {
        sendError('Пользователь с указанным email не найден', 401);
    }

    $user = Users::retrieveByPK($user->id);

    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $password = substr(str_shuffle($chars),0,10);

    mail($user->email, 'Восстановление пароля', 'Новый пароль: ' . $password);

    $user->password = password_hash($password, PASSWORD_DEFAULT);
    $user->save();