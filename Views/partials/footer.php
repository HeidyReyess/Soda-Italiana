<?php
/**
 * Fancy Italian Soda - Pie de Página Compartido (Views/partials/footer.php)
 * Incluido en Views/ y Views/nosotros
 * Requiere: $base_url, $contacto (desde Config/contacto.php)
 * Opcional: $footer_is_home (bool, true en inicio para anclas locales)
 */
$footer_anchor_prefix = !empty($footer_is_home) ? '' : ($base_url . '/');
?>
    <!-- ══════════ ONDA DORADA Y PIE DE PÁGINA BURDEOS ══════════ -->
    <div class="page-footer-wave-wrap">
        <svg class="page-footer-wave-svg" viewBox="0 0 1440 74" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="footerBrightGoldWave" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#f2c14e" />
                    <stop offset="35%" stop-color="#f7d374" />
                    <stop offset="70%" stop-color="#d8ac48" />
                    <stop offset="100%" stop-color="#c9a14a" />
                </linearGradient>
            </defs>
            <path d="M0 34 C 380 68, 920 6, 1440 34 L 1440 74 L 0 74 Z" fill="#6b0a30" />
            <path d="M0 32 C 380 66, 920 4, 1440 32 L 1440 38 C 920 10, 380 72, 0 38 Z" fill="url(#footerBrightGoldWave)" />
        </svg>
    </div>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <!-- Columna 1: Marca -->
                <div class="footer-col footer-col-brand">
                    <a href="<?= $base_url ?>/" class="footer-brand-link" title="Fancy Italian Soda">
                        <span class="footer-brand-cup" aria-hidden="true">
                <img class="brand-logo-img" src="<?= $base_url ?>/Public/img/diseno/logo-vaso.png" alt="">
                        </span>
                        <span class="footer-brand-name">Fancy Italian Soda</span>
                        <svg class="footer-brand-sparks" viewBox="0 0 34 34" fill="none" stroke="#f2c14e" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                            <line x1="7" y1="12" x2="14" y2="4"></line>
                            <line x1="12" y1="19" x2="25" y2="14"></line>
                            <line x1="13" y1="26" x2="24" y2="28"></line>
                        </svg>
                    </a>

                    <p class="footer-brand-desc">
                        Bebidas frutales, burbujeantes y personalizables elaboradas con jarabes naturales y frutas frescas al instante.
                    </p>

                    <!-- Pincelada curva dorada decorativa -->
                    <svg class="footer-brand-swoosh" viewBox="0 0 240 24" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="footerSwooshGold" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#f2c14e" />
                                <stop offset="65%" stop-color="#dfbe6c" />
                                <stop offset="100%" stop-color="#c9a14a" stop-opacity="0.25" />
                            </linearGradient>
                        </defs>
                        <path d="M4 17 C 64 5, 148 4, 232 14 C 156 9, 72 11, 8 20 Z" fill="url(#footerSwooshGold)" />
                    </svg>
                </div>

                <!-- Columna 2: Enlaces rápidos -->
                <div class="footer-col footer-col-links">
                    <h4 class="footer-col-title">Enlaces rápidos</h4>
                    <span class="footer-title-bar" aria-hidden="true"></span>
                    <ul class="footer-links-list">
                        <li>
                            <a href="<?= $base_url ?>/">
                                <svg class="footer-link-icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M3 9.5L12 3l9 6.5V20a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9.5z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <span>Inicio</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $footer_anchor_prefix ?>#productos">
                                <svg class="footer-link-icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6 8h12l-1.5 11.5a2 2 0 0 1-2 1.75h-5a2 2 0 0 1-2-1.75L6 8z"></path>
                                    <path d="M5 8h14"></path>
                                    <path d="M15 3l-2 5"></path>
                                </svg>
                                <span>Productos</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $footer_anchor_prefix ?>#categorias">
                                <svg class="footer-link-icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                                </svg>
                                <span>Categorías</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $base_url ?>/nosotros">
                                <svg class="footer-link-icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                                </svg>
                                <span>Nosotros</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= $footer_anchor_prefix ?>#contacto">
                                <svg class="footer-link-icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="3"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                                <span>Contacto</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Columna 3: Contacto y redes sociales -->
                <div class="footer-col footer-col-contact">
                    <h4 class="footer-col-title">Contacto</h4>
                    <span class="footer-title-bar" aria-hidden="true"></span>
                    <ul class="footer-contact-list">
                        <li>
                            <span class="footer-contact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" />
                                </svg>
                            </span>
                            <span><?= htmlspecialchars($contacto['direccion'], ENT_QUOTES, 'UTF-8') ?></span>
                        </li>
                        <li>
                            <span class="footer-contact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z" />
                                </svg>
                            </span>
                            <a href="<?= htmlspecialchars($contacto['whatsapp_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($contacto['telefono'], ENT_QUOTES, 'UTF-8') ?></a>
                        </li>
                        <li>
                            <span class="footer-contact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4.2-8 5-8-5V6l8 5 8-5v2.2z" />
                                </svg>
                            </span>
                            <a href="mailto:<?= htmlspecialchars($contacto['correo'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($contacto['correo'], ENT_QUOTES, 'UTF-8') ?></a>
                        </li>
                        <li>
                            <span class="footer-contact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 10.41 3.3 1.9-.75 1.3L11.5 13.3V7H13z" />
                                </svg>
                            </span>
                            <span><?= htmlspecialchars($contacto['horario'], ENT_QUOTES, 'UTF-8') ?></span>
                        </li>
                    </ul>

                    <div class="footer-socials">
                        <a class="footer-social-btn" href="<?= htmlspecialchars($contacto['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                            <svg viewBox="0 0 24 24">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a>
                        <a class="footer-social-btn" href="<?= htmlspecialchars($contacto['facebook'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                            <svg viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </a>
                        <a class="footer-social-btn" href="<?= htmlspecialchars($contacto['tiktok'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <span class="footer-copyright">© 2026 Fancy Italian Soda. Todos los derechos reservados.</span>
                <span class="footer-bottom-tagline">
                    <span>Refrescantes y Únicas</span>
                    <svg class="footer-tagline-leaf" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                    </svg>
                </span>
            </div>
        </div>
    </footer>
