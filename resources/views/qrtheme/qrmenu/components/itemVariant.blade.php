<div class="filter-popoup-section">
    <div class="filter-overlay" id="itemVariantOverlay">
        <div class="filter-box">
            <div class="filter-header">
                <h3 id="variantItemName">Item Name</h3>
                <span class="filterClose-btn" id="closeItemVariant">✕</span>
            </div>
            <hr>
            <div class="variant-list" id="variantList">
                <!-- variants will be dynamically loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
#itemVariantOverlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    justify-content: center;
    align-items: flex-start;
    padding-top: 80px;
    z-index: 9999;
}

#itemVariantOverlay.filter-overlay-active {
    display: flex;
}

#itemVariantOverlay .filter-box {
    background: #fff;
    width: 90%;
    max-width: 400px;
    border-radius: 12px;
    padding: 20px;
    animation: fadeIn 0.3s ease-in-out;
}

#itemVariantOverlay .filter-header h3 {
    margin: 0;
    font-size: 1.2rem;
    color: #333;
}

#itemVariantOverlay .filterClose-btn {
    cursor: pointer;
    font-size: 1.4rem;
    float: right;
}

.variant-list {
    margin-top: 15px;
}

.variant-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.variant-left h4 {
    margin: 0;
    font-size: 1rem;
    color: #333;
}

.variant-left p {
    margin: 2px 0 0;
    font-size: 0.9rem;
    color: #666;
}

.add-variant-btn {
    background: #FF6B6B;
    border: none;
    color: #fff;
    padding: 6px 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.add-variant-btn:hover {
    background: #ff4b4b;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>