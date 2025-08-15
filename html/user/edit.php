<?
    /** @var array $result */
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['email', 'token']);
    checkAuth($data['token']);

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        sendError('Поле Email заполнено неверно');
    }

    $user = Users::retrieveByPK(getUserByToken($data['token'])->id);

    $user->email = $data['email'];
    $user->save();
    $result = ['email' => $user->email, 'id' => $user->id];

    echo json_encode($result);
