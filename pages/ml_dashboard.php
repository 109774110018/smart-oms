<?php
/**
 * ml_dashboard.php
 * ML Dashboard - Intelligent Insights powered by MLModel.php
 * ITEL 203 - Smart Order Management System | PT #3
 */

require_once '../classes/Auth.php';
require_once '../classes/MLModel.php';

$auth        = new Auth();
$auth->requireLogin();
$currentPage = 'ml_dashboard';

// ── Run ML ─────────────────────────────────────────────────
$ml = new MLModel();
$ml->preprocessData();

$classified   = $ml->classifyCustomers();
$predictions  = $ml->predict();
$products     = $ml->recommendProducts();
$staff        = $ml->staffPerformance();
$clusters     = $ml->clusterCustomers();
$stats        = $ml->getSummaryStats();
$sentiment    = $ml->analyzeOrderSentiment();
?>
<?php require_once '_navbar.php'; ?>

<div class="main-content">

    <!-- Page Header -->
    <div class="page-header mb-4">
        <h1><i class="bi bi-cpu me-2"></i>ML Dashboard</h1>
        <p class="text-muted mb-0">Intelligent insights generated from your order and customer data.</p>
    </div>

    <!-- ── SUMMARY CARDS ──────────────────────────────────── -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card text-center p-3 h-100">
                <div class="fs-2 fw-bold" style="color:var(--primary);"><?= $stats['total_customers'] ?></div>
                <div class="text-muted small">Total Customers Analyzed</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center p-3 h-100">
                <div class="fs-2 fw-bold text-success"><?= $stats['frequent'] ?></div>
                <div class="text-muted small">Frequent Buyers</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center p-3 h-100">
                <div class="fs-2 fw-bold text-warning"><?= $stats['occasional'] ?></div>
                <div class="text-muted small">Occasional Buyers</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center p-3 h-100">
                <div class="fs-2 fw-bold" style="color:var(--accent);"><?= $stats['top_product'] ?></div>
                <div class="text-muted small">Top Recommended Product</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- ── 1. CUSTOMER CLASSIFICATION ───────────────────── -->
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="font-family:Syne,sans-serif;">
                        <i class="bi bi-diagram-3 me-2" style="color:var(--primary);"></i>Customer Classification
                    </h5>
                    <p class="text-muted small mb-3">Classifies customers as Frequent, Occasional, or New based on order count.</p>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Orders</th>
                                    <th>Total Spent</th>
                                    <th>ML Label</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($classified as $i => $c): ?>
                                <tr>
                                    <td><strong>#<?= $i + 1 ?></strong></td>
                                    <td><?= htmlspecialchars($c['full_name']) ?></td>
                                    <td><?= $c['total_orders'] ?></td>
                                    <td>₱<?= number_format($c['total_spent'], 2) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $c['badge'] ?>">
                                            <i class="bi <?= $c['icon'] ?> me-1"></i><?= $c['label'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2 p-2 rounded" style="background:#f8f9fa;font-size:0.78rem;color:#666;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Algorithm:</strong> Rule-based threshold classification —
                        ≥3 orders = Frequent, 1–2 = Occasional, 0 = New Customer.
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 2. ORDER PREDICTION ───────────────────────────── -->
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="font-family:Syne,sans-serif;">
                        <i class="bi bi-graph-up-arrow me-2" style="color:var(--accent);"></i>Order Prediction
                    </h5>
                    <p class="text-muted small mb-3">Predicts the likelihood of each customer ordering again.</p>
                    <?php foreach ($predictions as $p): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small"><?= htmlspecialchars($p['full_name']) ?></span>
                            <span class="badge" style="background:<?= $p['color'] ?>;font-size:0.7rem;"><?= $p['prediction'] ?></span>
                        </div>
                        <div class="progress" style="height:8px;border-radius:4px;">
                            <div class="progress-bar bg-<?= $p['bar'] ?>"
                                 style="width:<?= $p['score'] ?>%;" role="progressbar"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span class="text-muted" style="font-size:0.72rem;"><?= $p['orders'] ?> order(s) · ₱<?= number_format($p['total_spent'],2) ?> spent</span>
                            <span class="text-muted" style="font-size:0.72rem;">Score: <?= $p['score'] ?>%</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div class="mt-2 p-2 rounded" style="background:#f8f9fa;font-size:0.78rem;color:#666;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Algorithm:</strong> Scoring model — each order adds 25 pts, high spend adds bonus pts. ≥60 = Will Order Again.
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 3. PRODUCT RECOMMENDATION ────────────────────── -->
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="font-family:Syne,sans-serif;">
                        <i class="bi bi-box-seam me-2 text-success"></i>Product Recommendation
                    </h5>
                    <p class="text-muted small mb-3">Top products recommended based on order frequency.</p>
                    <?php if (empty($products)): ?>
                        <p class="text-muted">No order data available yet.</p>
                    <?php else: ?>
                        <?php $maxCount = max(array_column($products, 'count')); ?>
                        <?php foreach ($products as $i => $prod): ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="fw-bold text-center rounded" style="width:32px;height:32px;line-height:32px;background:var(--primary);color:#fff;font-size:0.8rem;flex-shrink:0;">
                                #<?= $i + 1 ?>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-semibold"><?= htmlspecialchars($prod['name']) ?></span>
                                    <span class="text-muted small"><?= $prod['count'] ?>x ordered</span>
                                </div>
                                <div class="progress mt-1" style="height:6px;">
                                    <div class="progress-bar" style="width:<?= round(($prod['count']/$maxCount)*100) ?>%;background:var(--primary);"></div>
                                </div>
                                <div class="text-muted" style="font-size:0.72rem;">Revenue: ₱<?= number_format($prod['revenue'], 2) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="mt-2 p-2 rounded" style="background:#f8f9fa;font-size:0.78rem;color:#666;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Algorithm:</strong> Frequency-based recommendation — products sorted by total order count.
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 4. STAFF PERFORMANCE ──────────────────────────── -->
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="font-family:Syne,sans-serif;">
                        <i class="bi bi-person-check me-2" style="color:var(--accent);"></i>Staff Performance Insight
                    </h5>
                    <p class="text-muted small mb-3">Identifies most active staff members based on orders handled.</p>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Staff</th>
                                    <th>Role</th>
                                    <th>Orders</th>
                                    <th>Activity</th>
                                    <th>Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($staff as $s): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($s['full_name']) ?></td>
                                    <td><span class="badge" style="background:<?= $s['role']==='admin'?'#5B8DB8':'#888' ?>;"><?= ucfirst($s['role']) ?></span></td>
                                    <td><?= $s['orders_handled'] ?></td>
                                    <td style="min-width:80px;">
                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar" style="width:<?= $s['performance_pct'] ?>%;background:var(--primary);"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($s['level'] === 'Top Performer'): ?>
                                            <span class="badge bg-success">⭐ Top</span>
                                        <?php elseif ($s['level'] === 'Active'): ?>
                                            <span class="badge bg-warning text-dark">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2 p-2 rounded" style="background:#f8f9fa;font-size:0.78rem;color:#666;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Algorithm:</strong> Activity scoring based on total orders handled per staff member.
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 5. CUSTOMER CLUSTERING ────────────────────────── -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="font-family:Syne,sans-serif;">
                        <i class="bi bi-bezier2 me-2 text-success"></i>Customer Clustering
                    </h5>
                    <p class="text-muted small mb-3">Groups customers into High / Medium / Low buyer segments based on total spending.</p>
                    <div class="row g-3">
                        <?php
                        $clusterConfig = [
                            'High'   => ['color' => '#3D7A5A', 'bg' => '#e8f5e9', 'icon' => 'bi-arrow-up-circle-fill', 'desc' => 'Spent ≥ ₱5,000'],
                            'Medium' => ['color' => '#C4874A', 'bg' => '#fff3e0', 'icon' => 'bi-dash-circle-fill',     'desc' => 'Spent ₱500 – ₱4,999'],
                            'Low'    => ['color' => '#888',    'bg' => '#f5f5f5', 'icon' => 'bi-arrow-down-circle-fill','desc' => 'Spent < ₱500'],
                        ];
                        foreach ($clusters as $level => $names):
                            $cfg = $clusterConfig[$level];
                        ?>
                        <div class="col-12 col-md-4">
                            <div class="rounded p-3 h-100" style="background:<?= $cfg['bg'] ?>;border-left:4px solid <?= $cfg['color'] ?>;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi <?= $cfg['icon'] ?>" style="color:<?= $cfg['color'] ?>;font-size:1.2rem;"></i>
                                    <strong style="color:<?= $cfg['color'] ?>;"><?= $level ?> Buyers</strong>
                                    <span class="badge ms-auto" style="background:<?= $cfg['color'] ?>;"><?= count($names) ?></span>
                                </div>
                                <div class="text-muted small mb-2"><?= $cfg['desc'] ?></div>
                                <?php if (empty($names)): ?>
                                    <span class="text-muted small">No customers in this group.</span>
                                <?php else: ?>
                                    <?php foreach ($names as $name): ?>
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <i class="bi bi-person-fill small" style="color:<?= $cfg['color'] ?>;"></i>
                                            <span class="small"><?= htmlspecialchars($name) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-3 p-2 rounded" style="background:#f8f9fa;font-size:0.78rem;color:#666;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Algorithm:</strong> K-means inspired threshold clustering — customers grouped by total spend into 3 segments.
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 6. SENTIMENT ANALYSIS ──────────────────────────── -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-1" style="font-family:Syne,sans-serif;">
                        <i class="bi bi-chat-quote me-2" style="color:var(--primary);"></i>Order Sentiment Analysis
                        <span class="badge ms-2" style="background:var(--accent);font-size:0.7rem;">Packagist: davmixcool/php-sentiment-analyzer</span>
                    </h5>
                    <p class="text-muted small mb-3">Analyzes product names and order notes using VADER (Valence Aware Dictionary and Sentiment Reasoner) to detect positive, neutral, or negative product trends.</p>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Positive</th>
                                    <th>Neutral</th>
                                    <th>Negative</th>
                                    <th>Compound</th>
                                    <th>Sentiment</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sentiment as $s): ?>
                                <tr>
                                    <td><?= htmlspecialchars($s['customer']) ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($s['product']) ?></td>
                                    <td><span class="text-success"><?= $s['pos'] ?></span></td>
                                    <td><span class="text-muted"><?= $s['neu'] ?></span></td>
                                    <td><span class="text-danger"><?= $s['neg'] ?></span></td>
                                    <td><strong><?= $s['compound'] ?></strong></td>
                                    <td><span class="badge bg-<?= $s['badge'] ?>"><?= $s['label'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2 p-2 rounded" style="background:#f8f9fa;font-size:0.78rem;color:#666;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Package:</strong> <code>davmixcool/php-sentiment-analyzer</code> via Composer &mdash;
                        VADER lexicon-based analysis. Compound score: ≥0.05 Positive, ≤-0.05 Negative, else Neutral.
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /row -->
</div><!-- /main-content -->

<?php require_once '_footer.php'; ?>
