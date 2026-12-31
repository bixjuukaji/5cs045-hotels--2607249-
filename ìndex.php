
<?php
require __DIR__ . '/connect.php';
$exam_hotels  = $pdo->query('SELECT hotel_ID, hotel_name FROM exam_hotel')->fetchAll();
$validhotelIds = array_map('intval', array_column($exam_hotels, 'hotel_ID'));

$errors      = [];
$hotel_name        = '';
$price     = '';
$city_id  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotel_name        = trim($_POST['name'] ?? '');
    $price     = trim($_POST['price'] ?? '');
    $city_id  = $_POST['city'] ?? '';
    if ($hotel_name === '' || mb_strlen($hotel_name) > 100) {
        $errors[] = 'hotel name is required (100 characters or fewer).';
    }
    
    if (filter_var($price, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000]]) === false) {
        $errors[] = 'price must be 1000 or more';
    }
    if ($city_id === '' || !in_array((int) $city_id, $validcityids, true)) {
        $errors[] = 'Please choose a valid city.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO exam_hotel (hotel_name,price)
                 VALUES (:name, :price)'
            );
            $stmt->execute([
                'hotel_name'        => $hotel_name,
                'price'     => (int) $price,
            ]);
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = $e->getCode() === '23000'
                ? 'A hotel with that name already exists.'
                : 'The hotel could not be saved.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf8mb4">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>Hotel Trivago</h2>
    </header>
    <section class="form-section">
        <h2>Add a hotel</h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post">
            <p>
                <label for="name">hotel name</label><br>
                <input type="text" id="name" name="name" maxlength="100" required
                       value="<?= htmlspecialchars($name) ?>">
            </p>
       
                <label for="price">price</label><br>
                <input type="number" id="price" name="price" price="1000" required
                       value="<?= htmlspecialchars($price) ?>">
            </p>
            <button type="submit">Add Hotel</button>
        </form>
    </section>

</body>
</html>
