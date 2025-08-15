<?
    /** @var array $result */
    require '../../app/init.php';

    checkMethod('GET');
    checkFields($_GET, ['id']);

    try {
        $result = Items::retrieveByPK($_GET['id'])->data;
    } catch (Exception $e) {
        sendError($e);
    }

    if (!$result) {
        sendError('Запись не найдена');
    }

    echo json_encode($result);
