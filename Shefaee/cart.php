<?php
include 'includes/header.php';

// Handle Cart Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $product_id = intval($_POST['product_id']);
            $quantity = intval($_POST['quantity']);
            $size = $_POST['size'];
            addToCart($product_id, $quantity, $size);
            echo "<script>alert('تمت إضافة المنتج للسلة بنجاح'); window.location.href='cart.php';</script>";
        } elseif ($_POST['action'] === 'update') {
            foreach ($_POST['qty'] as $key => $qty) {
                updateCartQty($key, $qty);
            }
        } elseif ($_POST['action'] === 'remove') {
            removeFromCart($_POST['key']);
        }
    }
}

$cart = getCart();
$total = getCartTotal();

// Prepare WhatsApp Message
$whatsappMessage = "مرحباً، أرغب في تأكيد طلبي من متجرالنصر ستور:%0a";
foreach ($cart as $item) {
    $whatsappMessage .= "- " . $item['name'] . " (مقاس " . $item['size'] . ") x " . $item['qty'] . " = " . ($item['price'] * $item['qty']) . "$%0a";
}
$whatsappMessage .= "%0aالإجمالي: " . $total . "$";
if (isLoggedIn()) {
    $whatsappMessage .= "%0a%0aبيانات العميل:%0aالاسم: " . $_SESSION['user']['username'];
}
?>

<main class="cart-page">
    <div class="container">
        <h1>سلة المشتريات</h1>
        
        <?php if (empty($cart)): ?>
            <div class="empty-cart">
                <p>سلتك فارغة حالياً.</p>
                <a href="index.php#products" class="btn btn-primary">تسوق الآن</a>
            </div>
        <?php else: ?>
            <form action="cart.php" method="POST">
                <input type="hidden" name="action" value="update">
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>المنتج</th>
                                <th>المقاس</th>
                                <th>السعر</th>
                                <th>الكمية</th>
                                <th>المجموع</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $key => $item): ?>
                            <tr>
                                <td>
                                    <div class="cart-item-info">
                                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" width="50">
                                        <span><?php echo $item['name']; ?></span>
                                    </div>
                                </td>
                                <td><?php echo $item['size']; ?></td>
                                <td><?php echo $item['price']; ?>$</td>
                                <td>
                                    <input type="number" name="qty[<?php echo $key; ?>]" value="<?php echo $item['qty']; ?>" min="1" class="qty-input">
                                </td>
                                <td><?php echo $item['price'] * $item['qty']; ?>$</td>
                                <td>
                                    <button type="submit" form="remove-form-<?php echo $key; ?>" class="btn-remove">❌</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="cart-actions">
                    <button type="submit" class="btn btn-secondary">تحديث السلة</button>
                    <div class="cart-total">
                        <span>الإجمالي:</span>
                        <span class="total-price"><?php echo $total; ?>$</span>
                    </div>
                </div>
            </form>

            <?php foreach ($cart as $key => $item): ?>
                <form id="remove-form-<?php echo $key; ?>" action="cart.php" method="POST" style="display:none;">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="key" value="<?php echo $key; ?>">
                </form>
            <?php endforeach; ?>

            <div class="checkout-section">
                <a href="https://wa.me/784046146?text=<?php echo $whatsappMessage; ?>" target="_blank" class="btn btn-primary btn-checkout">
                    إتمام الطلب عبر واتساب 📱
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
.cart-page { padding: 50px 0; min-height: 60vh; }
.empty-cart { text-align: center; padding: 50px; background: #f9fafb; border-radius: 12px; }
.cart-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: var(--shadow-sm); }
.cart-table th { background: var(--medical-green); color: white; padding: 15px; text-align: right; }
.cart-table td { padding: 15px; border-bottom: 1px solid #eee; }
.cart-item-info { display: flex; align-items: center; gap: 10px; }
.qty-input { width: 60px; padding: 5px; border-radius: 5px; border: 1px solid #ddd; }
.btn-remove { background: none; border: none; cursor: pointer; color: red; }
.cart-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; }
.total-price { font-size: 1.5rem; font-weight: bold; color: var(--medical-green); }
.checkout-section { text-align: center; margin-top: 40px; }
.btn-checkout { padding: 15px 40px; font-size: 1.2rem; }
@media(max-width: 768px) {
    .cart-table, .cart-table tbody, .cart-table tr, .cart-table td, .cart-table th { display: block; }
    .cart-table tr { margin-bottom: 15px; border: 1px solid #ddd; }
    .cart-table td { text-align: right; padding-left: 50%; position: relative; }
    .cart-table td::before { content: attr(data-label); position: absolute; left: 0; width: 50%; padding-left: 15px; font-weight: bold; text-align: left; }
}
</style>

<?php include 'includes/footer.php'; ?>
