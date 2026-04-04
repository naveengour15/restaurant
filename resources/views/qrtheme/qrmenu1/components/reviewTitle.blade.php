<div id="reviewModal" class="customer-modal">
    <div class="customer-box" style="width:90%; max-width:400px;">

        <span class="close-icon-position" onclick="$('#reviewModal').removeClass('active')">✖</span>

        <div id="reviewContent"></div>

    </div>
</div>
<style>
    .review-slide {
        display: none;
    }

    .review-slide.active {
        display: block;
    }

    .stars span {
        font-size: 25px;
        cursor: pointer;
    }

    /* 🔥 NAV CONTAINER */
    .review-nav {
        margin-top: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* 🔥 COMMON BUTTON STYLE */
    .review-nav button {
        padding: 10px 18px;
        border: none;
        border-radius: 30px; /* ✅ rounded */
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    /* ⬅ BACK BUTTON */
    .prevSlide {
        background: #ddd;
        color: #333;
    }

    .prevSlide:hover {
        background: #bbb;
    }

    /* ➡ NEXT BUTTON */
    .nextSlide {
        background: #fc6100;
        color: #fff;
    }

    .nextSlide:hover {
        background: #fc6100;
    }

    /* ✅ SUBMIT BUTTON */
    .submitReview {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .submitReview:hover {
        transform: scale(1.05);
    } 
    /* ❌ Close Button */
.close-icon-position {
    position: absolute;
    top: 12px;
    right: 15px; /* 👉 right corner */
    font-size: 20px;
    cursor: pointer;
    color: #333;
    z-index: 100;
    line-height: 1;
}

    /* 📝 TEXTAREA PREMIUM DESIGN */
.review-slide textarea {
    width: 100%;
    min-height: 120px;
    padding: 14px 15px;
    border-radius: 12px;
    border: 1px solid #ddd;
    font-size: 14px;
    font-family: inherit;
    resize: none;
    outline: none;
    margin-top: 12px;
    background: #f9f9f9;
    transition: all 0.3s ease;
}

/* ✨ focus effect */
.review-slide textarea:focus {
    background: #fff;
    border-color: #28a745;
    box-shadow: 0 0 8px rgba(40,167,69,0.25);
}

/* 💬 placeholder style */
.review-slide textarea::placeholder {
    color: #999;
    font-size: 13px;
}
</style>