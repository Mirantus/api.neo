<?
    error_reporting(E_ALL);
    ini_set('display_startup_errors', 1);
    ini_set('display_errors', 1);
    ini_set('magic_quotes_gpc', 0);

    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Authorization');

    require __DIR__ . '/config.php';

    require __DIR__ . '/../vendor/autoload.php';
    require __DIR__ . '/../app/Items.php';
    require __DIR__ . '/../app/Users.php';

    Items::connect();
    Users::connect();
    $result = [];

    function getDBConnection() {
        $dsn = "mysql:dbname=" . DB_DATABASE . ";host=" . DB_HOST . ";port=3306}";
        return new PDO($dsn, DB_USER, DB_PASSWORD, array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES \'UTF8\''));
    }

    function sendError ($error, $status = 400) {
        http_response_code($status);
        exit($error);
    };

    function checkMethod($allowed_method) {
        if (!$_SERVER['REQUEST_METHOD'] === $allowed_method) {
            sendError('Передача данных возможна только ' . $allowed_method . ' запросом', 405);
        }
    }

    function getQueryData() {
        return json_decode(file_get_contents('php://input'), true);
    }

    function checkFields($data, $fields) {
        foreach ($fields as $field) {
            if (empty($data[$field])) {
                sendError('Поле ' . $field . ' обязательно для заполнения');
            }
        }
    }

    function getUserByToken($token) {
        return Users::retrieveByToken($token, Users::FETCH_ONE);
    };

    function checkAuth($token) {
        $user = getUserByToken($token);

        if (!$user) {
            sendError('Нет доступа', 401);
        }
    }
