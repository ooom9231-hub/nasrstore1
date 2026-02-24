<?php 
include 'includes/header.php'; 
include 'includes/functions.php';
?>

    <main>
        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="shape-blob shape-1"></div>
            <div class="shape-blob shape-2"></div>
            <div class="container hero-container">
                <div class="hero-text">
                    <h1>النصر ستور: وجهتك للتسوق المميز</h1>
                    <p>تشكيلة واسعة من المنتجات عالية الجودة بأفضل الأسعار وخدمة عملاء استثنائية.</p>
                    <a href="#products" class="btn btn-primary">تسوق الآن</a>
                </div>
                <div class="hero-image">
                    <div class="image-placeholder main-hero-img">
                        <div class="placeholder-content">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="white"
                                stroke-width="1.5">
                                <path
                                    d="M20.42 4.83a8.13 8.13 0 0 0-1.83-2.66 9.86 9.86 0 0 0-3.35-2 12.08 12.08 0 0 0-8.91.56A15 15 0 0 0 2.1 4.54l5.3 5.3a5.06 5.06 0 0 1 1-1.39 5.23 5.23 0 0 1 2-.92 6.35 6.35 0 0 1 4.38.11 4.37 4.37 0 0 1 1.48.91l4.16-4.16z">
                                </path>
                                <path
                                    d="M11 11a5 5 0 0 0 1.25 3.39l-6.81 6.81a3 3 0 0 1-4.24 0l-.2-.2a3 3 0 0 1 0-4.24L7.84 9.94A5 5 0 0 0 11 11z">
                                </path>
                                <path
                                    d="M15.46 15.46a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-1.32 1.32a6 6 0 0 1-8.5 0l-.2-.2a6 6 0 0 1 0-8.5l1.32-1.32a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83">
                                </path>
                            </svg>
                            <span>النصر ستور للتسوق</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section id="products" class="products">
            <div class="container">
                <div class="section-header">
                    <h2>منتجاتنا المميزة</h2>
                    <p>تشكيلة متنوعة من المنتجات بجودة عالية وأسعار تنافسية.</p>
                </div>

                <div class="products-grid">
                    <?php 
                    $products = getProducts();
                    foreach ($products as $product):
                    ?>
                    <!-- Product Card -->
                    <div class="product-card" data-category="<?php echo $product['category']; ?>">
                        <div class="product-img">
                            <?php if (!empty($product['image']) && file_exists($product['image'])): ?>
                                <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px 12px 0 0;">
                            <?php else: ?>
                                <div class="card-placeholder <?php echo $product['color']; ?>"><?php echo $product['name']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p>منتج عالي الجودة</p>
                            <span class="price"><?php echo htmlspecialchars($product['price']); ?> ريال</span>
                            <button class="btn btn-sm">التفاصيل</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="about" class="about-section">
            <div class="container" style="text-align: center; max-width: 800px;">
                <div class="section-header">
                    <h2>قصتنا ورسالتنا</h2>
                </div>
                <p class="about-text">
                    في <strong>النصر ستور</strong>، نؤمن أن التسوق الجيد يجب أن يكون تجربة ممتعة وسهلة للجميع. <br>
                    انطلقت رحلتنا من رغبة حقيقية في توفير منتجات تجمع بين <strong>الجودة العالية</strong> و
                    <strong>السعر المناسب</strong>.
                    نحن لا نقدم مجرد منتجات، بل نقدم لك تجربة تسوق موثوقة تدعمك في كل اختيار.
                    <br><br>
                    سواء كنت تبحث عن أحدث المنتجات أو تريد الحصول على صفقات مميزة، فإن منتجاتنا
                    مختارة بعناية لتمنحك الثقة والرضا الذي تستحقه.
                    <br>
                    <strong>النصر ستور.. حيث الجودة تلاقي الثقة.</strong>
                </p>
            </div>
        </section>

        <!-- Benefits Section -->
        <section id="benefits" class="benefits">
            <div class="container">
                <div class="benefits-grid">
                    <div class="benefit-item">
                        <div class="icon-box">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                            </svg>
                        </div>
                        <h3>جودة مضمونة</h3>
                        <p>جميع منتجاتنا تخضع لمعايير جودة صارمة تضمن رضاكم.</p>
                    </div>
                    <div class="benefit-item">
                        <div class="icon-box">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>
                        </div>
                        <h3>أسعار تنافسية</h3>
                        <p>نوفر أفضل الأسعار مع الحفاظ على جودة المنتجات.</p>
                    </div>
                    <div class="benefit-item">
                        <div class="icon-box">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 6v6l4 2" />
                            </svg>
                        </div>
                        <h3>توصيل سريع</h3>
                        <p>طلباتكم تصل إليكم في أسرع وقت وبأمان تام.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reviews Section -->
        <section class="reviews">
            <div class="container">
                <div class="section-header">
                    <h2>آراء عملائنا</h2>
                </div>
                <div class="reviews-grid">
                    <div class="review-card">
                        <div class="stars">★★★★★</div>
                        <p>"تجربة تسوق رائعة، المنتجات ممتازة والتوصيل سريع جداً."</p>
                        <div class="customer">
                            <span class="name">سارة م.</span>
                            <span class="verified">عميل موثق</span>
                        </div>
                    </div>
                    <div class="review-card">
                        <div class="stars">★★★★★</div>
                        <p>"جودة المنتجات فوق الممتازة والأسعار مناسبة. أنصح الجميع بالتسوق من النصر ستور!"</p>
                        <div class="customer">
                            <span class="name">أحمد ع.</span>
                            <span class="verified">عميل موثق</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- New Info Section (Policies & Contact) -->
        <section id="info-section" class="info-section">
            <div class="container">
                <div class="section-header">
                    <h2>خدمة العملاء والسياسات</h2>
                    <p>نحن هنا لضمان تجربتك المثالية</p>
                </div>

                <div class="info-grid">

                    <!-- Contact Us -->
                    <div id="contact-section" class="info-card contact-card">
                        <h3>نحن بجانبك دائماً</h3>
                        <p>هل لديك استفسار أو تحتاج إلى مساعدة في اختيار المنتج المناسب؟ فريقنا متواجد لخدمتك بكل حب واهتمام.</p>
                        <ul class="contact-list">
                            <li class="contact-item">
                                <div class="contact-icon">📞</div>
                                <div class="contact-details">
                                    <span>اتصل بنا مباشرة</span>
                                    <strong>784046146</strong>
                                </div>
                            </li>
                            <li class="contact-item">
                                <div class="contact-icon">✉️</div>
                                <div class="contact-details">
                                    <span>راسلنا عبر البريد</span>
                                    <strong>nasrstoreye@gmail.com</strong>
                                </div>
                            </li>
                            <li class="contact-item">
                                <div class="contact-icon">📍</div>
                                <div class="contact-details">
                                    <span>تفضل بزيارتنا</span>
                                    <strong>صنعاء ,اليمن</strong>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Shipping -->
                    <div id="shipping" class="info-card">
                        <h3>الشحن والتوصيل</h3>
                        <p>نحرص في النصر ستور على توصيل منتجاتكم بأسرع وقت وأعلى جودة.</p>
                        <ul class="contact-list">
                            <li class="contact-item">
                                <div class="contact-icon">🚚</div>
                                <div class="contact-details">
                                    <span>توصيل سريع</span>
                                    <strong>خلال 2-4 أيام عمل</strong>
                                </div>
                            </li>
                            <li class="contact-item">
                                <div class="contact-icon">📦</div>
                                <div class="contact-details">
                                    <span>تغليف آمن</span>
                                    <strong>ضمان وصول المنتج بحالة ممتازة</strong>
                                </div>
                            </li>
                            <li class="contact-item">
                                <div class="contact-icon">✨</div>
                                <div class="contact-details">
                                    <span>شحن مجاني</span>
                                    <strong>للطلبات التي تزيد عن 200 ريال</strong>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Returns -->
                    <div id="returns" class="info-card">
                        <h3>سياسة الإرجاع</h3>
                        <p>راحتكم هي أولويتنا. إذا لم يناسبكم المنتج، نحن هنا للمساعدة.</p>
                        <ul class="contact-list">
                            <li class="contact-item">
                                <div class="contact-icon">⏱️</div>
                                <div class="contact-details">
                                    <span>مهلة الإرجاع</span>
                                    <strong>14 يوماً من تاريخ الاستلام</strong>
                                </div>
                            </li>
                            <li class="contact-item">
                                <div class="contact-icon">🛡️</div>
                                <div class="contact-details">
                                    <span>شروط الاسترجاع</span>
                                    <strong>أن يكون المنتج بحالته الأصلية</strong>
                                </div>
                            </li>
                            <li class="contact-item">
                                <div class="contact-icon">💸</div>
                                <div class="contact-details">
                                    <span>استرداد المبلغ</span>
                                    <strong>خلال 5-7 أيام عمل</strong>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>