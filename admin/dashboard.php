<?php

use App\{Base, Products, Orders, User};

require_once("../vendor/autoload.php");


$user = new User(
    $_SESSION["id"],
    $_SESSION["name"],
    $_SESSION["email"],
    $_SESSION["admin"],
    $_SESSION["phone"],
    $_SESSION["address"]
);

$html = new Base(
    "Cera - Admin Dashboard",
    "../",
    "Cera store administration panel",
    "Cera Admin, Candle Shop Management"
);

$html->renderHtmlStart();

$products = new Products();
$orders = new Orders();

// Placeholder summary counts — replace with real database queries
$stats = [
    "collections" => $products->getCollections(),
    "candles"     => $products->getProducts(),
    "users"       => $user->getNumberOfUsers(),
    "orders"      => $orders->getOrders("pending")
];

// Placeholder orders data — replace with real rows from your orders table
$orders = [
    [
        "id"       => "CR-1048",
        "customer" => "Ana Petrović",
        "email"    => "ana@example.com",
        "products" => "Spiced Amber (8oz) ×2, Cedar Tin ×1",
        "total"    => "$62.00",
        "status"   => "Processing",
        "date"     => "2026-11-27",
    ],
    [
        "id"       => "CR-1047",
        "customer" => "Marko Jovanović",
        "email"    => "marko@example.com",
        "products" => "Winter Pine Soy Candle (8oz) ×1",
        "total"    => "$24.00",
        "status"   => "Shipped",
        "date"     => "2026-11-26",
    ],
    [
        "id"       => "CR-1046",
        "customer" => "Elena Kovač",
        "email"    => "elena@example.com",
        "products" => "Vanilla Bean Pillar ×3",
        "total"    => "$54.00",
        "status"   => "Pending",
        "date"     => "2026-11-25",
    ],
];

$html->renderMetas();
$html->renderLinks();
$html->renderHeader("Admin");
?>

<div class="admin-layout theme-bg">
    <!-- Collapsible Left Admin Menu -->
    <aside class="admin-sidebar theme-surface theme-border" id="adminSidebar" aria-label="Admin Navigation">
        <div class="sidebar-top theme-border">
            <span class="sidebar-brand theme-text">Cera Admin</span>
            <button
                type="button"
                class="sidebar-toggle-btn theme-bg theme-text theme-border"
                id="toggleSidebarBtn"
                aria-expanded="true"
                aria-controls="adminSidebar"
                title="Collapse or expand sidebar"
            >
                &#9776;
            </button>
        </div>

        <!-- Collections -->
        <div class="nav-group">
            <div class="nav-section-title theme-text-muted">Catalog</div>
            <button type="button" class="nav-group-btn theme-text" data-group-toggle="collectionsMenu" aria-expanded="true">
                <span class="nav-label">Collections</span>
                <span class="nav-caret">&#9662;</span>
            </button>
            <ul class="nav-sublist" id="collectionsMenu">
                <li><a class="theme-text-muted" href="collections.php">All Collections</a></li>
                <li><a class="theme-text-muted" href="collections.php?action=create">Create Collection</a></li>
                <li><a class="theme-text-muted" href="collections.php?action=assign">Assign Candles to Collection</a></li>
                <li><a class="theme-text-muted" href="collections.php?action=seasonal">Seasonal &amp; Featured</a></li>
            </ul>
        </div>

        <!-- Standalone Candles -->
        <div class="nav-group">
            <button type="button" class="nav-group-btn theme-text" data-group-toggle="candlesMenu" aria-expanded="true">
                <span class="nav-label">Standalone Candles</span>
                <span class="nav-caret">&#9662;</span>
            </button>
            <ul class="nav-sublist" id="candlesMenu">
                <li><a class="theme-text-muted" href="candles.php">All Candles</a></li>
                <li><a class="theme-text-muted" href="candles.php?action=create">Add New Candle</a></li>
                <li><a class="theme-text-muted" href="candles.php?action=scents">Scent Profiles &amp; Sizes</a></li>
                <li><a class="theme-text-muted" href="candles.php?action=stock">Stock &amp; Pricing</a></li>
            </ul>
        </div>

        <!-- User Manipulation -->
        <div class="nav-group">
            <div class="nav-section-title theme-text-muted">Accounts &amp; Sales</div>
            <button type="button" class="nav-group-btn theme-text" data-group-toggle="usersMenu" aria-expanded="true">
                <span class="nav-label">User Manipulation</span>
                <span class="nav-caret">&#9662;</span>
            </button>
            <ul class="nav-sublist" id="usersMenu">
                <li><a class="theme-text-muted" href="users.php">All Users</a></li>
                <li><a class="theme-text-muted" href="users.php?action=create">Create User</a></li>
                <li><a class="theme-text-muted" href="users.php?action=roles">Roles &amp; Permissions</a></li>
                <li><a class="theme-text-muted" href="users.php?status=inactive">Suspended / Unverified</a></li>
            </ul>
        </div>

        <!-- Orders -->
        <div class="nav-group">
            <button type="button" class="nav-group-btn theme-text" data-group-toggle="ordersMenu" aria-expanded="true">
                <span class="nav-label">Orders</span>
                <span class="nav-caret">&#9662;</span>
            </button>
            <ul class="nav-sublist" id="ordersMenu">
                <li><a href="#orders-section" class="is-active">Recent Orders</a></li>
                <li><a class="theme-text-muted" href="orders.php?status=pending">Pending Fulfillment</a></li>
                <li><a class="theme-text-muted" href="orders.php?status=shipped">Shipped Orders</a></li>
                <li><a class="theme-text-muted" href="orders.php?status=refunded">Refunds &amp; Cancellations</a></li>
            </ul>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="admin-main theme-text">
        <div class="admin-header-bar">
            <div>
                <h1 class="theme-text">Dashboard Overview</h1>
                <p class="theme-text-muted">Manage Cera candle collections, standalone products, customer accounts, and orders.</p>
            </div>
            <div class="header-actions">
                <a href="candles.php?action=create" class="btn-sm">+ New Candle</a>
                <a href="collections.php?action=create" class="btn-sm btn-outline">New Collection</a>
            </div>
        </div>

        <!-- Summary Metrics -->
        <section class="stats-grid" aria-label="Store Metrics">
            <div class="stat-card theme-surface theme-border">
                <div class="stat-label theme-text-muted">Collections</div>
                <div class="stat-value theme-text"><?= (int) $stats["collections"] ?></div>
            </div>
            <div class="stat-card theme-surface theme-border">
                <div class="stat-label theme-text-muted">Standalone Candles</div>
                <div class="stat-value theme-text"><?= (int) $stats["candles"] ?></div>
            </div>
            <div class="stat-card theme-surface theme-border">
                <div class="stat-label theme-text-muted">Registered Users</div>
                <div class="stat-value theme-text"><?= (int) $stats["users"] ?></div>
            </div>
            <div class="stat-card theme-surface theme-border">
                <div class="stat-label theme-text-muted">Total Orders</div>
                <div class="stat-value theme-text"><?= (int) $stats["orders"] ?></div>
            </div>
        </section>

        <!-- Orders Template Section -->
        <section class="admin-panel theme-surface theme-border" id="orders-section" aria-label="Orders Template">
            <div class="panel-header">
                <h2 class="theme-text">Orders Template</h2>
                <div>
                    <a href="orders.php" class="btn-sm btn-outline">View All Orders</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="theme-bg theme-text-muted">Order #</th>
                            <th class="theme-bg theme-text-muted">Customer</th>
                            <th class="theme-bg theme-text-muted">Products</th>
                            <th class="theme-bg theme-text-muted">Total</th>
                            <th class="theme-bg theme-text-muted">Date</th>
                            <th class="theme-bg theme-text-muted">Status</th>
                            <th class="theme-bg theme-text-muted">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr class="theme-border">
                                <td><strong><?= htmlspecialchars($order["id"], ENT_QUOTES, "UTF-8") ?></strong></td>
                                <td>
                                    <div><?= htmlspecialchars($order["customer"], ENT_QUOTES, "UTF-8") ?></div>
                                    <small class="customer-email theme-text-muted"><?= htmlspecialchars($order["email"], ENT_QUOTES, "UTF-8") ?></small>
                                </td>
                                <td><?= htmlspecialchars($order["products"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><strong><?= htmlspecialchars($order["total"], ENT_QUOTES, "UTF-8") ?></strong></td>
                                <td><?= htmlspecialchars($order["date"], ENT_QUOTES, "UTF-8") ?></td>
                                <td>
                                    <span class="status-badge"><?= htmlspecialchars($order["status"], ENT_QUOTES, "UTF-8") ?></span>
                                </td>
                                <td>
                                    <form action="orders.php" method="POST" class="order-action-form">
                                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order["id"], ENT_QUOTES, "UTF-8") ?>">
                                        <select name="status" class="action-select theme-surface theme-text theme-border" aria-label="Order status for <?= htmlspecialchars($order["id"], ENT_QUOTES, "UTF-8") ?>">
                                            <option value="pending" <?= $order["status"] === "Pending" ? "selected" : "" ?>>Pending</option>
                                            <option value="processing" <?= $order["status"] === "Processing" ? "selected" : "" ?>>Processing</option>
                                            <option value="shipped" <?= $order["status"] === "Shipped" ? "selected" : "" ?>>Shipped</option>
                                            <option value="cancelled" <?= $order["status"] === "Cancelled" ? "selected" : "" ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn-sm">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<?php
$html->renderFooter();
$html->renderHtmlEnd();
?>