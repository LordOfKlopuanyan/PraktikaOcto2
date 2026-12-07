<div class="col-3 text-light">
    <div class="card mb-3 bg-dark">
        <img src="productimgs/<?=$product['image']?>" class="img-fluid rounded" style="margin-left: auto;
    margin-right: auto;
    max-width:180px; 
    max-height:180px;">
        <div class="card-body inline-block">
            <p class="text-light card-title" style="font-size:18px;"><?= $product['name'] ?></p>
            <p class="text-light card-text small">
                <?= $product['price'] ?> ⛀
                <a href="shop.php?category=<?= $product['category_id']?>" class="m-1"><?= $product['category_name'] ?></a>
                <?php if ($product['discount'] == 't'): ?>
                    <small class="bg-danger rounded p-1 text-white"><b>Скидка</b></small>
                <?php endif; ?>
            </p>
            <p class="card-text d-inline-flex"><a href="shop_buy.php?id=<?= $product['product_id'] ?>" role="button" class="a btn btn-success">Купить</a>
        </div>
    </div>
</div>