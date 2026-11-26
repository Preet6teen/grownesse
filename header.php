<?php
/**
 * Grownesse Theme Header
 *
 * @package Grownesse
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Fullscreen Slide-Down Mega Menu -->
<div class="megamenu" style="display: none;">
    <div class="megamenu-main">
        <div class="megamenu-bg-main">
            <div id="w-node-d403af20-9f8a-6010-4ea3-6299511a8b0e-511a8b0b" class="megamenu-bg-left"></div>
            <div id="w-node-d403af20-9f8a-6010-4ea3-6299511a8b0f-511a8b0b" class="megamenu-bg-right"></div>
        </div>
        <div class="megamenu-text">
            <div class="rt-container-xl rt-change-sizing rt-chnage-height">
                <div class="megamenu-text-main">
                    <div class="megamenu-nav">
                        <!-- Dropdown 1: Home -->
                        <div class="dropdown-three w-dropdown">
                            <div class="dropdown-toggle-three w-dropdown-toggle">
                                <div class="rt-text-style-h4"><?php esc_html_e('Home', 'grownesse'); ?></div>
                                <img width="25" height="25" alt="Plus Icon" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b742_Plus%20Icon.svg" class="plus" />
                            </div>
                            <nav class="dropdown-list-three w-dropdown-list">
                                <a href="<?php echo esc_url(home_url('/home-one')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Home One', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/home-two')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Home Two', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/home-three')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Home Three', 'grownesse'); ?></a>
                            </nav>
                        </div>
                        <!-- Dropdown 2: Pages -->
                        <div class="dropdown-three w-dropdown">
                            <div class="dropdown-toggle-three w-dropdown-toggle">
                                <div class="rt-text-style-h4"><?php esc_html_e('Pages', 'grownesse'); ?></div>
                                <img width="25" height="25" alt="Plus Icon" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b742_Plus%20Icon.svg" class="plus" />
                            </div>
                            <nav class="dropdown-list-three w-dropdown-list">
                                <div class="w-layout-grid nav-dropdown-grid">
                                    <div class="nav-grid-one">
                                        <a href="<?php echo esc_url(home_url('/about-one')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('About One', 'grownesse'); ?></a>
                                        <a href="<?php echo esc_url(home_url('/about-two')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('About Two', 'grownesse'); ?></a>
                                        <a href="<?php echo esc_url(home_url('/about-three')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('About Three', 'grownesse'); ?></a>
                                        <a href="<?php echo esc_url(home_url('/service-one')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Service One', 'grownesse'); ?></a>
                                        <a href="<?php echo esc_url(home_url('/service-two')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Service Two', 'grownesse'); ?></a>
                                    </div>
                                    <div class="nav-grid-one">
                                        <a href="<?php echo esc_url(home_url('/team')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Team', 'grownesse'); ?></a>
                                        <a href="<?php echo esc_url(home_url('/team-details')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Team Details', 'grownesse'); ?></a>
                                        <a href="<?php echo esc_url(home_url('/pricing')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Pricing', 'grownesse'); ?></a>
                                        <a href="<?php echo esc_url(home_url('/404')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('404 Page', 'grownesse'); ?></a>
                                    </div>
                                </div>
                            </nav>
                        </div>
                        <!-- Dropdown 3: Portfolio -->
                        <div class="dropdown-three w-dropdown">
                            <div class="dropdown-toggle-three w-dropdown-toggle">
                                <div class="rt-text-style-h4"><?php esc_html_e('Portfolio', 'grownesse'); ?></div>
                                <img width="25" height="25" alt="Plus Icon" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b742_Plus%20Icon.svg" class="plus" />
                            </div>
                            <nav class="dropdown-list-three w-dropdown-list">
                                <a href="<?php echo esc_url(home_url('/portfolio-one')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Portfolio One', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/portfolio-two')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Portfolio Two', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/portfolio-three')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Portfolio Three', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/portfolio-details')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Portfolio Details', 'grownesse'); ?></a>
                            </nav>
                        </div>
                        <!-- Dropdown 4: Blog -->
                        <div class="dropdown-three w-dropdown">
                            <div class="dropdown-toggle-three w-dropdown-toggle">
                                <div class="rt-text-style-h4"><?php esc_html_e('Blog', 'grownesse'); ?></div>
                                <img width="25" height="25" alt="Plus Icon" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b742_Plus%20Icon.svg" class="plus" />
                            </div>
                            <nav class="dropdown-list-three w-dropdown-list">
                                <a href="<?php echo esc_url(home_url('/blog-one')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Blog One', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/blog-two')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Blog Two', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/blog-three')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Blog Three', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/blog-details')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Blog Details', 'grownesse'); ?></a>
                            </nav>
                        </div>
                        <!-- Dropdown 5: Contact -->
                        <div class="dropdown-three w-dropdown">
                            <div class="dropdown-toggle-three w-dropdown-toggle">
                                <div class="rt-text-style-h4"><?php esc_html_e('Contact', 'grownesse'); ?></div>
                                <img width="25" height="25" alt="Plus Icon" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b742_Plus%20Icon.svg" class="plus" />
                            </div>
                            <nav class="dropdown-list-three w-dropdown-list">
                                <a href="<?php echo esc_url(home_url('/contact-one')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Contact One', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/contact-two')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Contact Two', 'grownesse'); ?></a>
                                <a href="<?php echo esc_url(home_url('/contact-three')); ?>" class="rt-heading-other-2 w-dropdown-link"><?php esc_html_e('Contact Three', 'grownesse'); ?></a>
                            </nav>
                        </div>
                    </div>

                    <!-- Right Column: Contact & Socials -->
                    <div class="megamenu-contact">
                        <div class="megamenu-contact-address">
                            <div class="megamenu-contact-title">
                                <div class="rt-heading-other-1"><?php esc_html_e('Get in touch', 'grownesse'); ?></div>
                            </div>
                            <div class="megamenu-contact-address-box">
                                <div class="megamenu-contact-address-main">
                                    <div class="megamenu-contact-icon">
                                        <img width="19" height="20" alt="Call" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b747_Call.svg" loading="lazy" />
                                    </div>
                                    <div>
                                        <div><?php esc_html_e('Phone', 'grownesse'); ?></div>
                                        <a href="tel:8884567890">(888) 456 7890</a>
                                    </div>
                                </div>
                                <div class="megamenu-contact-address-main">
                                    <div class="megamenu-contact-icon">
                                        <img width="23" height="18" alt="Email" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b749_Email.svg" loading="lazy" />
                                    </div>
                                    <div>
                                        <div><?php esc_html_e('Email now', 'grownesse'); ?></div>
                                        <a href="mailto:info@example.com">info@example.com</a>
                                    </div>
                                </div>
                                <div class="megamenu-contact-address-main">
                                    <div class="megamenu-contact-icon">
                                        <img width="21" height="25" alt="Location" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b748_Location.svg" loading="lazy" />
                                    </div>
                                    <div>
                                        <div><?php esc_html_e('Office address', 'grownesse'); ?></div>
                                        <div class="div-block-471">
                                            <div>410 Sandtown, California 94001, USA</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="megamenu-social">
                            <div class="megamenu-contact-title padding-bottom-twenty">
                                <div class="rt-heading-other-1"><?php esc_html_e('Social link', 'grownesse'); ?></div>
                            </div>
                            <div class="megamenu-social-main">
                                <a href="https://www.dribbble.com/" target="_blank" rel="noopener" class="megamenu-social-block underline-off w-inline-block">
                                    <div class="megamenu-social-image"><img width="18" height="17" alt="Dribbble" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b74c_Group%201009003426.svg" loading="lazy" class="rt-social-link" /></div>
                                    <div>Dribbble</div>
                                </a>
                                <a href="https://www.pinterest.com/" target="_blank" rel="noopener" class="megamenu-social-block underline-off w-inline-block">
                                    <div class="megamenu-social-image"><img width="18" height="17" alt="Pinterest" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b743_Pinterest%20.svg" loading="lazy" class="rt-social-link" /></div>
                                    <div>Pinterest</div>
                                </a>
                                <a href="https://www.linkedin.com/" target="_blank" rel="noopener" class="megamenu-social-block underline-off w-inline-block">
                                    <div class="megamenu-social-image"><img width="16" height="16" alt="LinkedIn" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b744_Group%201009003427.svg" loading="lazy" class="rt-social-link" /></div>
                                    <div>LinkedIn</div>
                                </a>
                                <a href="https://www.facebook.com/" target="_blank" rel="noopener" class="megamenu-social-block underline-off w-inline-block">
                                    <div class="megamenu-social-image"><img width="15" height="16" alt="Facebook" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b746_Facebook%20(6).svg" loading="lazy" class="rt-social-link" /></div>
                                    <div>Facebook</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rt-top-logo">
            <div class="rt-container-xl rt-auto">
                <div class="rt-menu-logo">
                    <div>
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <div class="rt-text-style-h6 rt-color-white rt-logo-main">Grownesse</div>
                        </a>
                    </div>
                    <div class="rt-cross">
                        <img width="25" height="25" alt="Close" src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800c25fbb41da896cf8b742_Plus%20Icon.svg" class="cross" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Primary Floating Header Navigation Bar -->
<header role="banner" class="rt-nav-bar-v3 w-nav">
    <div class="rt-nav-wrapper">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="rt-logo-v3 w-nav-brand">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                echo '<div class="rt-text-style-h6 rt-color-white rt-logo-main">Grownesse</div>';
            }
            ?>
        </a>
        <nav role="navigation" class="rt-van-erapper w-nav-menu">
            <!-- Home dropdown -->
            <div class="rt-nav-link w-dropdown">
                <div class="rt-dropdown-toggle w-dropdown-toggle">
                    <div class="rt-small-tag rt-nav-icon"><?php esc_html_e('Home', 'grownesse'); ?></div>
                    <div class="rt-nav-arrow-wrapper">
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800bcab27168113abd9af33_Vector%201067.svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-black" />
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800be083a7707634c06f840_Vector%201067%20(1).svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-orange" />
                    </div>
                </div>
                <nav class="rt-dropdown-list w-dropdown-list">
                    <a href="<?php echo esc_url(home_url('/home-one')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Home One', 'grownesse'); ?></a>
                    <a href="<?php echo esc_url(home_url('/home-two')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Home Two', 'grownesse'); ?></a>
                    <a href="<?php echo esc_url(home_url('/home-three')); ?>" class="rt-dropdown-main rt-bottom-main w-dropdown-link"><?php esc_html_e('Home Three', 'grownesse'); ?></a>
                </nav>
            </div>

            <!-- Pages dropdown with Megamenu -->
            <div class="rt-nav-link rt-menu w-dropdown">
                <div class="rt-dropdown-toggle w-dropdown-toggle">
                    <div class="rt-small-tag rt-nav-icon"><?php esc_html_e('Pages', 'grownesse'); ?></div>
                    <div class="rt-nav-arrow-wrapper">
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800bcab27168113abd9af33_Vector%201067.svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-black" />
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800be083a7707634c06f840_Vector%201067%20(1).svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-orange" />
                    </div>
                </div>
                <nav class="rt-dropdown-list rt-megamenu pad-off w-dropdown-list">
                    <div class="rt-nav-wrapper-main">
                        <div class="rt-nav-wrapper-item">
                            <a href="<?php echo esc_url(home_url('/about-one')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('About One', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/about-two')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('About Two', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/about-three')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('About Three', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/portfolio-one')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Portfolio One', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/portfolio-two')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Portfolio Two', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/portfolio-three')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Portfolio Three', 'grownesse'); ?></a>
                        </div>
                        <div class="rt-nav-wrapper-item">
                            <a href="<?php echo esc_url(home_url('/portfolio-details')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Portfolio Details', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/pricing')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Pricing', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/blog-one')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Blog One', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/blog-two')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Blog Two', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/blog-three')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Blog Three', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/blog-details')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Blog Details', 'grownesse'); ?></a>
                        </div>
                        <div class="rt-nav-wrapper-item">
                            <a href="<?php echo esc_url(home_url('/team')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Team', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/team-details')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Team Details', 'grownesse'); ?></a>
                            <a href="<?php echo esc_url(home_url('/404')); ?>" class="rt-dropdown-main rt-bottom-main w-dropdown-link"><?php esc_html_e('404 Page', 'grownesse'); ?></a>
                        </div>
                        <div class="rt-nav-image">
                            <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/67ff350357bf51cc45c3d133_img%20-%202025-04-16T101121.941.webp" loading="lazy" width="230" height="216" alt="Agency Creative" class="rt-auto-fit" />
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Service dropdown -->
            <div class="rt-nav-link w-dropdown">
                <div class="rt-dropdown-toggle w-dropdown-toggle">
                    <div class="rt-small-tag rt-nav-icon"><?php esc_html_e('Service', 'grownesse'); ?></div>
                    <div class="rt-nav-arrow-wrapper">
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800bcab27168113abd9af33_Vector%201067.svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-black" />
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800be083a7707634c06f840_Vector%201067%20(1).svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-orange" />
                    </div>
                </div>
                <nav class="rt-dropdown-list w-dropdown-list">
                    <a href="<?php echo esc_url(home_url('/service-one')); ?>" class="rt-dropdown-main rt-top-main w-dropdown-link"><?php esc_html_e('Service One', 'grownesse'); ?></a>
                    <a href="<?php echo esc_url(home_url('/service-two')); ?>" class="rt-dropdown-main rt-bottom-main w-dropdown-link"><?php esc_html_e('Service Two', 'grownesse'); ?></a>
                </nav>
            </div>

            <!-- Contact dropdown -->
            <div class="rt-nav-link w-dropdown">
                <div class="rt-dropdown-toggle w-dropdown-toggle">
                    <div class="rt-small-tag"><?php esc_html_e('Contact', 'grownesse'); ?></div>
                    <div class="rt-nav-arrow-wrapper">
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800bcab27168113abd9af33_Vector%201067.svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-black" />
                        <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6800be083a7707634c06f840_Vector%201067%20(1).svg" loading="lazy" width="10" height="8" alt="Arrow" class="rt-menu-arrow rt-orange" />
                    </div>
                </div>
                <nav class="rt-dropdown-list w-dropdown-list">
                    <a href="<?php echo esc_url(home_url('/contact-one')); ?>" class="rt-dropdown-main rt-top-main w-dropdown-link"><?php esc_html_e('Contact One', 'grownesse'); ?></a>
                    <a href="<?php echo esc_url(home_url('/contact-two')); ?>" class="rt-dropdown-main w-dropdown-link"><?php esc_html_e('Contact Two', 'grownesse'); ?></a>
                    <a href="<?php echo esc_url(home_url('/contact-three')); ?>" class="rt-dropdown-main rt-bottom-main w-dropdown-link"><?php esc_html_e('Contact Three', 'grownesse'); ?></a>
                </nav>
            </div>
        </nav>

        <!-- Right Utilities: Social + Hamburger -->
        <div class="rt-nav-main">
            <div class="rt-social-media-wrapper">
                <a href="https://facebook.com" target="_blank" rel="noopener" class="rt-social-icon-nav w-inline-block">
                    <div class="rt-small-tag rt-position-relative rt-text-white">Facebook</div>
                    <div class="rt-button-overlay-2"></div>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener" class="rt-social-icon-nav w-inline-block">
                    <div class="rt-small-tag rt-position-relative rt-text-white">Instagram</div>
                    <div class="rt-button-overlay-2"></div>
                </a>
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="rt-social-icon-nav w-inline-block">
                    <div class="rt-small-tag rt-position-relative rt-text-white">LinkedIn</div>
                    <div class="rt-button-overlay-2"></div>
                </a>
            </div>

            <!-- Hamburger Toggle -->
            <div class="menu-button-main w-nav-button" role="button" aria-label="Toggle Menu">
                <div class="menu-button-line top-line"></div>
                <div class="menu-button-line middile-line"></div>
                <div class="menu-button-line bottom-line"></div>
            </div>
        </div>
    </div>
</header>
