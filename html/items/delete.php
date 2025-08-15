<?
    /** @var array $result */
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['id', 'token']);
    checkAuth($data['token']);

    $item = Items::retrieveByPK($data['id']);

    if (!$item) {
        sendError('Запись не найдена', 404);
    }

    $user = getUserByToken($data['token']);

    if ($user->id !== $item->user_id) {
        sendError('Недостаточно прав для удаления записи', 403);
    }

    $item->delete();
    $result = $item->data;

    echo json_encode($result);