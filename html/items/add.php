<?
    require '../../app/init.php';

    checkMethod('POST');
    $data = getQueryData();
    checkFields($data, ['text', 'token']);
    checkAuth($data['token']);
    $user = getUserByToken($data['token']);

    $item = new Items();
    $item->text = $data['text'];
    $item->date = date('Y-m-d');
    $item->user_id = $user->id;
    $item->save();

    echo json_encode($item->data);
