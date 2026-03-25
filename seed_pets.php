<?php
session_start();
require_once('Models/Database.php');

echo '<h2>Populating database with more pets...</h2>';

$pets = [
    ['name' => 'Max', 'species' => 'Dog', 'breed' => 'Golden Retriever', 'color' => 'Golden'],
    ['name' => 'Bella', 'species' => 'Dog', 'breed' => 'Labrador', 'color' => 'Black'],
    ['name' => 'Charlie', 'species' => 'Dog', 'breed' => 'Beagle', 'color' => 'Tricolor'],
    ['name' => 'Luna', 'species' => 'Dog', 'breed' => 'Husky', 'color' => 'Gray and White'],
    ['name' => 'Whiskers', 'species' => 'Cat', 'breed' => 'Tabby', 'color' => 'Gray'],
    ['name' => 'Mittens', 'species' => 'Cat', 'breed' => 'Persian', 'color' => 'White'],
    ['name' => 'Shadow', 'species' => 'Cat', 'breed' => 'Black Cat', 'color' => 'Black'],
    ['name' => 'Simba', 'species' => 'Cat', 'breed' => 'Maine Coon', 'color' => 'Orange'],
    ['name' => 'Nala', 'species' => 'Dog', 'breed' => 'Pit Bull', 'color' => 'Gray'],
    ['name' => 'Cooper', 'species' => 'Dog', 'breed' => 'German Shepherd', 'color' => 'Brown and Black'],
    ['name' => 'Ginger', 'species' => 'Cat', 'breed' => 'Domestic Shorthair', 'color' => 'Orange'],
    ['name' => 'Oscar', 'species' => 'Cat', 'breed' => 'British Shorthair', 'color' => 'Blue-Gray'],
    ['name' => 'Rocky', 'species' => 'Dog', 'breed' => 'Bulldog', 'color' => 'Brindle'],
    ['name' => 'Molly', 'species' => 'Dog', 'breed' => 'Cocker Spaniel', 'color' => 'Brown'],
    ['name' => 'Buddy', 'species' => 'Dog', 'breed' => 'Mixed Breed', 'color' => 'Tan'],
    ['name' => 'Sadie', 'species' => 'Dog', 'breed' => 'Border Collie', 'color' => 'Black and White'],
    ['name' => 'Pepper', 'species' => 'Cat', 'breed' => 'Mixed', 'color' => 'Gray and White'],
    ['name' => 'Fluffy', 'species' => 'Cat', 'breed' => 'Persian', 'color' => 'Gray'],
    ['name' => 'Garfield', 'species' => 'Cat', 'breed' => 'Exotic Shorthair', 'color' => 'Orange'],
    ['name' => 'Precious', 'species' => 'Cat', 'breed' => 'Birman', 'color' => 'Seal Point'],
    ['name' => 'Clover', 'species' => 'Rabbit', 'breed' => 'Flemish Giant', 'color' => 'Gray'],
    ['name' => 'Cotton', 'species' => 'Rabbit', 'breed' => 'Angora', 'color' => 'White'],
    ['name' => 'Bunny', 'species' => 'Rabbit', 'breed' => 'Mini Lop', 'color' => 'Brown'],
    ['name' => 'Thumper', 'species' => 'Rabbit', 'breed' => 'Dutch Rabbit', 'color' => 'Black and White'],
    ['name' => 'Marshmallow', 'species' => 'Rabbit', 'breed' => 'Lionhead', 'color' => 'White'],
    ['name' => 'Hoppy', 'species' => 'Rabbit', 'breed' => 'English Lop', 'color' => 'Tan'],
    ['name' => 'Nibbles', 'species' => 'Rabbit', 'breed' => 'Holland Lop', 'color' => 'Brown and White'],
    ['name' => 'Muffin', 'species' => 'Cat', 'breed' => 'Scottish Fold', 'color' => 'Cream'],
    ['name' => 'Tigger', 'species' => 'Cat', 'breed' => 'Mixed', 'color' => 'Orange Striped'],
    ['name' => 'Squeaky', 'species' => 'Hamster', 'breed' => 'Syrian Hamster', 'color' => 'Golden'],
    ['name' => 'Peanut', 'species' => 'Hamster', 'breed' => 'Dwarf Hamster', 'color' => 'Brown'],
    ['name' => 'Biscuit', 'species' => 'Hamster', 'breed' => 'Campbell Dwarf', 'color' => 'Gray'],
    ['name' => 'Fuzzy', 'species' => 'Hamster', 'breed' => 'Syrian Hamster', 'color' => 'Cream'],
    ['name' => 'Cheeks', 'species' => 'Hamster', 'breed' => 'Winter White', 'color' => 'White'],
    ['name' => 'Rio', 'species' => 'Bird', 'breed' => 'Macaw', 'color' => 'Blue and Yellow'],
    ['name' => 'Tweety', 'species' => 'Bird', 'breed' => 'Canary', 'color' => 'Yellow'],
    ['name' => 'Kiwi', 'species' => 'Bird', 'breed' => 'Budgie', 'color' => 'Green'],
    ['name' => 'Polly', 'species' => 'Bird', 'breed' => 'Parrot', 'color' => 'Green'],
    ['name' => 'Blue', 'species' => 'Bird', 'breed' => 'Blue Jay', 'color' => 'Blue and White'],
    ['name' => 'Sunny', 'species' => 'Bird', 'breed' => 'Cockatiel', 'color' => 'Gray and Yellow'],
    ['name' => 'Snowball', 'species' => 'Cat', 'breed' => 'Turkish Angora', 'color' => 'White'],
    ['name' => 'Pumpkin', 'species' => 'Cat', 'breed' => 'American Shorthair', 'color' => 'Orange Tabby'],
    ['name' => 'Salem', 'species' => 'Cat', 'breed' => 'Bombay', 'color' => 'Black'],
    ['name' => 'Princess', 'species' => 'Cat', 'breed' => 'Himalayan', 'color' => 'Cream Point'],
    ['name' => 'Smokey', 'species' => 'Cat', 'breed' => 'Russian Blue', 'color' => 'Gray'],
    ['name' => 'Lily', 'species' => 'Dog', 'breed' => 'Maltese', 'color' => 'White'],
    ['name' => 'Zeus', 'species' => 'Dog', 'breed' => 'Great Dane', 'color' => 'Harlequin'],
    ['name' => 'Toby', 'species' => 'Dog', 'breed' => 'Chihuahua', 'color' => 'Fawn'],
    ['name' => 'Penny', 'species' => 'Dog', 'breed' => 'Boston Terrier', 'color' => 'Black and White']
];

$statuses = ['lost', 'found'];

$descriptions = [
    'Friendly and playful.', 'Calm temperament.', 'Loves cuddles.',
    'Energetic and curious.', 'Indoor pet.', 'Loyal companion.',
    'Rescue animal.', 'Loves treats.', 'Gentle and affectionate.'
];

$dbInstance = Database::getInstance();
$db = $dbInstance->getdbConnection();

try {
    $userCount = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

    if ($userCount == 0) {
        die("❌ No users found in users table.");
    }

    if (isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'sledge-revives.poseidon.salford.ac.uk') {
        $dateFunction = "CURDATE()";
    } else {
        $dateFunction = "date('now')";
    }

    $counter = 1;

    for ($round = 1; $round <= 3; $round++) {
        foreach ($pets as $pet) {
            $photoNumber = (($counter - 1) % 49) + 1;
            $photoPath = 'public/images/pets/pet' . $photoNumber . '.jpg';
            $status = $statuses[array_rand($statuses)];
            $desc = $descriptions[array_rand($descriptions)] . ' ' . $pet['breed'] . ' with ' . strtolower($pet['color']) . ' fur.';
            $userId = rand(1, $userCount);
            $uniqueName = $pet['name'] . ' ' . $round;

            $sql = "INSERT INTO pets
                    (name, species, breed, color, photo_url, status, description, date_reported, user_id)
                    VALUES
                    (:name, :species, :breed, :color, :photo_url, :status, :description, $dateFunction, :user_id)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':name' => $uniqueName,
                ':species' => $pet['species'],
                ':breed' => $pet['breed'],
                ':color' => $pet['color'],
                ':photo_url' => $photoPath,
                ':status' => $status,
                ':description' => $desc,
                ':user_id' => $userId
            ]);

            echo $counter . ". Added " . $uniqueName . " (" . $pet['species'] . ") - " . $status . "<br>";
            $counter++;
        }
    }

    echo "<br><strong>✅ Done! Added " . ($counter - 1) . " pets.</strong>";

} catch (PDOException $e) {
    die("❌ ERROR: " . $e->getMessage());
}