**index.php**

<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة علاقات العملاء مع تتبع المبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            font-family: Arial, sans-serif;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="flex justify-center items-center h-screen">
        <div class="glassmorphism-card w-96">
            <h2 class="text-3xl text-white font-bold mb-4">Welcome, <?php echo $_SESSION['username']; ?></h2>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            <div class="mt-8">
                <h2 class="text-2xl text-white font-bold mb-4">إحصائيات</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        <h3 class="text-lg">عدد العملاء</h3>
                        <p id="customer-count"></p>
                    </div>
                    <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        <h3 class="text-lg">مبيعات</h3>
                        <p id="sales-count"></p>
                    </div>
                    <div class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        <h3 class="text-lg">تتبع المبيعات</h3>
                        <p id="tracking-count"></p>
                    </div>
                </div>
            </div>
            <div class="mt-8">
                <h2 class="text-2xl text-white font-bold mb-4">روابط سريعة</h2>
                <ul class="list-none">
                    <li class="mb-4">
                        <a href="customers.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">عملاء</a>
                    </li>
                    <li class="mb-4">
                        <a href="sales.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">مبيعات</a>
                    </li>
                    <li class="mb-4">
                        <a href="tracking.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">تتبع المبيعات</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('customer-count').innerHTML = data.customers;
                document.getElementById('sales-count').innerHTML = data.sales;
                document.getElementById('tracking-count').innerHTML = data.tracking;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


**api/stats.php**

<?php
// Replace with your database connection and query
$conn = mysqli_connect("localhost", "username", "password", "database");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT COUNT(*) as customers, SUM(sales) as sales, COUNT(tracking) as tracking FROM sales";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

mysqli_close($conn);

echo json_encode($data);
?>


Note: Replace the database connection and query in `api/stats.php` with your actual database credentials and query.