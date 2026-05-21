<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/Response.php';

class AuthController {

    private $user;

    public function __construct($db) {
        $this->user = new User($db);
    }

    public function login() {

        $data = json_decode(file_get_contents("php://input"), true);

        if (
            empty($data['username']) ||
            empty($data['password'])
        ) {

            Response::send(
                false,
                "Username and Password Required",
                [],
                400
            );

            return;
        }

        $username = $data['username'];
        $password = md5($data['password']);

        $user = $this->user->login($username, $password);

        if ($user) {

            $token = bin2hex(random_bytes(32));

            $tokensFile = __DIR__ . '/../storage/tokens.json';

            $tokens = [];

            if (file_exists($tokensFile)) {

                $tokens = json_decode(
                    file_get_contents($tokensFile),
                    true
                ) ?? [];
            }

            $tokens[$token] = [
                "user_id" => $user['id'],
                "username" => $user['username']
            ];

            $path = __DIR__ . '/../storage/tokens.json';
            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }
            //  $tokens instead of $data
            file_put_contents($path, json_encode($tokens));

            Response::send(
                true,
                "Login Success",
                [
                    "token" => $token
                ],
                200
            );

        } else {

            Response::send(
                false,
                "Invalid Credentials",
                [],
                401
            );
        }
    }
}
?>