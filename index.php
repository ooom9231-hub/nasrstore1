<?php
include 'includes/header.php';

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (isLoggedIn()) {                   
        $username = $_SESSION['user']['username'];
        $rating = intval($_POST['rating']);
        $content = trim($_POST['content']);
        
        if (!empty($content) && $rating >= 1 && $rating <= 5) {
            addReview($username, $rating, $content);
            echo "<script>alert('شكراً لك! تم إضافة تقييمك بنجاح.'); window.location.href='index.php#reviews';</script>";
        }
    } else {
        echo "<script>alert('يجب تسجيل الدخول أولاً لإضافة تقييم.'); window.location.href='login.php';</script>";
    }
}
?>

<main>
    <!-- Hero Section - Ultra Simple -->
    <section id="home" class="hero-ultra-simple">
        <div class="container">
            <div class="hero-content-ultra">
                <h1>N/S</h1>
                <h2>نصر ستور</h2>
                <p class="hero-subtitle">وجهتك للتسوق الموثوق</p>
                <a href="#products" class="btn-ultra">تصفح المنتجات</a>
            </div>
        </div>
    </section>

    <!-- Simple Rotating Text -->
    <section class="simple-rotating">
        <div class="container">
            <div class="rotating-text">
                <p class="rotating-item active">🔥 عروض حصرية</p>
                <p class="rotating-item">🚚 توصيل سريع</p>
                <p class="rotating-item">⭐ جودة مضمونة</p>
                <p class="rotating-item">💰 أسعار مناسبة</p>
            </div>
        </div>
    </section>

    <!-- Products Section - Simple -->
    <section id="products" class="products-ultra-simple">
        <div class="container">
            <div class="section-header-ultra">
                <h2>منتجاتنا</h2>
            </div>

            <!-- Simple Search -->
            <div class="search-ultra">
                <form action="index.php" method="GET">
                    <input type="text" name="search" placeholder="ابحث عن منتج..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit">بحث</button>
                </form>
            </div>

            <div class="products-grid-ultra">
                <?php 
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $products = getProducts($search);
                
                if (empty($products)):
                ?>
                <div class="no-products-ultra">
                    <p>لا توجد منتجات مطابقة</p>
                </div>
                <?php 
                else:
                    foreach ($products as $product):
                ?>
                <div class="product-card-ultra">
                    <div class="product-img-ultra">
                        <?php if (!empty($product['image']) && file_exists($product['image'])): ?>
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="img-placeholder-ultra"><?php echo substr($product['name'], 0, 2); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info-ultra">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-category-ultra"><?php echo $product['category']; ?></p>
                        
                        <form action="cart.php" method="POST" class="product-form-ultra">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            
                            <div class="form-actions-ultra">
                                <button type="submit" class="btn-add-ultra">إضافة للسلة</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- About Section - Simple -->
    <section id="about" class="about-ultra-simple">
        <div class="container">
            <div class="about-content-ultra">
                <h2>عن المتجر</h2>
                <p>متجر موثوق يقدم منتجات عالية الجودة بأسعار مناسبة</p>
                <div class="simple-features">
                    <div class="simple-feature">
                        <span>✓</span>
                        <p>جودة مضمونة</p>
                    </div>
                    <div class="simple-feature">
                        <span>✓</span>
                        <p>توصيل سريع</p>
                    </div>
                    <div class="simple-feature">
                        <span>✓</span>
                        <p>دعم فني</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section - Simple -->
    <section id="reviews" class="reviews-ultra-simple">
        <div class="container">
            <div class="section-header-ultra">
                <h2>آراء العملاء</h2>
            </div>

            <?php if (isLoggedIn()): ?>
            <div class="add-review-ultra">
                <form action="index.php" method="POST">
                    <select name="rating" class="rating-select-ultra">
                        <option value="5">⭐ ⭐ ⭐ ⭐ ⭐</option>
                        <option value="4">⭐ ⭐ ⭐ ⭐</option>
                        <option value="3">⭐ ⭐ ⭐</option>
                        <option value="2">⭐ ⭐</option>
                        <option value="1">⭐</option>
                    </select>
                    <textarea name="content" placeholder="اكتب رأيك..." rows="2"></textarea>
                    <button type="submit" name="submit_review">إرسال</button>
                </form>
            </div>
            <?php else: ?>
            <div class="login-prompt-ultra">
                <p><a href="login.php">سجل الدخول</a> لإضافة تقييم</p>
            </div>
            <?php endif; ?>

            <div class="reviews-list-ultra">
                <?php 
                $reviews = getReviews();
                if (empty($reviews)):
                ?>
                <div class="no-reviews-ultra">
                    <p>لا توجد آراء بعد</p>
                </div>
                <?php 
                else:
                    foreach ($reviews as $review): 
                        $stars = str_repeat('⭐', $review['rating']);
                ?>
                <div class="review-item-ultra">
                    <div class="stars-ultra"><?php echo $stars; ?></div>
                    <p class="review-text-ultra"><?php echo htmlspecialchars($review['content']); ?></p>
                    <span class="reviewer-ultra"><?php echo htmlspecialchars($review['username']); ?></span>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section - Simple -->
    <section class="contact-ultra-simple">
        <div class="container">
            <h2>تواصل معنا</h2>
            <div class="contact-info-ultra">
                <!-- WhatsApp Button -->
                <a href="https://wa.me/967784046146" target="_blank" class="contact-link-ultra pressable">
                    <div class="contact-item-ultra">
                        <span>📱</span>
                        <p>راسلنا على واتساب</p>
                        <span class="contact-number">784046146</span>
                    </div>
                </a>
                
                <!-- Phone Call Button -->
                <a href="tel:+967784046146" class="contact-link-ultra pressable">
                    <div class="contact-item-ultra">
                        <span>📞</span>
                        <p>اتصل بنا الآن</p>
                        <span class="contact-number">784046146</span>
                    </div>
                </a>
                
                <!-- Email Button -->
                <a href="mailto:nasrstoreye@gmail.com" class="contact-link-ultra pressable">
                    <div class="contact-item-ultra">
                        <span>✉️</span>
                        <p>ارسل لنا بريد</p>
                        <span class="contact-email">nasrstoreye@gmail.com</span>
                    </div>
                </a>
            </div>
            
          
        </div>
    </section>
</main>

<style>
    .hero-content-ultra h1 {
    color: white;
    font-size: 3rem;
    margin-bottom: 10px;
    font-weight: 800;
}

.hero-content-ultra h2 {
    color: white;
    font-size: 1.8rem;
    margin-bottom: 25px;
    font-weight: 400;
    opacity: 0.9;
}
/* Ultra Simple Colors */
:root {
    --primary: #04163d; /* Simple blue */
    --primary-dark: #1d4ed8;
    --light: #f8fafc;
    --dark: #39475e;
    --gray: #6a798d;
    --border: #cbd6e4;
    --whatsapp: #25D366;
    --phone: #3B82F6;
    --email: #EF4444;
}

/* Reset & Base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: system-ui, -apple-system, sans-serif;
    line-height: 1.6;
    color: var(--dark);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Hero Section */
.hero-ultra-simple {
    background: linear-gradient(135deg, var(--primary) 0%, #070f24 100%);
    color: white;
    padding: 60px 0;
    text-align: center;
}

.hero-content-ultra h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    font-weight: 700;
}

.hero-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 30px;
}

.btn-ultra {
    display: inline-block;
    background: white;
    color: var(--primary);
    padding: 12px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    border: 2px solid white;
    transition: all 0.2s;
    cursor: pointer;
}

.btn-ultra:hover {
    background: transparent;
    color: white;
}

.btn-ultra:active {
    transform: scale(0.95);
}

/* Rotating Text */
.simple-rotating {
    background: var(--light);
    padding: 20px 0;
    border-bottom: 1px solid var(--border);
}

.rotating-text {
    text-align: center;
    position: relative;
    height: 40px;
    overflow: hidden;
}

.rotating-item {
    position: absolute;
    width: 100%;
    opacity: 0;
    transition: opacity 0.3s;
    font-weight: 600;
    color: var(--primary);
}

.rotating-item.active {
    opacity: 1;
}

/* Section Headers */
.section-header-ultra {
    text-align: center;
    margin-bottom: 30px;
}

.section-header-ultra h2 {
    font-size: 1.8rem;
    color: var(--dark);
    font-weight: 600;
}

/* Products */
.products-ultra-simple {
    padding: 50px 0;
    background: white;
}

.search-ultra {
    max-width: 400px;
    margin: 0 auto 30px;
}

.search-ultra form {
    display: flex;
}

.search-ultra input {
    flex: 1;
    padding: 12px 15px;
    border: 2px solid var(--border);
    border-radius: 6px 0 0 6px;
    font-size: 1rem;
}

.search-ultra input:focus {
    outline: none;
    border-color: var(--primary);
}

.search-ultra button {
    background: var(--primary);
    color: white;
    border: none;
    padding: 0 20px;
    border-radius: 0 6px 6px 0;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s;
}

.search-ultra button:active {
    transform: scale(0.95);
}

.products-grid-ultra {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}

.product-card-ultra {
    border: 1px solid var(--border);
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.2s;
}

.product-card-ultra:hover {
    transform: translateY(-2px);
}

.product-img-ultra {
    height: 160px;
    overflow: hidden;
    background: var(--light);
}

.product-img-ultra img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.img-placeholder-ultra {
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, #f1f5f9, #e2e8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray);
    font-weight: 600;
    font-size: 1.5rem;
}

.product-info-ultra {
    padding: 15px;
}

.product-info-ultra h3 {
    font-size: 1rem;
    margin-bottom: 5px;
    font-weight: 600;
    color: var(--dark);
}

.product-category-ultra {
    color: var(--gray);
    font-size: 0.9rem;
    margin-bottom: 15px;
}

.form-actions-ultra {
    margin-top: 10px;
}

.btn-add-ultra {
    width: 100%;
    background: var(--primary);
    color: white;
    border: none;
    padding: 10px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.btn-add-ultra:hover {
    background: #90a4db;
}

.btn-add-ultra:active {
    transform: scale(0.95);
}

.no-products-ultra {
    grid-column: 1/-1;
    text-align: center;
    padding: 40px;
    color: var(--gray);
}

/* About */
.about-ultra-simple {
    padding: 50px 0;
    background: var(--light);
    text-align: center;
}

.about-content-ultra h2 {
    margin-bottom: 15px;
}

.about-content-ultra > p {
    color: var(--gray);
    margin-bottom: 30px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.simple-features {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.simple-feature {
    display: flex;
    align-items: center;
    gap: 10px;
}

.simple-feature span {
    color: var(--primary);
    font-weight: bold;
    font-size: 1.2rem;
}

.simple-feature p {
    font-weight: 500;
}

/* Reviews */
.reviews-ultra-simple {
    padding: 50px 0;
    background: white;
}

.add-review-ultra {
    max-width: 400px;
    margin: 0 auto 30px;
}

.add-review-ultra form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.rating-select-ultra {
    padding: 10px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 1rem;
    transition: all 0.2s;
}

.rating-select-ultra:active {
    transform: scale(0.98);
}

.add-review-ultra textarea {
    padding: 10px;
    border: 1px solid var(--border);
    border-radius: 6px;
    resize: vertical;
    min-height: 60px;
    font-family: inherit;
}

.add-review-ultra button {
    background: var(--primary);
    color: white;
    border: none;
    padding: 10px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.add-review-ultra button:active {
    transform: scale(0.95);
}

.login-prompt-ultra {
    text-align: center;
    margin-bottom: 30px;
}

.login-prompt-ultra a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
    display: inline-block;
}

.login-prompt-ultra a:active {
    transform: scale(0.95);
}

.reviews-list-ultra {
    max-width: 800px;
    margin: 0 auto;
}

.review-item-ultra {
    background: var(--light);
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
    transition: transform 0.2s;
}

.review-item-ultra:active {
    transform: scale(0.98);
}

.stars-ultra {
    color: #f59e0b;
    margin-bottom: 5px;
}

.review-text-ultra {
    margin-bottom: 10px;
    line-height: 1.5;
}

.reviewer-ultra {
    color: var(--gray);
    font-size: 0.9rem;
}

.no-reviews-ultra {
    text-align: center;
    padding: 30px;
    color: var(--gray);
}

/* Contact */
.contact-ultra-simple {
    padding: 50px 0;
    background: var(--light);
    text-align: center;
}

.contact-ultra-simple h2 {
    margin-bottom: 30px;
}

.contact-info-ultra {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 40px;
}

.contact-link-ultra {
    text-decoration: none;
    color: inherit;
    display: block;
    flex: 1;
    min-width: 250px;
    max-width: 300px;
}

.contact-item-ultra {
    background: white;
    padding: 25px;
    border-radius: 12px;
    border: 2px solid transparent;
    transition: all 0.2s;
    text-align: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.contact-link-ultra:nth-child(1) .contact-item-ultra {
    border-color: var(--whatsapp);
}

.contact-link-ultra:nth-child(2) .contact-item-ultra {
    border-color: var(--phone);
}

.contact-link-ultra:nth-child(3) .contact-item-ultra {
    border-color: var(--email);
}

.contact-link-ultra:nth-child(1) .contact-item-ultra:hover {
    background: rgba(37, 211, 102, 0.05);
}

.contact-link-ultra:nth-child(2) .contact-item-ultra:hover {
    background: rgba(84, 114, 163, 0.05);
}

.contact-link-ultra:nth-child(3) .contact-item-ultra:hover {
    background: rgba(239, 68, 68, 0.05);
}

.pressable:active .contact-item-ultra {
    transform: scale(0.95);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.contact-item-ultra span:first-child {
    font-size: 2.5rem;
    display: block;
    margin-bottom: 15px;
}

.contact-item-ultra p {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 10px;
    font-size: 1.1rem;
}

.contact-number, .contact-email {
    display: block;
    color: var(--primary);
    font-weight: 700;
    font-size: 1.2rem;
    margin-top: 10px;
}

/* Quick Contact Form */
.quick-contact-form {
    max-width: 500px;
    margin: 0 auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.quick-contact-form h3 {
    margin-bottom: 20px;
    color: var(--dark);
}

.quick-contact-form form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.quick-contact-form input,
.quick-contact-form textarea {
    padding: 12px 15px;
    border: 2px solid var(--border);
    border-radius: 8px;
    font-size: 1rem;
    font-family: inherit;
}

.quick-contact-form input:focus,
.quick-contact-form textarea:focus {
    outline: none;
    border-color: var(--primary);
}

.quick-contact-form button {
    background: var(--primary);
    color: white;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.quick-contact-form button:active {
    transform: scale(0.95);
}

/* Responsive */
@media (max-width: 768px) {
    .hero-content-ultra h1 {
        font-size: 2rem;
    }
    
    .products-grid-ultra {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    }
    
    .contact-info-ultra {
        flex-direction: column;
        align-items: center;
    }
    
    .contact-link-ultra {
        width: 100%;
        max-width: 350px;
    }
    
    .simple-features {
        flex-direction: column;
        gap: 15px;
    }
}

@media (max-width: 480px) {
    .products-grid-ultra {
        grid-template-columns: 1fr;
    }
    
    .hero-content-ultra h1 {
        font-size: 1.8rem;
    }
    
    .container {
        padding: 0 15px;
    }
    
    .contact-item-ultra {
        padding: 20px;
    }
    
    .quick-contact-form {
        padding: 20px;
    }
}
</style>

<script>
// Simple Rotating Text
document.addEventListener('DOMContentLoaded', function() {
    // Rotating text messages
    const rotatingItems = document.querySelectorAll('.rotating-item');
    let currentItem = 0;
    
    function rotateText() {
        rotatingItems.forEach(item => item.classList.remove('active'));
        rotatingItems[currentItem].classList.add('active');
        currentItem = (currentItem + 1) % rotatingItems.length;
    }
    
    // Rotate every 3 seconds
    if (rotatingItems.length > 0) {
        setInterval(rotateText, 3000);
    }
    
    // Press effect for all buttons and interactive elements
    const pressableElements = document.querySelectorAll('.btn-ultra, .btn-add-ultra, .contact-link-ultra, button, .review-item-ultra, .rating-select-ultra');
    
    pressableElements.forEach(element => {
        element.addEventListener('mousedown', function() {
            this.classList.add('pressed');
        });
        
        element.addEventListener('mouseup', function() {
            this.classList.remove('pressed');
        });
        
        element.addEventListener('mouseleave', function() {
            this.classList.remove('pressed');
        });
        
        // Touch events for mobile
        element.addEventListener('touchstart', function() {
            this.classList.add('pressed');
        });
        
        element.addEventListener('touchend', function() {
            this.classList.remove('pressed');
        });
    });
    
    // Simple hover effects for product cards
    const productCards = document.querySelectorAll('.product-card-ultra');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.boxShadow = 'none';
        });
    });
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Form validation for quick contact form
    const quickForm = document.getElementById('quickMessageForm');
    if (quickForm) {
        quickForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = this.querySelector('input[type="text"]').value.trim();
            const email = this.querySelector('input[type="email"]').value.trim();
            const message = this.querySelector('textarea').value.trim();
            
            if (!name || !email || !message) {
                alert('يرجى ملء جميع الحقول');
                return;
            }
            
            if (!validateEmail(email)) {
                alert('يرجى إدخال بريد إلكتروني صحيح');
                return;
            }
            
            // Here you would normally send the data to your server
            // For now, we'll just show a success message
            alert('شكراً لك! تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');
            this.reset();
        });
    }
    
    // Email validation function
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Form validation for review form
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        if (form.id !== 'quickMessageForm') {
            form.addEventListener('submit', function(e) {
                const textarea = this.querySelector('textarea[name="content"]');
                if (textarea && !textarea.value.trim()) {
                    e.preventDefault();
                    alert('يرجى كتابة التقييم');
                    textarea.focus();
                }
            });
        }
    });
    
    // Add click sound effect (optional)
    function playClickSound() {
        // You can add a click sound here if you want
        // const clickSound = new Audio('click.mp3');
        // clickSound.volume = 0.3;
        // clickSound.play();
    }
    
    // Add click sound to all interactive elements
    const interactiveElements = document.querySelectorAll('button, .contact-link-ultra, .btn-ultra');
    interactiveElements.forEach(element => {
        element.addEventListener('click', playClickSound);
    });
});
</script>

<?php include 'includes/footer.php'; ?>