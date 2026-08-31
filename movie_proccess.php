<?PHP

require_once("globals.php");
require_once("db.php");
require_once("models/Movie.php");
require_once("models/Message.php");
require_once("dao/UserDao.php");
require_once("dao/MovieDao.php");

$message = new Message($BASE_URL);
$userDao = new UserDao($conn, $BASE_URL);
$movieDao = new MovieDao($conn, $BASE_URL);

// resgatar tipo formulario
$type = filter_input(INPUT_POST, "type");

$userData = $userDao->verifyToken();

if ($type === "create") {
    $title = filter_input(INPUT_POST, "title");
    $description = filter_input(INPUT_POST, "description");
    $trailer = filter_input(INPUT_POST, "trailer");
    $category = filter_input(INPUT_POST, "category");
    $length = filter_input(INPUT_POST, "length");

    $movie = new Movie();

    // Validação de dados mínimos
    if (
        !empty($title) &&
        !empty($description) &&
        !empty($category)
    ) {

        $movie->title = $title;
        $movie->description = $description;
        $movie->trailer = $trailer;
        $movie->category = $category;
        $movie->length = $length;
        $movie->users_id = $userData->id;

        // Upload de imagem
        if (isset($_FILES["image"]) && !empty($_FILES["image"]["tmp_name"])) {
            $image = $_FILES["image"];
            $allowedTypes = ["image/jpeg", "image/jpg", "image/png"];
            $ext = strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));

            if (in_array($image["type"], $allowedTypes) && in_array($ext, ["jpg", "jpeg", "png"])) {
                $imageName = $movie->generateImageName() . "." . $ext;
                $targetDir = __DIR__ . "/img/movies/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }

                $target = $targetDir . $imageName;
                if (move_uploaded_file($image["tmp_name"], $target)) {
                    $movie->image = $imageName;
                } else {
                    $message->setMessage("Erro ao salvar a imagem.", "error", "newmovie.php");
                }
            } else {
                $message->setMessage("Tipo inválido de imagem, envie jpg ou png!", "error", "newmovie.php");
            }
        }

        $movieDao->create($movie);
    } else {
        $message->setMessage("Você precisa adicionar pelo menos: título, descrição e categoria.", "error", "newmovie.php");
    }
} else if ($type === "delete") {
    $id = filter_input(INPUT_POST, 'id');
    $movie = $movieDao->findById($id);

    if ($movie) {

        if ($movie->users_id === $userData->id) {
            $movieDao->destroy($id);
        } else {
            $message->setMessage("Informações inválidas!", "error", "index.php");
        }
    } else {
        $message->setMessage("Informações inválidas!", "error", "index.php");
    }
} else if ($type === "update") {

    $title = filter_input(INPUT_POST, "title");
    $description = filter_input(INPUT_POST, "description");
    $trailer = filter_input(INPUT_POST, "trailer");
    $category = filter_input(INPUT_POST, "category");
    $length = filter_input(INPUT_POST, "length");
    $id = filter_input(INPUT_POST, "id");

    $movieData = $movieDao->findById($id);

    $movie = new Movie();

    if ($movieData) {

        if ($movieData->users_id === $userData->id) {

            if (!empty($title) && !empty($description) && !empty($category)) {

                $movieData->title = $title;
                $movieData->description = $description;
                $movieData->trailer = $trailer;
                $movieData->category = $category;
                $movieData->length = $length;

                // Upload de imagem
                if (isset($_FILES["image"]) && !empty($_FILES["image"]["tmp_name"])) {
                    $image = $_FILES["image"];
                    $allowedTypes = ["image/jpeg", "image/jpg", "image/png"];
                    $ext = strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));

                    if (in_array($image["type"], $allowedTypes) && in_array($ext, ["jpg", "jpeg", "png"])) {
                        $imageName = $movie->generateImageName() . "." . $ext;
                        $targetDir = __DIR__ . "/img/movies/";
                        if (!is_dir($targetDir)) {
                            mkdir($targetDir, 0755, true);
                        }

                        $target = $targetDir . $imageName;
                        if (move_uploaded_file($image["tmp_name"], $target)) {
                            $movieData->image = $imageName;
                        } else {
                            $message->setMessage("Erro ao salvar a imagem.", "error", "newmovie.php");
                        }
                    } else {
                        $message->setMessage("Tipo inválido de imagem, envie jpg ou png!", "error", "newmovie.php");
                    }
                }

                $movieDao->update($movieData);

                $message->setMessage(
                    "Filme atualizado com sucesso!",
                    "success",
                    "dashboard.php"
                );
            } else {

                $message->setMessage(
                    "Precisa adicionar pelo menos: título, descrição e categoria.",
                    "error",
                    "editmovie.php?id=" . $id
                );
            }
        } else {
            $message->setMessage("Informações inválidas!", "error", "index.php");
        }
    } else {
        $message->setMessage("Informações inválidas!", "error", "index.php");
    }
} else {
    $message->setMessage("Informações inválidas!", "error", "index.php");
}
