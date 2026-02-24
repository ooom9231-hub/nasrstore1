<?php
include 'includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = getProductById($id);

if (!$product) {
    echo '<div class="container" style="padding: 150px 0; text-align: center;">';
    echo '<h2>المنتج غير موجود</h2>';
    echo '<p>عذراً، المنتج الذي تبحث عنه غير متوفر حالياً.</p>';
    echo '<a href="index.php" class="btn btn-primary" style="margin-top: 20px;">العودة للرئيسية</a>';
    echo '</div>';
    include 'includes/footer.php';
    exit;
}

$categories = [
    'electronics' => 'إلكترونيات',
    'fashion' => 'أزياء',
    'home' => 'أدوات منزلية',
    'sports' => 'رياضة',
    'beauty' => 'مستحضرات تجميل'
];
$categoryName = isset($categories[$product['category']]) ? $categories[$product['category']] : $product['category'];
?>

<main class="product-detail-section">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Product Image -->
            <div class="product-detail-img">
                <?php if (!empty($product['image']) && file_exists($product['image'])): ?>
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                    <div class="card-placeholder <?php echo $product['color']; ?>" style="height: 400px; border-radius: 20px; font-size: 2rem;">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Product Details -->
            <div class="product-detail-info">
                <span class="product-category-tag"><?php echo htmlspecialchars($categoryName); ?></span>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="price-tag"><?php echo htmlspecialchars($product['price']); ?> ريال</div>
                
                <div class="product-description-full">
                    <?php 
                    echo !empty($product['description']) 
                        ? nl2br(htmlspecialchars($product['description'])) 
                        : 'هذا المنتج عالي الجودة من النصر ستور، مصمم بتقنيات حديثة ومواد متينة لضمان الجودة والكفاءة. نقدم ضمان الجودة والاستبدال في حال وجود أي عيوب.'; 
                    ?>
                </div>

                <!-- Features Section -->
                <div class="product-features" style="margin: 20px 0; padding: 15px; background: #f8fafc; border-radius: 12px;">
                    <h3>مميزات المنتج:</h3>
                    <ul style="margin-right: 20px; margin-top: 10px;">
                        <li>✅ جودة عالية وضمان من المصنع</li>
                        <li>✅ خدمة استبدال خلال 14 يوم</li>
                        <li>✅ شحن سريع لجميع أنحاء اليمن</li>
                        <li>✅ دعم فني متواصل</li>
                    </ul>
                </div>

                <div class="product-actions" style="margin-top: 20px;">
                    <form action="cart.php" method="POST" style="display: flex; gap: 10px; width: 100%; flex-wrap: wrap;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        
                        <div class="action-group" style="flex: 1; min-width: 150px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">الكمية:</label>
                            <input type="number" name="quantity" value="1" min="1" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                        </div>

                        <div class="action-group" style="flex: 1; min-width: 150px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">المقاس:</label>
                            <select name="size" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                                <?php foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size): ?>
                                    <option value="<?php echo $size; ?>"><?php echo $size; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="width: 100%; display: flex; gap: 10px; margin-top: 10px;">
                            <button type="submit" class="btn btn-primary" style="flex: 2;">إضافة للسلة 🛒</button>
                            <a href="index.php#products" class="btn btn-sm" style="flex: 1; text-align: center; border: 1px solid #ddd;">تكملة التسوق</a>
                        </div>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="contact-info-box" style="margin-top: 30px; padding: 20px; background: #f0f9ff; border-radius: 12px; border: 1px solid #bae6fd;">
                    <h3 style="color: var(--medical-green); margin-bottom: 10px;">📞 للاستفسار عن المنتج:</h3>
                    <p style="margin-bottom: 10px;">يمكنك التواصل معنا مباشرة:</p>
                    <div style="display: flex; gap: 20px; margin-top: 15px; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="background: var(--medical-green); color: white; padding: 5px 10px; border-radius: 6px; font-size: 0.9rem;">📱</span>
                            <div>
                                <div style="font-size: 0.9rem; color: #666;">الهاتف</div>
                                <div style="font-weight: bold;">784046146</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="background: var(--medical-green); color: white; padding: 5px 10px; border-radius: 6px; font-size: 0.9rem;">✉️</span>
                            <div>
                                <div style="font-size: 0.9rem; color: #666;">البريد الإلكتروني</div>
                                <div style="font-weight: bold;">nasrstoreye@gmail.com</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>