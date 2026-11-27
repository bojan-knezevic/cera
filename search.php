<?php

require_once 'vendor/autoload.php';

use App\Base;


$html = new Base(
    "Cera - Search", 
    "", 
    "Cera Candle Search", 
    ""
);

$html->renderHtmlStart();
$html->renderLinks();
$html->renderMetas();
$html->renderHeader('search');
?>

<main class="page-wrapper">
    <div class="page-container">
        <div class="page-header">
            <h1>Find Your Signature Scent</h1>
            <p>Search by fragrance note, season, or collection to discover your next handcrafted candle.</p>
        </div>

        <div class="search-box-container">
            <input type="text" id="scentSearchInput" class="search-input" placeholder="Search vanilla, rose, amber, pine...">
            <button type="button" class="search-submit-btn" aria-label="Search">
                <i class="bi bi-search"></i>
            </button>
        </div>

        <div class="filter-pills">
            <button class="filter-pill active" data-category="all">All Scents</button>
            <button class="filter-pill" data-category="floral">Floral</button>
            <button class="filter-pill" data-category="warm">Warm &amp; Spicy</button>
            <button class="filter-pill" data-category="fresh">Fresh &amp; Fruity</button>
            <button class="filter-pill" data-category="seasonal">Seasonal</button>
        </div>

        <div class="search-results-grid" id="searchResultsGrid">
            <div class="collection-card" data-category="floral" data-keywords="midnight orchid floral vanilla smoky">
                <div class="collection-img"><i class="bi bi-fire"></i></div>
                <div class="collection-info">
                    <h3>Midnight Orchid</h3>
                    <p>Rich floral notes &amp; smoky vanilla bean.</p>
                    <a href="#" class="btn-outline" style="padding: 0.35rem 1.1rem; font-size: 0.85rem;">View Product</a>
                </div>
            </div>

            <div class="collection-card" data-category="warm" data-keywords="golden amber warm sandalwood musk">
                <div class="collection-img"><i class="bi bi-stars"></i></div>
                <div class="collection-info">
                    <h3>Golden Amber</h3>
                    <p>Warm sandalwood, amber &amp; sweet musk.</p>
                    <a href="#" class="btn-outline" style="padding: 0.35rem 1.1rem; font-size: 0.85rem;">View Product</a>
                </div>
            </div>

            <div class="collection-card" data-category="floral" data-keywords="velvet rose red roses bergamot romantic">
                <div class="collection-img"><i class="bi bi-heart-fill"></i></div>
                <div class="collection-info">
                    <h3>Velvet Rose</h3>
                    <p>Fresh-cut red roses &amp; sparkling bergamot.</p>
                    <a href="#" class="btn-outline" style="padding: 0.35rem 1.1rem; font-size: 0.85rem;">View Product</a>
                </div>
            </div>

            <div class="collection-card" data-category="warm" data-keywords="spiced chai cinnamon cardamom oat milk">
                <div class="collection-img"><i class="bi bi-cup-hot-fill"></i></div>
                <div class="collection-info">
                    <h3>Spiced Chai</h3>
                    <p>Cinnamon, cardamom &amp; steamed oat milk.</p>
                    <a href="#" class="btn-outline" style="padding: 0.35rem 1.1rem; font-size: 0.85rem;">View Product</a>
                </div>
            </div>

            <div class="collection-card" data-category="fresh" data-keywords="summer 2026 coconut mango coastal air">
                <div class="collection-img"><i class="bi bi-sun-fill"></i></div>
                <div class="collection-info">
                    <h3>Summer Breeze</h3>
                    <p>Coconut breeze, juicy mango &amp; coastal air.</p>
                    <a href="#" class="btn-outline" style="padding: 0.35rem 1.1rem; font-size: 0.85rem;">View Product</a>
                </div>
            </div>

            <div class="collection-card" data-category="seasonal" data-keywords="winter pine amber vanilla spice">
                <div class="collection-img"><i class="bi bi-snow"></i></div>
                <div class="collection-info">
                    <h3>Winter Hearth</h3>
                    <p>Cozy pine, warm amber &amp; vanilla spice notes.</p>
                    <a href="#" class="btn-outline" style="padding: 0.35rem 1.1rem; font-size: 0.85rem;">View Product</a>
                </div>
            </div>
        </div>

        <p id="noResultsMsg" style="display: none; text-align: center; margin-top: 2rem; font-size: 1.1rem;">
            No candles matched your search. Try another scent note!
        </p>
    </div>
</main>

<?php
$html->renderFooter();
$html->renderHtmlEnd();
?>