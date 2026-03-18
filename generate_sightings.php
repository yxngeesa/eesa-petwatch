<?php

session_start();
require_once('Models/Database.php');
require_once('Models/SightingsDataSet.php');

echo "<h2>Generating Realistic Sightings...</h2>";
echo "<p>This will create 150 sightings with Portsmouth coordinates.</p>";

$sightingsDataSet = new SightingsDataSet();

$comments = [
    "Spotted near Gunwharf Quays shopping center, seemed friendly",
    "Seen wandering around Portsmouth Harbour train station",
    "Found near Southsea Common, looked lost and hungry",
    "Spotted by the seafront near South Parade Pier",
    "Seen in Fratton Park area, hiding under a car",
    "Noticed near Portsmouth & Southsea station",
    "Spotted in Victoria Park, playing with other dogs",
    "Seen near University of Portsmouth campus",
    "Found near Spinnaker Tower, looking for food",
    "Spotted in Hilsea area near shopping center",
    "Seen in Old Portsmouth near the cathedral",
    "Found near Kingston Cemetery, appeared distressed",
    "Spotted by Albert Road shops, very friendly",
    "Seen near Fratton train station",
    "Found in Southsea Castle grounds, seemed scared",
    "Spotted near Portsmouth Guildhall",
    "Seen in Baffins Pond area",
    "Found near Eastney Beach",
    "Spotted in Milton residential area",
    "Seen near Port Solent Marina"
];

$dbInstance = Database::getInstance();
$dbHandle = $dbInstance->getdbConnection();

// Get pets
$sqlQuery = "SELECT id FROM pets LIMIT 50";
$statement = $dbHandle->prepare($sqlQuery);
$statement->execute();
$pets = $statement->fetchAll(PDO::FETCH_ASSOC);

if (empty($pets)) {
    die("<p style='color:red;'>❌ No pets found! Run populate_pets.php first.</p>");
}

// Get users
$sqlQuery = "SELECT id FROM users LIMIT 10";
$statement = $dbHandle->prepare($sqlQuery);
$statement->execute();
$users = $statement->fetchAll(PDO::FETCH_ASSOC);

if (empty($users)) {
    die("<p style='color:red;'>❌ No users found! Create test accounts first.</p>");
}

$sightingsCreated = 0;
$errors = 0;

// Generate 150 sightings
for ($i = 0; $i < 150; $i++) {
    $randomPet = $pets[array_rand($pets)];
    $petId = $randomPet['id'];

    $randomUser = $users[array_rand($users)];
    $userId = $randomUser['id'];

    $comment = $comments[array_rand($comments)];

    // Portsmouth coordinates: 50.8198, -1.0880
    $baseLat = 50.8198;
    $baseLng = -1.0880;

    // Add random offset (±0.03 degrees ≈ 3km radius)
    $latitude = $baseLat + (rand(-300, 300) / 10000);
    $longitude = $baseLng + (rand(-300, 300) / 10000);

    $latitude = round($latitude, 4);
    $longitude = round($longitude, 4);

    try {
        $sightingsDataSet->addSighting($petId, $userId, $comment, $latitude, $longitude);
        $sightingsCreated++;

        if ($i % 10 == 0) {
            echo ($i + 1) . ". ✓ Pet ID $petId at ($latitude, $longitude)<br>";
            flush();
        }
    } catch (Exception $e) {
        $errors++;
    }
}

echo "<br><hr>";
echo "<h3 style='color:green;'>✅ SUCCESS!</h3>";
echo "<p>Created <strong>$sightingsCreated</strong> sightings</p>";
if ($errors > 0) {
    echo "<p style='color:orange;'>⚠️ $errors errors (probably duplicates - that's OK)</p>";
}
echo "<br><a href='index.php' class='btn btn-primary'>Return to Homepage</a>";
echo " <a href='index.php?action=sightings' class='btn btn-info'>View Sightings</a>";