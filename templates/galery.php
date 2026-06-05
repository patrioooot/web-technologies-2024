<?php if (!empty($upload_result)): ?>
    <h3><?= htmlspecialchars($upload_result) ?></h3>
<?php endif; ?>

<h2>Добавить фотографию</h2>

<form method="post" enctype="multipart/form-data">

    <input
        type="file"
        name="image"
        accept=".jpg,.jpeg,.png,.gif,.webp"
        required>

    <button type="submit">
        Загрузить
    </button>

</form>

<hr>

<h2>Фотогалерея</h2>

<div
    style="
        display:flex;
        flex-wrap:wrap;
        gap:15px;
    "
>

<?php foreach ($gallery as $image): ?>

    <?php
        $smallUrl =
            "/image.php?file=" .
            urlencode(
                BASE_PATH .
                '/images/small/' .
                $image['small']
            );

        $bigUrl =
            "/image.php?file=" .
            urlencode(
                BASE_PATH .
                '/images/big/' .
                $image['big']
            );
    ?>

    <a
        href="<?= $bigUrl ?>"
        target="_blank"
    >
        <img
            src="<?= $smallUrl ?>"
            alt=""
            width="250"
        >
    </a>

<?php endforeach; ?>

</div>