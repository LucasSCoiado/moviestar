<?PHP

require_once("globals.php");
require_once("db.php");
require_once("models/User.php");
require_once("models/Message.php");
require_once("dao/UserDao.php");

$message = new Message($BASE_URL);
$userDao = new UserDao($conn, $BASE_URL);
// resgatar tipo formulario
$type = filter_input(INPUT_POST, "type");

// verificar tipo do formulario
if ($type === "register") {
    $name = filter_input(INPUT_POST, "name");
    $lastname = filter_input(INPUT_POST, "lastname");
    $email = filter_input(INPUT_POST, "email");
    $password = trim(filter_input(INPUT_POST, "password"));
    $confirmPassword = trim(filter_input(INPUT_POST, "confirmpassword"));

    // verificação de dados minimos
    if ($name && $lastname && $email && $password) {

        if ($password === $confirmPassword) {

            if ($userDao->findByEmail($email) === false) {

                $user = new User();

                // criar token e senha
                $userToken = $user->generateToken();
                $finalPassword = $user->generatePassword($password);

                $user->name = $name;
                $user->lastname = $lastname;
                $user->email = $email;
                $user->password = $finalPassword;
                $user->token = $userToken;

                $auth = true;

                $userDao->create($user, $auth);
            } else {
                // Email cadastrado
                $message->setMessage("Usuário já esta cadastrado, tente outro e-mail!", "error", "back");
            }
        } else {
            // erro senhas não batem
            $message->setMessage("As senhas não coincidem!", "error", "back");
        }
    } else {
        // enviar mensagem de erro
    }
} else if ($type === "login") {
    $email = filter_input(INPUT_POST, "email");
    $password = filter_input(INPUT_POST, "password");

    // verificação de dados minimos
    if ($userDao->authenticateUser($email, $password)) {
        // autentica usuario
        $message->setMessage("Seja bem vindo!", "success", "editprofile.php");
    } else {
        $message->setMessage("Usuario ou senha incorretos!", "error", "back");
    }
} else {
    $message->setMessage("Informações inválidas!", "error", "index.php");
}
