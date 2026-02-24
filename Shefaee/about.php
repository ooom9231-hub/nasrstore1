<?php
include 'includes/header.php';
?>

<main class="about-page">
    <section class="about-hero">
        <div class="container">
            <h1>من نحن</h1>
            <p class="subtitle">تعرف على نصر ستور</p>
        </div>
    </section>

    <section class="about-content">
        <div class="container">
            <div class="about-grid">
                <div class="about-card">
                    <h2>رؤيتنا</h2>
                    <p>الوصول إلى كل عميل بتجربة تسوق استثنائية تجمع بين الجودة والسعر المناسب.</p>
                </div>
                
                <div class="about-card">
                    <h2>قيمنا</h2>
                    <ul>
                        <li>جودة مضمونة</li>
                        <li>أسعار تنافسية</li>
                        <li>توصيل سريع</li>
                        <li>دعم متواصل</li>
                    </ul>
                </div>
            </div>

            <div class="contact-section">
                <h2>تواصل معنا</h2>
                <div class="contact-items">
                    <!-- رابط الهاتف -->
                    <a href="tel:+967784046146" class="contact-link">
                        <div class="contact-item">
                            <span>📞</span>
                            <p>784046146</p>
                        </div>
                    </a>
                    
                    <!-- رابط الواتساب -->
                    <a href="https://wa.me/967784046146" target="_blank" class="contact-link">
                        <div class="contact-item whatsapp">
                            <span>📱</span>
                            <p>راسلنا على واتساب</p>
                        </div>
                    </a>
                    
                    <!-- رابط البريد الإلكتروني -->
                    <a href="mailto:nasrstoreye@gmail.com" class="contact-link">
                        <div class="contact-item email">
                            <span>✉️</span>
                            <p>nasrstoreye@gmail.com</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.about-page {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 70vh;
}

.about-hero {
    text-align: center;
    margin-bottom: 50px;
}

.about-hero h1 {
    font-size: 2.5rem;
    color: #0d9488;
    margin-bottom: 10px;
    font-weight: 700;
}

.subtitle {
    color: #6c757d;
    font-size: 1.1rem;
}

.about-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
}

.about-card {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.about-card:hover {
    transform: translateY(-5px);
}

.about-card h2 {
    color: #2d3748;
    margin-bottom: 20px;
    font-size: 1.5rem;
    border-right: 4px solid #0d9488;
    padding-right: 15px;
}

.about-card p {
    color: #4a5568;
    line-height: 1.6;
    font-size: 1.05rem;
}

.about-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.about-card li {
    padding: 8px 0;
    color: #4a5568;
    position: relative;
    padding-right: 25px;
}

.about-card li:before {
    content: "✓";
    color: #0d9488;
    position: absolute;
    right: 0;
    font-weight: bold;
}

.contact-section {
    text-align: center;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    max-width: 600px;
    margin: 0 auto;
}

.contact-section h2 {
    color: #2d3748;
    margin-bottom: 30px;
    font-size: 1.8rem;
}

.contact-items {
    display: flex;
    flex-direction: column;
    gap: 15px;
    align-items: center;
}

.contact-link {
    text-decoration: none;
    color: inherit;
    width: 100%;
    max-width: 400px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 18px 30px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    cursor: pointer;
}

.contact-item:hover {
    background: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.contact-item:active {
    transform: scale(0.98);
}

.contact-item.whatsapp:hover {
    border-color: #25D366;
    background: rgba(37, 211, 102, 0.05);
}

.contact-item.email:hover {
    border-color: #EA4335;
    background: rgba(234, 67, 53, 0.05);
}

.contact-item span {
    font-size: 1.8rem;
}

.contact-item p {
    margin: 0;
    color: #2d3748;
    font-size: 1.1rem;
    font-weight: 500;
}

/* تأثير الضغط */
.contact-link:active .contact-item {
    transform: scale(0.95);
    transition: transform 0.1s;
}

@media (max-width: 768px) {
    .about-hero h1 {
        font-size: 2rem;
    }
    
    .about-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .about-card {
        padding: 25px;
    }
    
    .contact-section {
        padding: 30px 20px;
    }
    
    .contact-item {
        padding: 15px 20px;
        min-width: auto;
        width: 100%;
    }
    
    .contact-item span {
        font-size: 1.5rem;
    }
    
    .contact-item p {
        font-size: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // إضافة تأثير الضغط على جميع عناصر الاتصال
    const contactItems = document.querySelectorAll('.contact-item');
    
    contactItems.forEach(item => {
        item.addEventListener('mousedown', function() {
            this.style.transform = 'scale(0.95)';
        });
        
        item.addEventListener('mouseup', function() {
            this.style.transform = '';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
        
        // للموبايل (التاتش)
        item.addEventListener('touchstart', function() {
            this.style.transform = 'scale(0.95)';
        });
        
        item.addEventListener('touchend', function() {
            this.style.transform = '';
        });
    });
    
    // إضافة رسالة تأكيد عند النقر
    const contactLinks = document.querySelectorAll('.contact-link');
    
    contactLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const type = this.querySelector('p').textContent;
            
            if (type.includes('واتساب')) {
                // يمكنك إضافة أي إجراء إضافي هنا
                console.log('فتح الواتساب...');
            } else if (type.includes('@')) {
                // يمكنك إضافة أي إجراء إضافي هنا
                console.log('فتح البريد الإلكتروني...');
            } else {
                // يمكنك إضافة أي إجراء إضافي هنا
                console.log('فتح تطبيق الهاتف...');
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>