<?php

// Sample data array (this would be replaced by a database connection in real use)
$data = [
    1 => ['name' => 'John Doe', 'email' => 'john@example.com'],
    2 => ['name' => 'Jane Smith', 'email' => 'jane@example.com']
];

// Function to display the menu
function showMenu() {
    echo "\n-- PHP CLI CRUD Operations --\n";
    echo "1. Create\n";
    echo "2. Read\n";
    echo "3. Update\n";
    echo "4. Delete\n";
    echo "5. Exit\n";
    echo "Select an option: ";
}

// Function to create a new record
function create(&$data) {
    echo "\nEnter Name: ";
    $name = trim(fgets(STDIN));

    echo "Enter Email: ";
    $email = trim(fgets(STDIN));

    // Generate a new ID (just a simple auto-increment in the array)
    $id = count($data) + 1;
    
    $data[$id] = ['name' => $name, 'email' => $email];
    echo "Record created with ID: $id\n";
}

// Function to read a record
function read(&$data) {
    echo "\nEnter ID to read: ";
    $id = trim(fgets(STDIN));

    if (isset($data[$id])) {
        echo "ID: $id\n";
        echo "Name: " . $data[$id]['name'] . "\n";
        echo "Email: " . $data[$id]['email'] . "\n";
    } else {
        echo "Record not found.\n";
    }
}

// Function to update a record
function update(&$data) {
    echo "\nEnter ID to update: ";
    $id = trim(fgets(STDIN));

    if (isset($data[$id])) {
        echo "Enter new Name (Current: " . $data[$id]['name'] . "): ";
        $name = trim(fgets(STDIN));

        echo "Enter new Email (Current: " . $data[$id]['email'] . "): ";
        $email = trim(fgets(STDIN));

        $data[$id] = ['name' => $name, 'email' => $email];
        echo "Record updated.\n";
    } else {
        echo "Record not found.\n";
    }
}

// Function to delete a record
function delete(&$data) {
    echo "\nEnter ID to delete: ";
    $id = trim(fgets(STDIN));

    if (isset($data[$id])) {
        unset($data[$id]);
        echo "Record with ID $id deleted.\n";
    } else {
        echo "Record not found.\n";
    }
}

// Main program loop
do {
    showMenu();
    $choice = trim(fgets(STDIN));

    switch ($choice) {
        case 1:
            create($data);
            break;
        case 2:
            read($data);
            break;
        case 3:
            update($data);
            break;
        case 4:
            delete($data);
            break;
        case 5:
            echo "Exiting...\n";
            break;
        default:
            echo "Invalid option. Please try again.\n";
            break;
    }
} while ($choice != 5);

?>
