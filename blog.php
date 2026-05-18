<?php
$page_title = 'MONAD - ブログ';
include 'inc/head.php';
include 'inc/header.php';
include 'data/blog-posts.php';
include 'data/categories.php';
?>

<?php
$postsPerPage = 9;

$currentPage = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

if ($currentPage < 1) {
    $currentPage = 1;
}

$totalPosts = count($blogPosts);

$totalPages = ceil($totalPosts / $postsPerPage);

$startIndex = ($currentPage - 1) * $postsPerPage;

$currentPosts = array_slice(
    $blogPosts,
    $startIndex,
    $postsPerPage
);
?>




<main class="site-main" style="margin-top: 120px;">
    <h1 class="page-headline"><span>ブログ</span></h1>
    <div id="container" style="max-width: 1000px; justify-content: center; margin: 0 auto;">
        <section class="archive_blog">
            <div class="blog-filter">
                    <ol class="blog-filter-list">
                    <?php foreach($categories as $category): ?>
                        <li class="blog-filter-item">
                            <a href="<?= $category['link']; ?>">
                                <span><?= $category['name']; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    </ol>
            </div>

            <div class="blog-grid">
                <?php foreach($currentPosts as $post): ?>
                    <a href="<?= $post['link']; ?>" class="blog-card">
                        <div class="blog-image">
                            <img src="<?= $post['image']; ?>" alt="">
                        </div>
                        <div class="blog-content">
                            <span class="blog-category">
                                <?= $post['category']; ?>
                            </span>
                            <h3 class="blog-title">
                                <?= $post['title']; ?>
                            </h3>
                            <time class="blog-date">
                                <i class="fa-regular fa-clock"></i>
                                <?= $post['date']; ?>
                            </time>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="pagination">

    <?php if($currentPage > 1): ?>
        <a href="?page=<?= $currentPage - 1; ?>" class="page-arrow">
            <i class="fa-solid fa-chevron-left"></i>
        </a>
    <?php endif; ?>

    <?php for($i = 1; $i <= $totalPages; $i++): ?>

        <a
            href="?page=<?= $i; ?>"
            class="page-number <?= $i === $currentPage ? 'active' : ''; ?>"
        >
            <?= $i; ?>
        </a>

    <?php endfor; ?>

    <?php if($currentPage < $totalPages): ?>
        <a href="?page=<?= $currentPage + 1; ?>" class="page-arrow">
            <i class="fa-solid fa-chevron-right"></i>
        </a>
    <?php endif; ?>

</div>
        </section>
    </div>
</main>

<?php include 'inc/footer.php'; ?>