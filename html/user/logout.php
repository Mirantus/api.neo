<?
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['token']);

    $user = getUserByToken($data['token']);

    if ($user) {
        $user = Users::retrieveByPK($user->id);

        $user->token = '';
        $user->expire = date('Y-m-d H:i:s');
        $user->save();
    }