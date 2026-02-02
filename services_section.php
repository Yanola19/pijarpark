<?php
include 'db_admin.php';

$result = mysqli_query($conn, "SELECT * FROM services");
while($row = mysqli_fetch_assoc($result)) {
?>
    <div id="<?= htmlspecialchars($row['category']) ?>" class="card">
        <div class="card-image">
            <img class="img-fluid" src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
        </div>
        <div class="card-body">
            <h3 class="card-title"><?= strtoupper(htmlspecialchars($row['title'])) ?></h3>
            <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>

            <ul class="list-unstyled li-space-lg">
                <li class="media">
                    <i class="fas fa-square"></i>
                    <div class="media-body"><?= htmlspecialchars($row['facility_1']) ?></div>
                </li>
                <li class="media">
                    <i class="fas fa-square"></i>
                    <div class="media-body"><?= htmlspecialchars($row['facility_2']) ?></div>
                </li>
            </ul>

            <p class="price">Starting at <span><?= htmlspecialchars($row['price']) ?></span></p>
        </div>

        <div class="button-container">
            <a class="btn-solid-reg page-scroll" href="<?= htmlspecialchars($row['link']) ?>">DETAILS</a>

            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] == 1)) : ?>
                <!-- Tombol Edit & Delete hanya untuk admin -->
                <div class="icon-buttons">
                    <a href="edit_service.php?id=<?= $row['id'] ?>" class="btn-edit" title="Edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="delete_service.php?id=<?= $row['id'] ?>" class="btn-delete" title="Delete" onclick="return confirm('Yakin ingin menghapus layanan ini?');">
                        <i class="fas fa-trash-alt"></i> Delete
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php } ?>
