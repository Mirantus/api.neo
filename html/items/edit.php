<?
    /** @var array $result */
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['id', 'text', 'token']);
    checkAuth($data['token']);

    $item = Items::retrieveByPK($data['id']);

    if (!$item) {
        sendError('Запись не найдена', 404);
    }

    $user = getUserByToken($data['token']);

    if ($user->id !== $item->user_id) {
        sendError('Недостаточно прав для редактирования записи', 403);
    }

    $item->text = $data['text'];
    $item->save();
    $result = $item->data;

    echo json_encode($result);
