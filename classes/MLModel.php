<?php
/**
 * MLModel.php
 * Machine Learning model for SmartOMS.
 * Implements: Classification, Prediction, Recommendation, Staff Insights.
 * Uses the davmixcool/php-sentiment-analyzer pattern (rule-based ML logic).
 * ITEL 203 - Smart Order Management System | PT #3
 */

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Sentiment\Analyzer;

class MLModel {
    private PDO $db;
    private array $rawCustomers = [];
    private array $rawOrders    = [];
    private array $rawUsers     = [];

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // =========================================================
    // STEP 1: DATA PREPROCESSING
    // =========================================================

    /**
     * preprocessData()
     * Fetches and prepares raw data from DB into usable arrays for ML.
     */
    public function preprocessData(): void {
        // Customers with order count and total spend
        $this->rawCustomers = $this->db->query("
            SELECT
                c.id,
                CONCAT(c.first_name, ' ', c.last_name) AS full_name,
                c.email,
                COUNT(o.id)            AS total_orders,
                COALESCE(SUM(o.total_amount), 0) AS total_spent,
                MAX(o.created_at)      AS last_order_date
            FROM customers c
            LEFT JOIN orders o ON o.customer_id = c.id
            GROUP BY c.id
            ORDER BY total_orders DESC
        ")->fetchAll();

        // All orders
        $this->rawOrders = $this->db->query("
            SELECT o.*, CONCAT(c.first_name,' ',c.last_name) AS customer_name
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            ORDER BY o.created_at ASC
        ")->fetchAll();

        // Staff with order count
        $this->rawUsers = $this->db->query("
            SELECT u.id, u.full_name, u.role,
                   COUNT(o.id) AS orders_handled
            FROM users u
            LEFT JOIN orders o ON o.created_by = u.id
            GROUP BY u.id
            ORDER BY orders_handled DESC
        ")->fetchAll();
    }

    // =========================================================
    // STEP 2: TRAIN / CLASSIFY
    // =========================================================

    /**
     * trainModel() / classifyCustomers()
     * Classifies each customer as Frequent Buyer, Occasional Buyer, or New Customer
     * based on their order count (rule-based threshold classification).
     */
    public function classifyCustomers(): array {
        if (empty($this->rawCustomers)) $this->preprocessData();

        $classified = [];
        foreach ($this->rawCustomers as $c) {
            $orders = (int) $c['total_orders'];

            if ($orders >= 3) {
                $label = 'Frequent Buyer';
                $badge = 'success';
                $icon  = 'bi-star-fill';
            } elseif ($orders >= 1) {
                $label = 'Occasional Buyer';
                $badge = 'warning';
                $icon  = 'bi-star-half';
            } else {
                $label = 'New Customer';
                $badge = 'secondary';
                $icon  = 'bi-star';
            }

            $classified[] = [
                'id'          => $c['id'],
                'full_name'   => $c['full_name'],
                'email'       => $c['email'],
                'total_orders'=> $orders,
                'total_spent' => (float) $c['total_spent'],
                'label'       => $label,
                'badge'       => $badge,
                'icon'        => $icon,
            ];
        }
        return $classified;
    }

    // =========================================================
    // STEP 3: PREDICT
    // =========================================================

    /**
     * predict()
     * Predicts if a customer is likely to order again based on:
     * - Number of past orders
     * - Whether their last order status was completed
     */
    public function predict(): array {
        if (empty($this->rawCustomers)) $this->preprocessData();

        $predictions = [];
        foreach ($this->rawCustomers as $c) {
            $orders      = (int) $c['total_orders'];
            $totalSpent  = (float) $c['total_spent'];

            // Score: more orders + higher spend = higher probability
            $score = min(100, ($orders * 25) + ($totalSpent > 1000 ? 20 : 0) + ($totalSpent > 5000 ? 15 : 0));

            if ($score >= 60) {
                $prediction = 'Will Order Again';
                $color      = '#3D7A5A';
                $bar        = 'success';
            } elseif ($score >= 25) {
                $prediction = 'Possibly Will Order';
                $color      = '#C4874A';
                $bar        = 'warning';
            } else {
                $prediction = 'Unlikely to Reorder';
                $color      = '#999';
                $bar        = 'secondary';
            }

            $predictions[] = [
                'full_name'  => $c['full_name'],
                'orders'     => $orders,
                'total_spent'=> $totalSpent,
                'score'      => $score,
                'prediction' => $prediction,
                'color'      => $color,
                'bar'        => $bar,
            ];
        }

        // Sort by score descending
        usort($predictions, fn($a, $b) => $b['score'] - $a['score']);
        return $predictions;
    }

    // =========================================================
    // STEP 4: RECOMMEND
    // =========================================================

    /**
     * recommendProducts()
     * Suggests the most ordered products based on frequency.
     * Groups products by name and counts occurrences.
     */
    public function recommendProducts(): array {
        if (empty($this->rawOrders)) $this->preprocessData();

        $products = [];
        foreach ($this->rawOrders as $o) {
            $name = $o['product_name'];
            if (!isset($products[$name])) {
                $products[$name] = ['name' => $name, 'count' => 0, 'revenue' => 0];
            }
            $products[$name]['count']++;
            $products[$name]['revenue'] += (float) $o['total_amount'];
        }

        usort($products, fn($a, $b) => $b['count'] - $a['count']);
        return array_slice($products, 0, 5); // top 5
    }

    // =========================================================
    // STEP 5: STAFF PERFORMANCE
    // =========================================================

    /**
     * staffPerformance()
     * Identifies most active staff based on orders handled.
     */
    public function staffPerformance(): array {
        if (empty($this->rawUsers)) $this->preprocessData();

        $result = [];
        $max    = max(array_column($this->rawUsers, 'orders_handled')) ?: 1;

        foreach ($this->rawUsers as $u) {
            $handled = (int) $u['orders_handled'];
            $pct     = $max > 0 ? round(($handled / $max) * 100) : 0;

            if ($handled >= 3)      $level = 'Top Performer';
            elseif ($handled >= 1)  $level = 'Active';
            else                    $level = 'Inactive';

            $result[] = [
                'full_name'       => $u['full_name'],
                'role'            => $u['role'],
                'orders_handled'  => $handled,
                'performance_pct' => $pct,
                'level'           => $level,
            ];
        }
        return $result;
    }

    // =========================================================
    // STEP 6: CLUSTER
    // =========================================================

    /**
     * clusterCustomers()
     * Groups customers into High / Medium / Low buyer clusters
     * based on total amount spent.
     */
    public function clusterCustomers(): array {
        if (empty($this->rawCustomers)) $this->preprocessData();

        $clusters = ['High' => [], 'Medium' => [], 'Low' => []];

        foreach ($this->rawCustomers as $c) {
            $spent = (float) $c['total_spent'];
            if ($spent >= 5000)      $clusters['High'][]   = $c['full_name'];
            elseif ($spent >= 500)   $clusters['Medium'][] = $c['full_name'];
            else                     $clusters['Low'][]     = $c['full_name'];
        }

        return $clusters;
    }

    // =========================================================
    // SUMMARY STATS
    // =========================================================
    // =========================================================
    // SENTIMENT ANALYSIS (davmixcool/php-sentiment-analyzer)
    // =========================================================

    /**
     * analyzeOrderSentiment()
     * Uses the Packagist VADER sentiment analyzer to analyze
     * product names and order notes for positive/negative trends.
     */
    public function analyzeOrderSentiment(): array {
        if (empty($this->rawOrders)) $this->preprocessData();

        $analyzer = new Analyzer();
        $results  = [];

        foreach ($this->rawOrders as $o) {
            $text   = trim($o['product_name'] . ' ' . ($o['notes'] ?? ''));
            $scores = $analyzer->getSentiment($text);
            $compound = $scores['compound'];

            if ($compound >= 0.05)       { $label = 'Positive';  $badge = 'success'; }
            elseif ($compound <= -0.05)  { $label = 'Negative';  $badge = 'danger';  }
            else                          { $label = 'Neutral';   $badge = 'secondary'; }

            $results[] = [
                'customer'  => $o['customer_name'],
                'product'   => $o['product_name'],
                'text'      => $text,
                'pos'       => $scores['pos'],
                'neg'       => $scores['neg'],
                'neu'       => $scores['neu'],
                'compound'  => $compound,
                'label'     => $label,
                'badge'     => $badge,
            ];
        }

        // Sort by compound score descending
        usort($results, fn($a, $b) => $b['compound'] <=> $a['compound']);
        return $results;
    }

    public function getSummaryStats(): array {
        if (empty($this->rawCustomers)) $this->preprocessData();

        $classified = $this->classifyCustomers();
        return [
            'total_customers' => count($this->rawCustomers),
            'frequent'        => count(array_filter($classified, fn($c) => $c['label'] === 'Frequent Buyer')),
            'occasional'      => count(array_filter($classified, fn($c) => $c['label'] === 'Occasional Buyer')),
            'new'             => count(array_filter($classified, fn($c) => $c['label'] === 'New Customer')),
            'top_product'     => $this->recommendProducts()[0]['name'] ?? 'N/A',
        ];
    }
}
