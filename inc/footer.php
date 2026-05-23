

<?php include 'inc/right-cards.php'; ?>
<?php include 'inc/scroll-top.php'; ?>

<!--FOOTER BANNER-->
<?php

$footerBanners = [
    [
        "title" => "初めての方",
        "image" => "https://demo.tcd-theme.com/tcd110/wp-content/uploads/2024/11/footer1.jpg",
        "link" => "#"
    ],
    [
        "title" => "アクセス",
        "image" => "https://demo.tcd-theme.com/tcd110/wp-content/uploads/2024/11/footer2.jpg",
        "link" => "#"
    ],
    [
        "title" => "採用情報",
        "image" => "https://demo.tcd-theme.com/tcd110/wp-content/uploads/2024/11/footer3.jpg",
        "link" => "#"
    ]
];

?>

<section class="footer-banner-section">

    <div class="footer-banner-grid">
        <?php foreach($footerBanners as $banner): ?>

            <a href="<?= $banner['link']; ?>" class="footer-banner-item">

                <div class="footer-banner-image">

                    <img 
                        src="<?= $banner['image']; ?>" 
                        alt="<?= $banner['title']; ?>"
                    >

                </div>

                <p class="footer-banner-title">
                    <?= $banner['title']; ?>
                </p>

            </a>

        <?php endforeach; ?>

    </div>

</section>
<?php

$footerMenus = [
    [
        "title" => "メニュー",
        "items" => [
            "当院について",
            "診療案内",
            "よくある質問",
            "アクセス",
            "設定マニュアル",
            "ダウンロード"
        ]
    ],

    [
        "title" => "診療一覧",
        "items" => [
            "自律神経失調症",
            "うつ病",
            "睡眠障害",
            "統合失調症",
            "パニック障害",
            "発達障害"
        ]
    ],

    [
        "title" => "その他",
        "items" => [
            "ブログ",
            "採用情報",
            "講演会",
            "書籍出版",
            "TCDとは？",
            "運営会社"
        ]
    ]
];

$snsList = [
    [
        "icon" => "fa-brands fa-instagram",
        "link" => "#"
    ],
    [
        "icon" => "fa-brands fa-x-twitter",
        "link" => "#"
    ],
    [
        "icon" => "fa-brands fa-facebook-f",
        "link" => "#"
    ],
    [
        "icon" => "fa-brands fa-youtube",
        "link" => "#"
    ]
];

?>
<footer class="footer">
    <div class="footer-top">
        <div class="footer-info">
            <p>もなど心療内科クリニック</p>
            <p>〒530-0011 大阪府大阪市中央区大深町1-2-17</p>
            <p>定休日：日曜・祝日 水曜午後</p>
            <a href="tel:06-1234-5678" class="footer-tel">
                <i class="fa-solid fa-mobile-screen"></i>
                06-1234-5678
            </a>
        </div>
        <div class="footer-schedule">
            <table>
                <tr>
                    <th>診療時間</th>
                    <th>月</th>
                    <th>火</th>
                    <th>水</th>
                    <th>木</th>
                    <th>金</th>
                    <th>土</th>
                    <th>日祝</th>
                </tr>
                <tr>
                    <td>9:00 - 13:00</td>
                    <td>●</td>
                    <td>●</td>
                    <td>●</td>
                    <td>●</td>
                    <td>●</td>
                    <td>●</td>
                    <td>／</td>
                </tr>
                <tr>
                    <td>14:00 - 18:30</td>
                    <td>●</td>
                    <td>●</td>
                    <td>／</td>
                    <td>●</td>
                    <td>●</td>
                    <td>／</td>
                    <td>／</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="footer-menu">
        <?php foreach($footerMenus as $menu): ?>
            <div class="footer-menu-column">
                <ul>
                    <?php foreach($menu['items'] as $item): ?>
                        <li>
                            <a href="#">
                                <?= $item; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="footer-bottom">
        <div class="footer-sns">
            <?php foreach($snsList as $sns): ?>
                <a href="<?= $sns['link']; ?>">
                    <i class="<?= $sns['icon']; ?>"></i>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="footer-copy">
           © 2024 TCD WordPress Theme
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="assets/js/ui.js"></script>
<script src="assets/js/slider.js"></script>
<script src="assets/js/dropdown.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/swiper-config.js"></script>
</body>
</html>