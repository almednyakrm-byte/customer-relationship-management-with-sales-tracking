**create_عملاء.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Check for empty fields
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert new record into database
        $query = "INSERT INTO عملاء (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list_{mod_slug}.php
            header('Location: list_عملاء.php');
            exit;
        } else {
            $error = 'Error adding new record';
        }
    }
}

// Include header and navigation
require_once '../backend/header.php';

?>

<!-- Create new customer form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold mb-4">Create New Customer</h2>
    <form id="create-customer-form" method="POST">
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-300 rounded-md" required>
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-bold mb-2">Email:</label>
            <input type="email" id="email" name="email" class="block w-full p-2 border border-gray-300 rounded-md" required>
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-bold mb-2">Phone:</label>
            <input type="tel" id="phone" name="phone" class="block w-full p-2 border border-gray-300 rounded-md" required>
        </div>
        <div class="mb-4">
            <label for="address" class="block text-sm font-bold mb-2">Address:</label>
            <textarea id="address" name="address" class="block w-full p-2 border border-gray-300 rounded-md" required></textarea>
        </div>
        <button type="submit" name="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create Customer</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-500 mt-4"><?= $error ?></p>
    <?php endif; ?>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    // Send form data via AJAX
    document.getElementById('create-customer-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        fetch('../backend/عملاء.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_عملاء.php';
            } else {
                console.error(data.error);
            }
        })
        .catch(error => console.error(error));
    });
</script>


**backend/عملاء.php**

<?php
// Include database connection
require_once '../backend/db.php';

// Check if form data has been sent via AJAX
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['address'])) {
    // Insert new record into database
    $query = "INSERT INTO عملاء (name, email, phone, address) VALUES ('$_POST[name]', '$_POST[email]', '$_POST[phone]', '$_POST[address]')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Return success message
        echo json_encode(['success' => true]);
    } else {
        // Return error message
        echo json_encode(['error' => 'Error adding new record']);
    }
}