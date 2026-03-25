<?php

session_start();

// Generate CSRF token if one doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Load all Model classes
require_once('Models/Database.php');
require_once('Models/PetData.php');
require_once('Models/PetsDataSet.php');
require_once('Models/UserData.php');
require_once('Models/UsersDataSet.php');
require_once('Models/SightingData.php');
require_once('Models/SightingsDataSet.php');

/**
 * Checks if the current user has the required role.
 * @param string $role The required role ('admin' or 'user').
 * @return bool
 */
function is_authorized($role = 'user') {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    if ($role === 'admin') {
        return $_SESSION['role'] === 'admin';
    }

    return true;
}

/**
 * Cleans and sanitizes input data.
 * @param string $data The input string.
 * @return string The cleaned string.
 */
function clean_input($data) {
    $data = trim($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validates CSRF token for POST requests that modify data.
 */
function validate_csrf_or_die() {
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        empty($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        die('Invalid CSRF token.');
    }
}

// Create a generic view object
$view = new stdClass();

// Create main data set objects
$petsDataSet = new PetsDataSet();
$usersDataSet = new UsersDataSet();
$sightingsDataSet = new SightingsDataSet();

// Clean the action input before use
$action = clean_input($_GET['action'] ?? 'home');

switch ($action) {
    case 'home':
        $view->pageTitle = 'Homepage';
        require_once('Views/index.phtml');
        break;

    case 'login':
        $view->pageTitle = 'Login';

        if (isset($_POST["login"])) {
            validate_csrf_or_die();

            $username = clean_input($_POST['username']);
            $password = $_POST['password'];

            $user = $usersDataSet->fetchByUsername($username);

            if ($user && password_verify($password, $user->getPasswordHash())) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['username'] = $user->getUsername();
                $_SESSION['role'] = $user->getRole();

                session_write_close();
                header('Location: index.php');
                exit();
            } else {
                $view->loginError = "Incorrect username or password.";
            }
        }

        require_once('Views/login.phtml');
        break;

    case 'logout':
        $_SESSION = array();
        session_destroy();
        header('Location: index.php');
        exit();

    case 'browse_pets':
        $view->pageTitle = 'Browse Pets';
        $view->petsDataSet = $petsDataSet->fetchAllPets();
        require_once('Views/pets.phtml');
        break;

    case 'search':
        $view->pageTitle = 'Search Pets';

        $view->searchSpecies = '';
        $view->searchStatus = '';
        $view->searchKeyword = '';
        $view->petsDataSet = [];

        if (isset($_POST['search'])) {
            $species = clean_input($_POST['species']);
            $status = clean_input($_POST['status']);
            $keyword = clean_input($_POST['keyword']);

            $view->searchSpecies = $species;
            $view->searchStatus = $status;
            $view->searchKeyword = $keyword;

            $view->petsDataSet = $petsDataSet->searchPetsCombined($species, $status, $keyword);
        }

        require_once('Views/search.phtml');
        break;

    case 'sightings':
        $view->pageTitle = 'Pet Sightings';
        $view->sightings = $sightingsDataSet->fetchAllSightings();
        require_once('Views/sightings.phtml');
        break;

    case 'map':
        $view->pageTitle = 'Pet Map';
        require_once('Views/map.phtml');
        break;

    case 'live_search':
        $view->pageTitle = 'Live Search';
        require_once('Views/livesearch.phtml');
        break;

    case 'report_sighting':
        if (!is_authorized()) {
            header('Location: index.php?action=login');
            exit();
        }

        $view->pageTitle = 'Report Sighting';
        $view->pets = $petsDataSet->fetchAllPets();
        $view->selectedPetId = clean_input($_GET['pet_id'] ?? null);

        if (isset($_POST['report_sighting'])) {
            validate_csrf_or_die();

            $petId = clean_input($_POST['pet_id']);
            $userId = $_SESSION['user_id'];
            $comment = clean_input($_POST['comment']);

            $latitude = clean_input($_POST['latitude']);
            $longitude = clean_input($_POST['longitude']);

            $latitude = !empty($latitude) ? (float)$latitude : null;
            $longitude = !empty($longitude) ? (float)$longitude : null;

            $petId = (int)$petId;

            if (empty($petId) || empty($comment)) {
                $view->errorMessage = "Please select a pet and provide a description.";
            } else {
                $sightingsDataSet->addSighting($petId, $userId, $comment, $latitude, $longitude);
                header('Location: index.php?action=sightings');
                exit();
            }
        }

        require_once('Views/reportsighting.phtml');
        break;

    case 'my_pets':
        if (!is_authorized('admin')) {
            header('Location: index.php?action=login');
            exit();
        }

        $view->pageTitle = 'My Pets';
        $view->petsDataSet = $petsDataSet->fetchByOwnerId($_SESSION['user_id']);
        require_once('Views/mypets.phtml');
        break;

    case 'add_pet':
        if (!is_authorized('admin')) {
            header('Location: index.php?action=login');
            exit();
        }

        $view->pageTitle = 'Add New Pet';

        if (isset($_POST['submit'])) {
            validate_csrf_or_die();

            $dateReported = date("Y-m-d H:i:s");

            $petsDataSet->addPet(
                clean_input($_POST['pet_name']),
                clean_input($_POST['species']),
                clean_input($_POST['breed']),
                clean_input($_POST['color']),
                clean_input($_POST['description']),
                clean_input($_POST['status']),
                $_SESSION['user_id'],
                $dateReported
            );

            header('Location: index.php?action=my_pets');
            exit();
        }

        require_once('Views/addpet.phtml');
        break;

    case 'edit_pet':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }

        $view->pageTitle = 'Edit Pet';
        $petId = clean_input($_GET['pet_id'] ?? null);

        if (isset($_POST['update'])) {
            validate_csrf_or_die();

            $petsDataSet->updatePet(
                (int)$_POST['pet_id'],
                clean_input($_POST['name']),
                clean_input($_POST['species']),
                clean_input($_POST['breed']),
                clean_input($_POST['color']),
                clean_input($_POST['description']),
                clean_input($_POST['status'])
            );

            header('Location: index.php?action=my_pets');
            exit();
        }

        $view->petData = $petsDataSet->fetchById($petId);

        if (!$view->petData) {
            $view->pageTitle = 'Pet Not Found';
            header("HTTP/1.0 404 Not Found");
            echo "<h1>Error 404: Pet Not Found</h1><p>The pet ID '{$petId}' does not exist.</p>";
            exit();
        }

        $isOwner = (int)$view->petData->getUserId() === (int)$_SESSION['user_id'];
        $isAdmin = $_SESSION['role'] === 'admin';

        if (!$isAdmin && !$isOwner) {
            header('Location: index.php?action=my_pets');
            exit();
        }

        require_once('Views/editpet.phtml');
        break;

    case 'delete_pet':
        if (!is_authorized('admin')) {
            header('Location: index.php?action=login');
            exit();
        }

        if (isset($_POST['delete'])) {
            validate_csrf_or_die();

            $petIdToDelete = (int)clean_input($_POST['pet_id']);
            $petsDataSet->deletePet($petIdToDelete);
        }

        header('Location: index.php?action=my_pets');
        exit();

    default:
        $view->pageTitle = 'Homepage';
        require_once('Views/index.phtml');
        break;
}