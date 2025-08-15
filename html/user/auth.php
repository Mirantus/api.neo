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

$user->token = uniqid(rand());
$user->expire = date('Y-m-d H:i:s', strtotime(' + 1 week'));
$user->save();

$result = [
    'token' => $user->token,
    'user' => ['email' => $user->email, 'id' => $user->id]
];

exit(json_encode($result));
