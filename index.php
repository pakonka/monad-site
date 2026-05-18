<?php 
$page_title = 'MONAD - 心療内科クリニック';
include 'inc/head.php';
include 'data/conditions.php';
include 'data/blog-posts.php';
include 'data/news.php';
include 'data/texts.php';
include 'data/slides.php';
?>


<?php $latestNews = $newsList[0]; ?>

<?php
$heroTexts = [
    "耳を傾ける",
    "心の原因に",
    "見えない。"
];
?>

<section class="hero-slider">
    <div class="banner-logo">
        <div class="logo-icon"></div>
    </div>

    <div class="slides-container">
        <?php foreach($slides as $index => $slide): ?>
            <div class="slide <?= $index === 0 ? 'active' : ''; ?>"  ?>
                <div class="slide-bg" style="background-image: url('<?= $slide['image']; ?>');" ?></div>
                <div class="slide-content vertical-text">
                    <?php foreach($heroTexts as $text): ?>
                        <span><?= $text; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="hero-news">
        <a href="<?= $latestNews['link']; ?>" class="hero-news-link">
            <time class="hero-news-date">
                <i class="fa-regular fa-clock"></i>
                <?= $latestNews['date']; ?>
            </time>
            <p class="hero-news-title">
                <?= $latestNews['title']; ?>
            </p>
        </a>
    </div>
</section>

<!--HEADER-->
<?php include 'inc/header.php'; ?>


<!--CONTENT-->
<section class="main-content">
     <div class="vertical-text-block">

        <?php foreach($texts as $item): ?>

            <p class="
                vertical-line
                <?= $item['class'] ?? 'description'; ?>
                <?= !empty($item['offset']) ? 'offset-line' : ''; ?>
            ">
                <?= $item['text']; ?>
            </p>

        <?php endforeach; ?>

    </div>
        <div class="images-wrapper fade-up">
            <div class="image-card">
                <img src="https://demo.tcd-theme.com/tcd110/wp-content/uploads/2024/11/top-contents1.jpg" alt="">
            </div>
            <div class="image-card">
                <img src="https://demo.tcd-theme.com/tcd110/wp-content/uploads/2024/11/top-contents2.jpg" alt="">
            </div>
        </div>
        <div class="button-wrapper fade-up">
            <a href="#" class="btn-about">当院について</a>
        </div>
</section>

<section class="conditions-section fade-up">
    <h2 class="highlight">ひとりで抱えずお気軽にご相談ください</h2>
    <div class="description" style="margin-top: 40px; display: flex; flex-direction: column; gap: 15px;">
        <p>気持ちがしんどいとき、誰かに話すと心が楽になりませんか。</p> 
        <p>コミュニケーションでも時間を関係に私たちがなれれば嬉しいです。</p>
    </div>
    <div class="card-grid">
        <?php foreach($conditions as $condition): ?>
            <div class="condition-card" style="margin-top: 20px;">
                <div class="condition-image">
                    <img src="<?= $condition['image'] ?>" alt="">
                </div>
                <div class="condition-content">
                    <h3><?= $condition['title']; ?></h3>
                    <p>
                        <?= $condition['description']; ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
    </div>
    <div class="button-wrapper">
        <a href="#" class="btn-more">詳しく見る</a>
    </div>
</section>


<!--2 COLUUMN SECTION-->
<section class="two-column-section fade-up">
        <div class="vertical-text-block">
        <?php foreach($sectionTexts as $item): ?>
            <p class="
                vertical-line
                <?= $item['class'] ?? 'description'; ?>
                <?= !empty($item['offset']) ? 'offset-line' : ''; ?>
            ">
                <?= $item['text']; ?>
            </p>
        <?php endforeach; ?>
        </div>
    <div class="two-column-list">
        <!--item 1-->
        <div class="two-column-item">
            <div class="item-image">
                <img src="https://demo.tcd-theme.com/tcd110/wp-content/uploads/2024/11/top-contents3.jpg" alt="">
            </div>
            <div class="item-content">
                <p>自分を大切にするとは、自分との向き合う時間をつくること。あなた自身が気づいていない何かがわかることで、自分へのご褒美もわかる。</p>
                <a href="#" class="item-link">医師紹介</a>
            </div>
        </div>
        <!--item 2-->
        <div class="two-column-item">
            <div class="item-image">
                <img src="https://demo.tcd-theme.com/tcd110/wp-content/uploads/2024/11/top-contents4.jpg" alt="">
            </div>
            <div class="item-content">
                <p>心と身体は一体。今のあなたに必要なもの不要なもの。気づきのきっかけを支えるのも私たちの仕事。心がスッと軽くなる瞬間に立ち会います。</p>
                <a href="#" class="item-link">よくある質問</a>
            </div>
        </div>
    </div>

</section>

<!--NEWS-->

<section class="news-section">
        <h2 class="highlight fade-up">
            当院からのお知らせ
        </h2>
    <div class="news-list fade-up">
        <?php foreach($newsList as $news): ?>
                <a href="<?= $news['link']; ?>" class="news-item">
                    <time class="news-date">
                        <i class="fa-regular fa-clock"></i>
                        <?= $news['date']; ?>
                    </time>
                    <h3 class="news-title">
                        <?= $news['title']; ?>
                    </h3>
                </a>
        <?php endforeach; ?>
    </div>
    <div class="button-wrapper fade-up">
        <a href="#" class="btn-more">
            お知らせ
        </a>
    </div>
</section>

<!--BLOG-->
<?php $sliderPosts = array_slice($blogPosts, 0, 9);?>
<section class="blog-section">
    <h2 class="highlight fade-up" style="text-align: center;">ブログ</h2>
    <div class="description fade-up" style="text-align: center;">
        <p>心の構造を先進医療の見地から日々研究中。</p>
        <p>当院のブログでは、メンタルケアに役立つ情報を発信しています。</p>
    </div>

    <!-- SWIPER -->

    <div class="swiper blog-swiper fade-up">
        <div class="swiper-wrapper">
        <?php foreach($sliderPosts as $post): ?>
             <!-- SLIDE -->
            <div class="swiper-slide">
            <a href="<?= $post['link']; ?>" class="blog-card">
                <div class="blog-image">
                    <img src="<?= $post['image']; ?>" alt="">
                </div>
                <div class="blog-content">
                    <span class="blog-category"><?= $post['category']; ?></span>
                    <h3 class="blog-title"><?= $post['title']; ?></h3>
                    <time class="blog-date">
                         <i class="fa-regular fa-clock"></i>
                         <?= $post['date']; ?>
                    </time>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <!-- BUTTON -->
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>

    <div class="button-wrapper fade-up">
        <a href="blog.php" class="btn-more">
            ブログ一覧
        </a>
    </div>

</section>

</main>



<?php include 'inc/footer.php'; ?>