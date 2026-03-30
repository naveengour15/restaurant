<div class="filter-popoup-section">
    <div class="filter-overlay" id="itemVariantOverlay">
        <div class="filter-box">
            <div class="filter-header" style="justify-content:flex-start;">
                <a href="javascript:void(0);" style="color:#000;margin-right:20px;">
                    <i class="fa-solid fa-chevron-left" id="closeItemVariant"></i>
                </a>
                <h3 id="variantItemName">Item Name</h3>
            </div>

            <div class="variant-list" id="variantList">
                <p style="text-align:center;">Loading variants...</p>
            </div>

             <a   href="javascript:void(0);" class="popclosb" style="    margin-right: 0;
    margin-top: 15px;
    text-align: center;
    padding: 12px 35px;
    background: #000;
    color: #fff;
    border-radius: 35px;
    display: block;">
                   Add Now
                </a>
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
    background: var(--bodybg);
    width: 90%;
    max-width: 400px;
    border-radius: 12px;
    padding: 20px;
    animation: fadeIn 0.3s ease-in-out;
    max-height: 80vh;
    overflow-y: auto;
}
#itemVariantOverlay .filter-header h3 {
    margin: 0;
    font-size: 1.2rem;
    color: #333;
}
.variant-list .variant-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #ffffff4f;
}
.variant-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
.variant-left img {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
}
.variant-left .item-text h4 {
    margin: 0;
    font-size: 1rem;
    color: #333;
}
.variant-left .item-text span {
    font-size: 0.9rem;
    color: #666;
}
.variant-right {
    display: flex;
    align-items: center;
    gap: 6px;
}
.variant-right button {
    background: var(--primary);
    border: none;
    color: #fff;
    width: 30px;
    height: 30px;

    border-radius: 35px;
    cursor: pointer;
    transition: 0.3s;
}
.qty{
        width: 20px;
    text-align: center;
}
.variant-right button:hover {
    background:  var(--primarylight);
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>