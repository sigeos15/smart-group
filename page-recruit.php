<?php
get_header();

?>

<?php echo get_template_part('/inc/page-header', null, [
    'title' => 'recruit',
    'sub_title' => '会社紹介',
    'page' => 'recruit',
]); ?>
<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>

<section class="recruit-header">
    <div class="recruit-header__inner margin-center load-fade">
        <div class="recruit-header__img">
            <picture>
                <source srcset="<?php echo get_theme_file_uri('/build/images/p-recruit-img1-pc.png') ?>" media="(min-width: 960px)">
                <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/p-recruit-img1-sm.png') ?>" alt="">
            </picture> 
        </div>
        <div class="recruit-header__body">
            <h2 class="recruit-header__title font-heavy">私たちと一緒に<br>働きませんか？</h2>
            <p class="recruit-header__text">クライアント企業のニーズがより専門化・高度化する現代において、スマートグループは様々な事業を展開し、クライアントの発展・反映に貢献しています。<br>
総合インフラサービス企業として社会的責任を果たすために情熱を持ち、共に<span class="recruit-header__text--span">スマート</span>に働くことができる方を求めています。</p>
            <a class="recruit-header__link font-medium" href="<?php echo site_url('/business'); ?>">
            事業案内はこちら
            <span class="recruit-header__link--asset">
                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="8" viewBox="0 0 6 8">
                <g id="downwards-arrow-key" transform="translate(-58.65 8) rotate(-90)">
                    <g id="keyboard-arrow-down" transform="translate(0 58.65)">
                    <path id="パス_156553" data-name="パス 156553" d="M.933,58.65,4,62.38l3.067-3.73L8,59.785,4,64.65,0,59.785Z" transform="translate(0 -58.65)" fill="#888"/>
                    </g>
                </g>
                </svg>
            </span>
            </a>
        </div>
    </div>

</section>


<section class="recruit-switch margin-center ">
    <h2 class="recruit-switch__title t-center font-heavy t-center scroll-up">テレフォンアポインター／正社員<br>募集要項</h2>
    <ul class="recruit-switch--ul d-grid scroll-up">
        <li class="recruit-switch--li font-bold flex-ce js-tab <?php echo $_GET['flag'] === 'telephone' ? 'is-active' : ''; ?> <?php echo $_GET['flag'] ?? 'is-active'; ?>">テレフォンアポインター</li>
        <li class="recruit-switch--li font-bold flex-ce js-tab <?php echo $_GET['flag'] === 'employee' ? 'is-active' : ''; ?>">正社員</li>
    </ul>
</section>

<section class="recruit-panel margin-center">
    <ul class="recruit-panel--ul margin-center">
        <li class="recruit-panel--li js-panel scroll-up <?php echo $_GET['flag'] === 'telephone' ? 'is-show' : ''; ?> <?php echo $_GET['flag'] ?? 'is-show'; ?>">
            <?php echo get_template_part('/template/recruit', 'telephone'); ?>
        </li>
        <li class="recruit-panel--li js-panel scroll-up <?php echo $_GET['flag'] === 'employee' ? 'is-show' : ''; ?>">
            <?php echo get_template_part('/template/recruit', 'employee'); ?>
        </li>
    </ul>
</section>


<section class="recruit-member">
    <h2 class="recruit-member__title t-center font-heavy">スマートグループのメンバー</h2>
    <p class="recruit-member__sub-title t-center font-bold font-multi-display">Smart Group Members</p>
    <div class="container-m">
        <ul class="recruit-member--ul d-grid">
            <li class="recruit-member--li">
                <div class="recruit-member__img">
                    <picture>
                        <source srcset="<?php echo get_theme_file_uri('/build/images/recruit-member1-pc.png') ?>" media="(min-width: 960px)">
                        <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/recruit-member1-sm.png') ?>" alt="">
                    </picture> 
                </div>
                <div class="recruit-member__body">
                    <div class="recruit-member__body__inner margin-center">
                        <p class="recruit-member__body__name-top font-medium">統括マネージャー</p>
                        <h3 class="recruit-member__body__name font-bold">畑 秀典</h3>
                        <p class="recruit-member__body__name-bottom font-multi-display text-uppercase">Hidenori Hata</p>
                        <p class="recruit-member__body__text">トライ&エラーできる職場環境。私たちは全てに本気です。共に学び、共に成長し、共に喜び合いましょう！スマートグループは貴方の活躍を待っています。</p>
                    </div>
                </div>
            </li>
            <li class="recruit-member--li">
                <div class="recruit-member__img">
                    <picture>
                        <source srcset="<?php echo get_theme_file_uri('/build/images/recruit-member2-pc.png') ?>" media="(min-width: 960px)">
                        <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/recruit-member2-sm.png') ?>" alt="">
                    </picture> 
                </div>
                <div class="recruit-member__body">
                    <div class="recruit-member__body__inner margin-center">
                        <p class="recruit-member__body__name-top font-medium">営業</p>
                        <h3 class="recruit-member__body__name font-bold">川村 千春</h3>
                        <p class="recruit-member__body__name-bottom font-multi-display text-uppercase">Chiharu Kawamura</p>
                        <p class="recruit-member__body__text">まずスマートグループに入ればあなたの営業の概念は必ず変わります！営業、本当楽しいですよ！あと私は仕事関係なくみんなで遊ぶ時間が大好き！一緒に働ける日を心待ちにしています。</p>
                    </div>
                </div>
            </li>
            <li class="recruit-member--li">
                <div class="recruit-member__img">
                    <picture>
                        <source srcset="<?php echo get_theme_file_uri('/build/images/recruit-member3-pc.png') ?>" media="(min-width: 960px)">
                        <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/recruit-member3-sm.png') ?>" alt="">
                    </picture> 
                </div>
                <div class="recruit-member__body">
                    <div class="recruit-member__body__inner margin-center">
                        <p class="recruit-member__body__name-top font-medium">営業</p>
                        <h3 class="recruit-member__body__name font-bold">島田 涼平</h3>
                        <p class="recruit-member__body__name-bottom font-multi-display text-uppercase">Ryohei Shimada</p>
                        <p class="recruit-member__body__text">こんにちわ！営業の島田です！営業力って何だろうと常に考えています(嘘です)自分はまだまだですが、これから一緒に成長を感じれる人が入ってきてほしいです！</p>
                    </div>
                </div>
            </li>
            <li class="recruit-member--li">
                <div class="recruit-member__img">
                    <picture>
                        <source srcset="<?php echo get_theme_file_uri('/build/images/recruit-member4-pc.png') ?>" media="(min-width: 960px)">
                        <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/recruit-member4-sm.png') ?>" alt="">
                    </picture> 
                </div>
                <div class="recruit-member__body">
                    <div class="recruit-member__body__inner margin-center">
                        <p class="recruit-member__body__name-top font-medium">Webマーケティング営業</p>
                        <h3 class="recruit-member__body__name font-bold">畠山 開成</h3>
                        <p class="recruit-member__body__name-bottom font-multi-display text-uppercase">KAISEI HATAKEYAMA</p>
                        <p class="recruit-member__body__text">僕は営業が未経験でまだ入社したばかりです。スマートグループは研修制度が充実していて先輩の方達は優しく教え方が上手なので入社して良かったと心から思っています。早く独り立ちして一人前の営業になる為に今日も頑張ります！</p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>

<?php
get_footer();
?>