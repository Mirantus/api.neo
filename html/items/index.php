<?
    require '../../app/init.php';

    checkMethod('GET');

    $items = Items::sql('SELECT * FROM :table ORDER BY id DESC');

    foreach ($items as $item) {
        $result[] = $item->data;
    }

    echo json_encode($result);
