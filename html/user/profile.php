<?
require '../../app/init.php';

checkMethod('POST');
$data = getQueryData();
checkFields($data, ['token']);

$user = getUserByToken($data['token']);

if (!$user) {
    sendError('Указанный токен не найден');
}

$user = Users::retrieveByPK($user->id);

$result = ['email' => $user->email, 'id' => $user->id];

exit(json_encode($result));
