<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php /** favicon */ ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(get_theme_file_uri('/favicon_package_v0.16/apple-touch-icon.png')); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url(get_theme_file_uri('/favicon_package_v0.16/favicon-32x32.png')); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url(get_theme_file_uri('/favicon_package_v0.16/favicon-16x16.png')); ?>">
    <link rel="manifest" href="<?php echo esc_url(get_theme_file_uri('/favicon_package_v0.16/site.webmanifest')); ?>">
    <link rel="mask-icon" href="<?php echo esc_url(get_theme_file_uri('/favicon_package_v0.16/safari-pinned-tab.svg')); ?>" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <script>
        (function(d) {
            var config = {
            kitId: 'jmk0zsq',
            scriptTimeout: 3000,
            async: true
            },
            h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s)
        })(document);
    </script>

    <style type="text/css">
        .header__pc-nav-hover .header__pc-nav {
            max-width: 800px;
        }
        @media screen and (min-width: 767px){
            .container-m .our-business--ul{
                grid-template-columns:repeat(auto-fit, calc((100% - 80px) / 4));
                gap: 0 25px;
            }
            .container-m .business-group--ul{
                grid-template-columns: repeat(auto-fit, calc((100% - 80px) / 4));
                gap: 0 25px;
            }
            .rinenimg{
                width:50%;
                margin: auto;
            }
        }
        img.keieikaikaku {
            position: absolute;
            max-width: 100px;
            margin-left: 200px;
            margin-top: -50px;
        }
    </style>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> id="body">

    <header class="header <?php if ( !is_home() && !is_front_page() ){ echo 'header-2'; } ?>" id="header">
        <div class="header__wrapper position-r">
            <div class="header__inner margin-center d-flex align-items-center justify-content-between">
                <div class="header__img js-hum-img">
                    <a href="<?php echo site_url('/'); ?>">
                        <picture >
                            <source srcset="<?php echo get_theme_file_uri('/build/images/header-pc-logo.png') ?>" media="(min-width: 780px)">
                            <img class="w-100 header__img--hum-off" src="<?php echo get_theme_file_uri('/build/images/header-pc-logo.png') ?>" alt="">
                        </picture> 
                        <img class="w-100 header__img--hum-on" src="<?php echo get_theme_file_uri('/build/images/header-sm-logo-on.png') ?>" alt="">
                    </a>
                </div>
                
                <!-- SP btn -->
                <div class="header__btn flex-ce js-hum pc-none-s">
                    <div class="header__btn__inner position-r">
                        <div class="header__btn__bar header__btn__bar--top position-a"></div>
                        <div class="header__btn__bar header__btn__bar--bottom position-a"></div>
                    </div>
                </div>

                <!-- PC nav -->
                <div class="header__pc-nav pc-on-s">
                    <nav class="d-flex">
                        <ul class="header__pc-nav--ul d-flex align-items-center justify-content-between js-pc-nav">
                            <li><a href="<?php echo site_url('/'); ?>">TOP</a></li>
                            <li class="js-hover-target"><a href="<?php echo site_url('/business'); ?>" class="header__pc-nav--target">事業紹介</a>
                                <span><svg xmlns="http://www.w3.org/2000/svg" width="8" height="6" viewBox="0 0 8 6">
                                <g id="downwards-arrow-key" transform="translate(0 -58.65)">
                                    <g id="keyboard-arrow-down" transform="translate(0 58.65)">
                                    <path id="パス_156553" data-name="パス 156553" d="M.933,58.65,4,62.38l3.067-3.73L8,59.785,4,64.65,0,59.785Z" transform="translate(0 -58.65)" fill="#001522"/>
                                    </g>
                                </g>
                                </svg>
                                </span>
                            </li>
                            <li><a href="<?php echo site_url('/company'); ?>">会社紹介</a></li>
                            <li><a href="<?php echo site_url('/group-company'); ?>">グループ会社紹介</a></li>
                            <li><a href="<?php echo site_url('/recruit'); ?>">採用情報</a></li>
                        </ul>

                        <!-- cta -->
                        <a href="<?php echo site_url('/contact'); ?>" class="header__pc-nav__cta flex-ce font-bold">
                            <svg id="email_2_" data-name="email (2)" xmlns="http://www.w3.org/2000/svg" width="20" height="14" viewBox="0 0 20 14">
                                <g id="グループ_43389" data-name="グループ 43389" transform="translate(0 0)">
                                    <path id="パス_156551" data-name="パス 156551" d="M18.242,76H1.758A1.756,1.756,0,0,0,0,77.75v10.5A1.756,1.756,0,0,0,1.758,90H18.242A1.756,1.756,0,0,0,20,88.25V77.75A1.756,1.756,0,0,0,18.242,76Zm-.27,1.167-7.518,7.509a.686.686,0,0,1-.908,0L2.028,77.167ZM1.172,88.036V77.964L6.213,83Zm.856.8,5.013-5.007L8.716,85.5a1.86,1.86,0,0,0,2.568,0l1.675-1.673,5.013,5.007Zm16.8-.8L13.787,83l5.042-5.036Z" transform="translate(0 -76)" fill="#086e8a"/>
                                </g>
                            </svg>
                            お問い合わせ
                        </a>
                    </nav>
                </div>
            </div>

            <!-- hover contents -->
            <div class="header__pc-nav-hover position-a">
                <div class="header__inner margin-center d-flex align-items-center justify-content-between">
                    <div class="header__img style="opacity: 0; pointer-events: none;""></div>
                    <div class="header__pc-nav">
                        <nav class="d-flex">
                        <ul class="header__pc-nav--ul d-flex align-items-center justify-content-between">
                                <li style="opacity: 0; pointer-events: none;">TOP</li>
                                <li><a href="https://www.smart-group.jp/realestate/">不動産事業</a></li>
                                <li><a href="<?php echo site_url('/wholesale'); ?>">販売・卸し事業</a></li>
                                <li><a href="<?php echo site_url('/telecom'); ?>">通信事業</a></li>
                                <li><a href="<?php echo site_url('/sdgs'); ?>">SDGsの取り組み</a></li>
                                <li style="opacity: 0; pointer-events: none;">採用情報</li>
                            </ul>
                            <div class="header__pc-nav__cta" style="opacity: 0; pointer-events: none;">お問い合わせ</div>
                        </nav>
                    </div>
                </div>
            </div> 
    
            <!-- SP Nav -->
            <div class="header__hum position-a js-hum-nav pc-none-s">
                <div class="header__hum__inner margin-center">
                    <nav>
                        <ul class="header__hum--ul">
                            <li class="header__hum--li">
                                <a class="header__hum__link font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/'); ?>">トップページ<span class="header__hum__link--span font-multi-display text-uppercase font-normal">TOP</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/business'); ?>">事業紹介<span class="header__hum__link--span font-multi-display text-uppercase font-normal">Business</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link header__hum__link--child font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="https://www.smart-group.jp/realestate//">不動産事業<span class="header__hum__link--span font-multi-display text-uppercase font-normal">REAL ESTATE</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link header__hum__link--child font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/wholesale'); ?>">販売・卸し事業<span class="header__hum__link--span font-multi-display text-uppercase font-normal">Sales Wholesale</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link header__hum__link--child font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/telecom'); ?>">通信事業<span class="header__hum__link--span font-multi-display text-uppercase font-normal">communication</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link header__hum__link--child font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/sdgs'); ?>">SDGsの取り組み<span class="header__hum__link--span font-multi-display text-uppercase font-normal">SDGs Initiatives</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/company'); ?>">会社紹介<span class="header__hum__link--span font-multi-display text-uppercase font-normal">Company</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/group-company'); ?>">グループ会社紹介<span class="header__hum__link--span font-multi-display text-uppercase font-normal">GROUP Company</span></a>
                            </li>
                            <li class="header__hum--li">
                                <a class="header__hum__link font-source-han-sans-cjk-ja font-medium letter-spacing-l color-white" href="<?php echo site_url('/recruit'); ?>">採用情報<span class="header__hum__link--span font-multi-display text-uppercase font-normal">RECRUIT</span></a>
                            </li>
                        </ul>
                        <a href="<?php echo site_url('/contact'); ?>" class="header__hum__bottom-link header__hum__bottom-link--top d-flex align-items-center t-center font-bold position-r">
                            <svg id="email_2_" data-name="email (2)" xmlns="http://www.w3.org/2000/svg" width="20" height="14" viewBox="0 0 20 14">
                            <g id="グループ_43389" data-name="グループ 43389" transform="translate(0 0)">
                                <path id="パス_156551" data-name="パス 156551" d="M18.242,76H1.758A1.756,1.756,0,0,0,0,77.75v10.5A1.756,1.756,0,0,0,1.758,90H18.242A1.756,1.756,0,0,0,20,88.25V77.75A1.756,1.756,0,0,0,18.242,76Zm-.27,1.167-7.518,7.509a.686.686,0,0,1-.908,0L2.028,77.167ZM1.172,88.036V77.964L6.213,83Zm.856.8,5.013-5.007L8.716,85.5a1.86,1.86,0,0,0,2.568,0l1.675-1.673,5.013,5.007Zm16.8-.8L13.787,83l5.042-5.036Z" transform="translate(0 -76)" fill="#086e8a"/>
                            </g>
                            </svg>
                            弊社サービスについての<br>お問い合わせはこちら
                            <div class="header__hum__bottom-link--asset">
                                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 8 13">
                                <path id="パス_156553" data-name="パス 156553" d="M1.517,58.65,6.5,63.623l4.983-4.973L13,60.164,6.5,66.65,0,60.164Z" transform="translate(-58.65 13) rotate(-90)" fill="#086e8a"/>
                                </svg>
                            </div>
                        </a>
                        <a href="<?php echo site_url('/recruit-contact'); ?>" class="header__hum__bottom-link header__hum__bottom-link--bottom d-flex align-items-center t-center font-bold position-r">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19.999" height="23.345" viewBox="0 0 19.999 23.345">
                            <g id="email_2_" data-name="email (2)" transform="translate(-0.001 2)">
                                <g id="グループ_43389" data-name="グループ 43389" transform="translate(0 0)">
                                <g id="human" transform="translate(-36.689 -2)">
                                    <path id="パス_156923" data-name="パス 156923" d="M46.69,12.359a6.18,6.18,0,1,1,6.18-6.18,6.18,6.18,0,0,1-6.18,6.18Zm0-1.373A4.806,4.806,0,1,0,41.883,6.18a4.806,4.806,0,0,0,4.806,4.806Zm-6.123,4.295a3.433,3.433,0,0,0-2.487,3.646l.366,3.663a.687.687,0,1,1-1.366.137l-.366-3.663A4.806,4.806,0,0,1,40.2,13.959a24.6,24.6,0,0,1,3.45-.712.687.687,0,0,1,.7.362l1.739,3.319a.687.687,0,0,0,1.216,0l1.739-3.319a.687.687,0,0,1,.7-.362,24.6,24.6,0,0,1,3.45.712,4.806,4.806,0,0,1,3.481,5.105L56.3,22.727a.687.687,0,1,1-1.366-.137l.366-3.663a3.433,3.433,0,0,0-2.487-3.646,23.373,23.373,0,0,0-2.784-.605l-1.514,2.89a2.06,2.06,0,0,1-3.649,0l-1.514-2.89a23.372,23.372,0,0,0-2.784.605Z" fill="#086e8a"/>
                                </g>
                                </g>
                            </g>
                            </svg>
                            採用についての<br>お問い合わせはこちら
                            <div class="header__hum__bottom-link--asset">
                                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 8 13">
                                <path id="パス_156553" data-name="パス 156553" d="M1.517,58.65,6.5,63.623l4.983-4.973L13,60.164,6.5,66.65,0,60.164Z" transform="translate(-58.65 13) rotate(-90)" fill="#086e8a"/>
                                </svg>
                            </div>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    
    <?php echo get_template_part('/inc/breadcrumb', null, 'pc-none-s'); ?>
