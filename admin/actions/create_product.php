<?php 

    session_start();

    if ($_SESSION['administrator'] == 'f') {
        header('Location: ../../main.php');
        exit;
    }

    if (empty($_SESSION['nick'])) {
        header('Location: ../../index.php');
        exit;
    }


    $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

    $queryGetCategories = 'SELECT * FROM game_categories';

    $result = pg_query($connection, $queryGetCategories);

    $categories = pg_fetch_all($result);

    if (!empty($_POST)){
        $name = $_POST['name'];
        $category_id = $_POST['category_id'];
        $price = $_POST['price'];
        $amount = $_POST['given_amount'];
        $item = $_POST['given_item'];

        if (!empty($_POST['discount'])) {
            $discount = $_POST['discount'];
        }
        else
        {
            $discount = 0;
        }

        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Отсутствует название';
        }
        if (empty($category_id)) {
            $errors['category_id'] = 'Отсутствует категория';
        }
        if (empty($price)) {
            $errors['price'] = 'Отсутствует цена';
        }
        if (empty($_FILES['image']['name'])) {
            $errors['image'] = 'Картинка отсутствует';
        }
        if (empty($amount)) {
            $errors['amount'] = 'Отсутствует кол-во наград';
        }
        if (empty($item)) {
            $errors['item'] = 'Отсутствует награда';
        }

        if (empty($errors)) {
            $tmpFile = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];

            move_uploaded_file($tmpFile, '../../productimgs/'.$fileName);

            $createdAt = new DateTime();
            $createdAtString = $createdAt -> format("Y-m-d");

            $connection = pg_connect('host=db dbname=db000103 user=000103 password=2api6l');

            $query = 'INSERT INTO game_products (category_id, name, price, discount, image, sell_date, given_amount, given_item) VALUES ($1, $2, $3, $4, $5, $6, $7, $8)';

            $parametrs = [
                'category_id' => $category_id,
                'name' => $name,
                'price' => $price,
                'discount' => $discount,
                'image' => $fileName,
                'sell_date' => $createdAtString,
                'given_amount' => $amount,
                'given_item' => $item
            ];

            $result = pg_query_params($connection, $query, $parametrs);

            if ($result !== false) {
                Header('Location: ../products.php');
                exit;
            }
        }
    }
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="icon" href="../../siteimgs/MTG.png" type="image/x-icon">
        <title>Создание</title>
    </head>
    <body class="bg-dark bg-gradient text-light" style="
    background-repeat: no-repeat;
    background-size:100%;">
        <?php include 'header.php'; ?>

        <div class="container">
            <h3>Создание товара</h3>

            <form method="post" action="create_product.php" enctype="multipart/form-data">
                <div class="mb-3"> 
                    <label class="form-label" for="name">Название</label>
                    <input value="<?=$name ?? ''?>" name="name" type="text" class="text-light bg-dark form-control <?php if (!empty($errors['name'])): ?>is-invalid<?php endif; ?>" id="name">
                    <?php if (!empty($errors['name'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['name'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="category_id">Категория</label>
                    <select name="category_id" class="text-light bg-dark form-select" area-lable="Выберите категорию">
                        <?php foreach ($categories as $category): ?>
                            <option value=<?= $category['id'] ?>><?= $category['category_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="price">Цена</label>
                    <input value="<?=$price ?? ''?>" name="price" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['price'])): ?>is-invalid<?php endif; ?>" id="price">
                    <?php if (!empty($errors['price'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['price'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="input-group mb-3"> 
                    <div class="text-light bg-dark input-group-text">
                        <input value="1"<?php if (!empty($_POST['discount'])): ?>checked<?php endif; ?> name="discount" type="checkbox" class="text-light bg-dark form-check-input mt-0" id="discount">
                    </div>
                    <div class="text-light bg-dark input-group-text">
                        <label class="text-light bg-dark form-check-label" for="discount">Скидка</label>
                    </div>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="image">Изображение</label>
                    <input name="image" type="file" class="text-light bg-dark form-control <?php if (!empty($errors['image'])): ?>is-invalid<?php endif; ?>" id="image">
                    <?php if (!empty($errors['image'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['image'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="given_item">Награда за покупку</label>
                    <select name="given_item" class="text-light bg-dark form-select" area-lable="Выберите награду">   
                        <option value="1">Монеты</option>
                        <option value="2">Здоровье</option>
                        <option value="3">Выносливость</option>
                        <option value="4">Выносливость (доступно > 100)</option>
                    </select>
                </div>

                <div class="mb-3"> 
                    <label class="form-label" for="given_amount">Кол-во награды за покупку</label>
                    <input value="<?=$amount ?? ''?>" name="given_amount" type="number" class="text-light bg-dark form-control <?php if (!empty($errors['amount'])): ?>is-invalid<?php endif; ?>" min="1" id="given_amount">
                    <?php if (!empty($errors['given_amount'])): ?>
                        <div class="invalid-feedback">
                            <?=$errors['amount'] ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-outline-success">Создать</button>
                <button type="reset" class="btn btn-outline-danger">Сбросить</button>
                <a href="../products.php" class="btn btn-outline-light">Отменить</a>
            </form>
        </div>

        <?php include '../footer.php'; ?>
    </body>
</html>