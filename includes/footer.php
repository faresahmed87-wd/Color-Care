    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <!-- Company Info -->
                <div class="footer-column">
                    <div class="footer-logo">
                        <a href="<?php echo baseUrl(); ?>" class="footer-logo-text">Color Care</a>
                    </div>
                    <p class="footer-description">
                        <?php echo t('home_services_desc'); ?> 
                        <?php echo t('home_about_desc'); ?>
                    </p>
                    <div class="footer-social">
                        <a href="https://www.tiktok.com/@abdellah_kapci?_t=ZS-90f0kClK9m1&_r=1" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="TikTok">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-column">
                    <h3 class="footer-title"><?php echo t('footer_quick_links'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo baseUrl(); ?>"><?php echo t('footer_home'); ?></a></li>
                        <li><a href="<?php echo baseUrl('about'); ?>"><?php echo t('home_about_us'); ?></a></li>
                        <li><a href="<?php echo baseUrl('services'); ?>"><?php echo t('home_our_services'); ?></a></li>
                        <li><a href="<?php echo baseUrl('products'); ?>"><?php echo t('nav_products'); ?></a></li>
                        <li><a href="<?php echo baseUrl('categories'); ?>"><?php echo t('nav_categories'); ?></a></li>
                        <li><a href="<?php echo baseUrl('reviews'); ?>"><?php echo t('footer_reviews'); ?></a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="footer-column">
                    <h3 class="footer-title"><?php echo t('home_our_services'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo baseUrl('service/full-body-paint'); ?>"><?php echo t('home_full_body_paint'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/spot-repairs'); ?>"><?php echo t('home_spot_repairs'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/color-matching'); ?>"><?php echo t('home_color_matching'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/paint-protection'); ?>"><?php echo t('home_paint_protection'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/custom-finishes'); ?>"><?php echo t('home_custom_finishes'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/consultation'); ?>"><?php echo t('footer_consultation'); ?></a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-column">
                    <h3 class="footer-title"><?php echo t('contact_title'); ?></h3>
                    <ul class="footer-contact">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span>
                                <a href="https://maps.app.goo.gl/D8ou2Ke2NscW2pCXA?g_st=aw" target="_blank" rel="noopener noreferrer" style="color: #64748b; text-decoration: none; transition: color 0.3s ease;">Location</a>
                            </span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <span>
                                <a href="tel:01093736888" style="color: #64748b; text-decoration: none; transition: color 0.3s ease;">01093736888</a>
                            </span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <span>
                                <a href="mailto:colorcare0@gmail.com" style="color: #64748b; text-decoration: none; transition: color 0.3s ease;">colorcare0@gmail.com</a>
                            </span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span><?php echo t('contact_hours_value'); ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; <?php echo date('Y'); ?> Color Care. <?php echo t('footer_all_rights'); ?></p>
                </div>

                <!-- Feedback / Complaints Shortcut -->
                <div style="text-align: center; margin-bottom: 8px;">
                    <a href="<?php echo baseUrl('feedback'); ?>" class="signin-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; font-size: 0.9rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            <path d="M8 10h8"/>
                            <path d="M8 14h5"/>
                        </svg>
                        <span><?php echo t('footer_feedback'); ?></span>
                    </a>
                </div>

                <div class="footer-legal">
                    <a href="<?php echo baseUrl('privacy'); ?>"><?php echo t('footer_privacy_policy'); ?></a>
                    <span>|</span>
                    <a href="<?php echo baseUrl('terms'); ?>"><?php echo t('footer_terms_of_service'); ?></a>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="<?php echo asset('js/main.js'); ?>"></script>
    <script src="<?php echo asset('js/validation.js'); ?>"></script>
</body>
</html>

