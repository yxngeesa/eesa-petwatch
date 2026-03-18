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

//

/**
 * Checks if the current user has the required role.
 * @param string $role The required role ('admin' or 'user').
 * @return bool
 */
function is_authorized($role = 'user') {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }
    // Admin role is checked explicitly
    if ($role === 'admin') {
        return $_SESSION['role'] === 'admin';
    }
    // 'user' is the default role for any logged-in user
    return true;
}

/**
 * Cleans and sanitizes input data.
 * @param string $data The input string.
 * @return string The cleaned string.
 */
function clean_input($data) {
    // Trim whitespace
    $data = trim($data);
    // Remove HTML special characters
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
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
    // --- HOME ---
    case 'home':
        $view->pageTitle = 'Homepage';
        require_once('Views/index.phtml');
        break;

    // --- LOGIN/LOGOUT ---
    case 'login':
        $view->pageTitle = 'Login';
        if (isset($_POST["login"])) {
            // Clean inputs before using them
            $username = clean_input($_POST['username']);
            $password = $_POST['password']; // Password is left uncleaned for password_verify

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

    // --- PETS (Public) ---
    case 'browse_pets':
        $view->pageTitle = 'Browse Pets';
        $view->petsDataSet = $petsDataSet->fetchAllPets();
        require_once('Views/pets.phtml');
        break;

    case 'search':
        $view->pageTitle = 'Search Pets';

        // Preserve filter states for the view
        $view->searchSpecies = '';
        $view->searchStatus = '';
        $view->searchKeyword = '';
        $view->petsDataSet = [];

        if (isset($_POST['search'])) {
            // Clean and store all search parameters
            $species = clean_input($_POST['species']);
            $status = clean_input($_POST['status']);
            $keyword = clean_input($_POST['keyword']);

            // Store variables back into the view object for form persistence
            $view->searchSpecies = $species;
            $view->searchStatus = $status;
            $view->searchKeyword = $keyword;

            // Call the new combined search method
            $view->petsDataSet = $petsDataSet->searchPetsCombined($species, $status, $keyword);
        }

        require_once('Views/search.phtml');
        break;

    // SIGHTINGS (Public/User)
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
        // Check if user is logged in
        if (!is_authorized()) {
            header('Location: index.php?action=login');
            exit();
        }

        $view->pageTitle = 'Report Sighting';
        $view->pets = $petsDataSet->fetchAllPets(); // For the dropdown

        // Clean pet_id from GET
        $view->selectedPetId = clean_input($_GET['pet_id'] ?? null);

        if (isset($_POST['report_sighting'])) {

            $petId = clean_input($_POST['pet_id']);
            $userId = $_SESSION['user_id'];
            $comment = clean_input($_POST['comment']);



            // 1. Sanitize Latitude/Longitude, defaulting to NULL for database if empty
            // This prevents a data type mismatch error on insertion.
            $latitude = clean_input($_POST['latitude']);
            $longitude = clean_input($_POST['longitude']);

            // Use NULL if the string is empty, otherwise convert to float
            $latitude = !empty($latitude) ? (float)$latitude : null;
            $longitude = !empty($longitude) ? (float)$longitude : null;

            // 2. Ensure petId is an integer for SQL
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

    // --- MY PETS (Admin Only) ---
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
            $dateReported = date("Y-m-d H:i:s");
            // Clean ALL POST inputs before passing to Model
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
        // Initial Access Check: must be logged in (any role: user or admin)
        // This stops anyone who isn't logged in from proceeding.
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }

        $view->pageTitle = 'Edit Pet';

        // Clean pet_id from GET parameters
        $petId = clean_input($_GET['pet_id'] ?? null);

        if (isset($_POST['update'])) {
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

        // Fetch the pet's data to check ownership
        $view->petData = $petsDataSet->fetchById($petId);



        // A. Handle bad or missing pet ID
        if (!$view->petData) {
            $view->pageTitle = 'Pet Not Found';
            header("HTTP/1.0 404 Not Found"); // Send correct HTTP status
            echo "<h1>Error 404: Pet Not Found</h1><p>The pet ID '{$petId}' does not exist.</p>";
            exit();
        }

        // B. Define authorization flags
        $isOwner = (int)$view->petData->getUserId() === (int)$_SESSION['user_id'];
        $isAdmin = $_SESSION['role'] === 'admin';

        // C. Enforcement: If the user is NEITHER an admin NOR the owner, deny access.
        if (!$isAdmin && !$isOwner) {
            $view->pageTitle = 'Access Denied';

            // Redirect back to the user's list of pets (or home if they are a standard user)
            // This satisfies the requirement that owners can only edit *their* pets.
            header('Location: index.php?action=my_pets');
            exit();
        }
        // If the code reaches here, the user is authorized (Admin or Owner).

        require_once('Views/editpet.phtml');
        break;

    case 'delete_pet':
        if (!is_authorized('admin')) {
            header('Location: index.php?action=login');
            exit();
        }
        if (isset($_POST['delete'])) {
            // Clean pet_id before delete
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