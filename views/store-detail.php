<?php ob_start(); ?>

<section class="store-detail py-5">
    <div class="container">
        <!-- Store Header -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <?php if ($store['logo']): ?>
                            <img src="/public/uploads/stores/<?php echo $store['logo']; ?>" 
                                 alt="<?php echo htmlspecialchars($store['name']); ?>"
                                 class="img-fluid" style="max-height: 100px;">
                        <?php else: ?>
                            <h3 class="mb-0"><?php echo htmlspecialchars($store['name']); ?></h3>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-7">
                        <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($store['name']); ?></h2>
                        <?php if ($store['description']): ?>
                        <p class="text-muted mb-3"><?php echo htmlspecialchars($store['description']); ?></p>
                        <?php endif; ?>
                        
                        <div class="d-flex gap-2 flex-wrap">
                            <?php if ($store['sale_label']): ?>
                            <span class="badge bg-danger"><?php echo htmlspecialchars($store['sale_label']); ?></span>
                            <?php endif; ?>
                            <span class="badge bg-primary"><?php echo htmlspecialchars($store['cashback_text']); ?></span>
                            <?php if ($store['is_featured']): ?>
                            <span class="badge bg-warning text-dark">Featured Store</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-3 text-center">
                        <a href="/redirect?type=store&id=<?php echo $store['id']; ?>" class="btn btn-primary btn-lg w-100 mb-2">
                            <i class="fas fa-shopping-cart"></i> Shop Now
                        </a>
                        <small class="text-muted">Get up to <?php echo $store['cashback_percentage']; ?>% Cashback</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-md-8">
                <!-- Active Offers -->
                <?php if (!empty($offers)): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h4 class="fw-bold mb-0">
                            <i class="fas fa-tags text-primary"></i> Active Offers (<?php echo count($offers); ?>)
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php foreach ($offers as $offer): ?>
                        <div class="offer-item border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-2"><?php echo htmlspecialchars($offer['title']); ?></h6>
                                    
                                    <?php if ($offer['description']): ?>
                                    <p class="text-muted small mb-2"><?php echo htmlspecialchars($offer['description']); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if ($offer['discount_text']): ?>
                                    <p class="text-success mb-2">
                                        <i class="fas fa-gift"></i> <strong><?php echo htmlspecialchars($offer['discount_text']); ?></strong>
                                    </p>
                                    <?php endif; ?>
                                    
                                    <?php if ($offer['coupon_code']): ?>
                                    <div class="coupon-code-section mb-2">
                                        <div class="input-group" style="max-width: 300px;">
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($offer['coupon_code']); ?>" readonly>
                                            <button class="btn btn-outline-primary" type="button" onclick="copyCoupon(this, '<?php echo htmlspecialchars($offer['coupon_code']); ?>')">
                                                <i class="fas fa-copy"></i> Copy
                                            </button>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($offer['terms_conditions']): ?>
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($offer['terms_conditions']); ?>
                                    </small>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="ms-3">
                                    <a href="/redirect?type=offer&id=<?php echo $offer['id']; ?>" class="btn btn-primary">
                                        Get Offer
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Coupon Codes -->
                <?php if (!empty($coupons)): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h4 class="fw-bold mb-0">
                            <i class="fas fa-ticket-alt text-warning"></i> Coupon Codes (<?php echo count($coupons); ?>)
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php foreach ($coupons as $coupon): ?>
                            <div class="col-md-6">
                                <div class="coupon-card border rounded p-3">
                                    <h6 class="fw-bold mb-2"><?php echo htmlspecialchars($coupon['title']); ?></h6>
                                    
                                    <?php if ($coupon['coupon_code']): ?>
                                    <div class="coupon-code bg-light p-2 rounded mb-2 text-center">
                                        <code class="fw-bold text-primary fs-5"><?php echo htmlspecialchars($coupon['coupon_code']); ?></code>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="d-grid">
                                        <button class="btn btn-sm btn-outline-primary" onclick="copyCoupon(this, '<?php echo htmlspecialchars($coupon['coupon_code']); ?>')">
                                            <i class="fas fa-copy"></i> Copy Code
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- How to Get Cashback -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-question-circle text-info"></i> How to Get Cashback from <?php echo htmlspecialchars($store['name']); ?>?
                        </h5>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0">
                            <li class="mb-2">Click on "Shop Now" button above to visit <?php echo htmlspecialchars($store['name']); ?></li>
                            <li class="mb-2">Shop normally on their website and complete your purchase</li>
                            <li class="mb-2">Your cashback will be tracked automatically</li>
                            <li class="mb-2">Cashback gets confirmed in 45-90 days</li>
                            <li class="mb-0">Withdraw your earnings to bank account anytime</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Quick Stats -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Quick Info</h6>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Cashback Rate:</span>
                            <span class="fw-bold text-primary"><?php echo $store['cashback_percentage']; ?>%</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Active Offers:</span>
                            <span class="fw-bold"><?php echo count($offers); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status:</span>
                            <span class="badge bg-success"><?php echo ucfirst($store['status']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="card border-0 shadow-sm mb-4 border-start border-warning border-5">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-exclamation-triangle text-warning"></i> Important Note
                        </h6>
                        <ul class="small mb-0">
                            <li class="mb-2">Use ad blockers? Disable them to track cashback</li>
                            <li class="mb-2">Complete purchase in same session</li>
                            <li class="mb-2">Don't use external coupon codes</li>
                            <li class="mb-0">Cashback confirmation: 45-90 days</li>
                        </ul>
                    </div>
                </div>

                <!-- Related Stores -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="fw-bold mb-0">Similar Stores</h6>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <span>Amazon</span>
                                    <span class="badge bg-primary">2.5%</span>
                                </div>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <span>Flipkart</span>
                                    <span class="badge bg-primary">7%</span>
                                </div>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <span>Myntra</span>
                                    <span class="badge bg-primary">3%</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function copyCoupon(button, code) {
    navigator.clipboard.writeText(code);
    const originalHTML = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i> Copied!';
    button.classList.remove('btn-outline-primary');
    button.classList.add('btn-success');
    
    setTimeout(() => {
        button.innerHTML = originalHTML;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-primary');
    }, 2000);
}
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/layouts/app.php';
?>