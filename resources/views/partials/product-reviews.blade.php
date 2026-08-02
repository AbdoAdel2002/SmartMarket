@php
    $reviews = $product->reviews ?? collect();
    $avgRating = $product->averageRating();
    $totalReviews = $reviews->count();
@endphp

<section class="reviews-section" dir="rtl">
    <div class="reviews-header">
        <h2 class="reviews-title">
            <i class="bi bi-star-fill"></i>
            {{ $t('تقييمات المنتج', 'Product Reviews') }}
            <span class="reviews-count">({{ $totalReviews }})</span>
        </h2>
    </div>

    @if($totalReviews > 0)
    <div class="reviews-summary">
        <div class="avg-rating-display">
            <span class="avg-number">{{ number_format($avgRating, 1) }}</span>
            <div class="avg-stars">
                @for($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= round($avgRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
            </div>
            <span class="total-reviews-text">{{ $totalReviews }} {{ $t('تقييم', 'reviews') }}</span>
        </div>
    </div>
    @endif

    @auth
    <div class="review-form-card" id="reviewFormCard">
        <div class="review-form-header">
            <h3>{{ $t('اكتب تقييمك', 'Write Your Review') }}</h3>
            @if($userReview)
                <span class="edit-badge">{{ $t('تعديل التقييم السابق', 'Editing your previous review') }}</span>
            @endif
        </div>

        <form id="reviewForm" data-review-id="{{ $userReview?->id }}">
            <div class="form-group">
                <label class="form-label">{{ $t('تقييمك', 'Your Rating') }} *</label>
                <div class="star-rating-input" id="starRatingInput">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" class="star-btn" data-value="{{ $i }}" title="{{ $i }}">
                            <i class="bi bi-star"></i>
                        </button>
                    @endfor
                    <span class="rating-text" id="ratingText"></span>
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="{{ $userReview?->rating ?? '' }}">
            </div>

            <div class="form-group">
                <label class="form-label">{{ $t('تعليقك (اختياري)', 'Your Comment (Optional)') }}</label>
                <textarea
                    name="comment"
                    id="reviewComment"
                    class="review-textarea"
                    rows="4"
                    maxlength="2000"
                    placeholder="{{ $t('شاركنا رأيك في هذا المنتج...', 'Share your thoughts about this product...') }}"
                >{{ $userReview?->comment ?? '' }}</textarea>
                <div class="char-count"><span id="charCount">0</span>/2000</div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit-review" id="submitReviewBtn">
                    <i class="bi bi-send"></i>
                    {{ $userReview ? $t('تحديث التقييم', 'Update Review') : $t('إرسال التقييم', 'Submit Review') }}
                </button>
            </div>
        </form>

        <div class="form-message" id="formMessage" style="display:none;"></div>
    </div>
    @else
    <div class="login-prompt-card">
        <i class="bi bi-chat-square-text"></i>
        <p>{{ $t('سجل دخولك لتتمكن من تقييم هذا المنتج', 'Login to review this product') }}</p>
        <a href="{{ route('login') }}" class="btn-login-review">{{ $t('تسجيل الدخول', 'Login') }}</a>
    </div>
    @endauth

    <div class="reviews-list" id="reviewsList">
        @forelse($reviews as $review)
            <div class="review-card" data-review-id="{{ $review->id }}">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="reviewer-details">
                            <span class="reviewer-name">{{ $review->user->name ?? $t('عميل', 'Customer') }}</span>
                            <span class="review-date">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div class="review-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                </div>

                @if($review->comment)
                <div class="review-body">
                    {{ $review->comment }}
                </div>
                @endif

                @auth
                    @if($review->user_id === auth()->id())
                    <div class="review-actions">
                        <button type="button" class="btn-edit-review" onclick="editReview({{ $review->id }})">
                            <i class="bi bi-pencil"></i>
                            {{ $t('تعديل', 'Edit') }}
                        </button>
                        <button type="button" class="btn-delete-review" onclick="deleteReview({{ $review->id }})">
                            <i class="bi bi-trash"></i>
                            {{ $t('حذف', 'Delete') }}
                        </button>
                    </div>
                    @endif
                @endauth
            </div>
        @empty
            <div class="no-reviews">
                <i class="bi bi-chat-dots"></i>
                <p>{{ $t('لا توجد تقييمات حتى الآن. كن أول من يقيم هذا المنتج!', 'No reviews yet. Be the first to review this product!') }}</p>
            </div>
        @endforelse
    </div>
</section>

<style>
.reviews-section {
    margin-top: 48px;
    padding-top: 32px;
    border-top: 2px solid #e8e8e8;
}

.reviews-header {
    margin-bottom: 24px;
}

.reviews-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f1f1f;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reviews-title i {
    color: #f59e0b;
    font-size: 1.25rem;
}

.reviews-count {
    font-weight: 400;
    color: #666;
    font-size: 1rem;
}

.reviews-summary {
    background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 28px;
}

.avg-rating-display {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.avg-number {
    font-size: 3rem;
    font-weight: 800;
    color: #1f1f1f;
    line-height: 1;
}

.avg-stars {
    display: flex;
    gap: 4px;
}

.avg-stars i {
    font-size: 1.5rem;
    color: #f59e0b;
}

.total-reviews-text {
    font-size: 1rem;
    color: #6b7280;
    direction: ltr;
}

.review-form-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 28px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.review-form-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.review-form-header h3 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1f1f1f;
}

.edit-badge {
    font-size: 0.8rem;
    color: #007185;
    background: #e8f4f8;
    padding: 4px 12px;
    border-radius: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-size: 0.9rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 10px;
}

.star-rating-input {
    display: flex;
    align-items: center;
    gap: 8px;
}

.star-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 2rem;
    color: #d1d5db;
    transition: color 0.15s, transform 0.15s;
    padding: 4px;
    line-height: 1;
}

.star-btn:hover {
    transform: scale(1.15);
}

.star-btn.active {
    color: #f59e0b;
}

.star-btn:hover,
.star-btn:hover ~ .star-btn {
    color: #fbbf24;
}

.star-rating-input .star-btn:nth-child(1):hover ~ .star-btn { color: #d1d5db; }
.star-rating-input .star-btn:nth-child(2):hover ~ .star-btn { color: #d1d5db; }
.star-rating-input .star-btn:nth-child(3):hover ~ .star-btn { color: #d1d5db; }
.star-rating-input .star-btn:nth-child(4):hover ~ .star-btn { color: #d1d5db; }

.rating-text {
    font-size: 0.9rem;
    color: #6b7280;
    margin-right: 8px;
}

.review-textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1.5px solid #e5e7eb;
    border-radius: 12px;
    font-size: 0.95rem;
    line-height: 1.6;
    resize: vertical;
    min-height: 120px;
    font-family: inherit;
    background: #fafafa;
    transition: border-color 0.2s, box-shadow 0.2s;
    direction: rtl;
}

.review-textarea:focus {
    outline: none;
    border-color: #ffa41c;
    box-shadow: 0 0 0 3px rgba(255, 164, 28, 0.15);
    background: #fff;
}

.char-count {
    text-align: left;
    font-size: 0.8rem;
    color: #9ca3af;
    margin-top: 6px;
    direction: ltr;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
}

.btn-submit-review {
    background: linear-gradient(135deg, #ffa41c 0%, #ff8f00 100%);
    color: #111;
    border: none;
    padding: 12px 32px;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
    box-shadow: 0 2px 8px rgba(255, 164, 28, 0.3);
}

.btn-submit-review:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255, 164, 28, 0.4);
}

.btn-submit-review:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.form-message {
    margin-top: 16px;
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 0.9rem;
}

.form-message.success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.form-message.error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.login-prompt-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 32px;
    text-align: center;
    margin-bottom: 28px;
}

.login-prompt-card i {
    font-size: 2.5rem;
    color: #9ca3af;
    margin-bottom: 16px;
}

.login-prompt-card p {
    font-size: 1rem;
    color: #6b7280;
    margin-bottom: 20px;
}

.btn-login-review {
    display: inline-block;
    background: #007185;
    color: #fff;
    padding: 10px 28px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
}

.btn-login-review:hover {
    background: #005570;
}

.reviews-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.review-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 20px 24px;
    transition: box-shadow 0.2s;
}

.review-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.review-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.reviewer-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.reviewer-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.1rem;
}

.reviewer-details {
    display: flex;
    flex-direction: column;
}

.reviewer-name {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1f1f1f;
}

.review-date {
    font-size: 0.8rem;
    color: #9ca3af;
}

.review-rating {
    display: flex;
    gap: 3px;
}

.review-rating i {
    font-size: 1rem;
    color: #f59e0b;
}

.review-body {
    font-size: 0.95rem;
    color: #374151;
    line-height: 1.7;
    white-space: pre-wrap;
    word-break: break-word;
}

.review-actions {
    display: flex;
    gap: 10px;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid #f3f4f6;
}

.btn-edit-review,
.btn-delete-review {
    background: none;
    border: 1px solid #e5e7eb;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 0.8rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.btn-edit-review {
    color: #007185;
}

.btn-edit-review:hover {
    background: #e8f4f8;
    border-color: #007185;
}

.btn-delete-review {
    color: #dc2626;
}

.btn-delete-review:hover {
    background: #fef2f2;
    border-color: #dc2626;
}

.no-reviews {
    text-align: center;
    padding: 48px 24px;
    color: #9ca3af;
}

.no-reviews i {
    font-size: 3rem;
    margin-bottom: 16px;
    display: block;
}

.no-reviews p {
    font-size: 1rem;
}

@media (max-width: 600px) {
    .review-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .avg-rating-display {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .avg-number {
        font-size: 2.2rem;
    }

    .review-form-card {
        padding: 16px;
    }

    .review-card {
        padding: 16px;
    }
}
</style>

<script>
(function() {
    const starInput = document.getElementById('starRatingInput');
    const ratingInput = document.getElementById('ratingInput');
    const ratingText = document.getElementById('ratingText');
    const reviewForm = document.getElementById('reviewForm');
    const formMessage = document.getElementById('formMessage');
    const submitBtn = document.getElementById('submitReviewBtn');
    const commentArea = document.getElementById('reviewComment');
    const charCount = document.getElementById('charCount');

    const ratingLabels = {
        1: '{{ $t("سيء جداً", "Very Poor") }}',
        2: '{{ $t("سيء", "Poor") }}',
        3: '{{ $t("مقبول", "Average") }}',
        4: '{{ $t("جيد", "Good") }}',
        5: '{{ $t("ممتاز", "Excellent") }}'
    };

    function setStars(value) {
        if (!starInput) return;
        const stars = starInput.querySelectorAll('.star-btn');
        stars.forEach((star, index) => {
            star.classList.toggle('active', index < value);
        });
        if (ratingText) {
            ratingText.textContent = ratingLabels[value] || '';
        }
        if (ratingInput) {
            ratingInput.value = value;
        }
    }

    function initStars() {
        if (!starInput) return;
        const stars = starInput.querySelectorAll('.star-btn');
        stars.forEach(star => {
            star.addEventListener('mouseover', function() {
                const val = parseInt(this.dataset.value);
                stars.forEach((s, i) => {
                    s.classList.toggle('hover', i < val);
                });
            });

            star.addEventListener('mouseout', function() {
                stars.forEach(s => s.classList.remove('hover'));
            });

            star.addEventListener('click', function() {
                const val = parseInt(this.dataset.value);
                setStars(val);
            });
        });

        const initialRating = ratingInput?.value;
        if (initialRating) {
            setStars(parseInt(initialRating));
        }
    }

    if (commentArea && charCount) {
        commentArea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
        charCount.textContent = commentArea.value.length;
    }

    if (reviewForm) {
        reviewForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const reviewId = reviewForm.dataset.reviewId;
            const rating = document.getElementById('ratingInput')?.value;
            const comment = document.getElementById('reviewComment')?.value;

            if (!rating) {
                showMessage('{{ $t("يرجى اختيار تقييم", "Please select a rating") }}', 'error');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> {{ $t("جاري الإرسال...", "Submitting...") }}';

            try {
                let url, method, body;

                if (reviewId) {
                    url = '/reviews/' + reviewId;
                    method = 'PUT';
                    body = { rating, comment };
                } else {
                    url = '/products/{{ $product->slug }}/reviews';
                    method = 'POST';
                    body = { rating, comment };
                }

                const csrfToken = document.querySelector('meta[name=csrf-token]')?.content
                    || document.querySelector('input[name=_token]')?.value;

                const response = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(body)
                });

                const data = await response.json();

                if (data.success) {
                    showMessage(data.message, 'success');

                    setTimeout(() => {
                        window.location.reload();
                    }, 1200);
                } else {
                    showMessage(data.message || '{{ $t("حدث خطأ، حاول مرة أخرى", "An error occurred, please try again") }}', 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = reviewId
                        ? '<i class="bi bi-send"></i> {{ $t("تحديث التقييم", "Update Review") }}'
                        : '<i class="bi bi-send"></i> {{ $t("إرسال التقييم", "Submit Review") }}';
                }
            } catch (error) {
                showMessage('{{ $t("حدث خطأ في الاتصال، حاول مرة أخرى", "Connection error, please try again") }}', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = reviewId
                    ? '<i class="bi bi-send"></i> {{ $t("تحديث التقييم", "Update Review") }}'
                    : '<i class="bi bi-send"></i> {{ $t("إرسال التقييم", "Submit Review") }}';
            }
        });
    }

    function showMessage(text, type) {
        if (!formMessage) return;
        formMessage.textContent = text;
        formMessage.className = 'form-message ' + type;
        formMessage.style.display = 'block';
        setTimeout(() => {
            formMessage.style.display = 'none';
        }, 5000);
    }

    window.editReview = function(reviewId) {
        const card = document.querySelector(`[data-review-id="${reviewId}"]`);
        if (!card) return;

        const rating = card.querySelector('.review-rating i.bi-star-fill')?.length || 0;
        const comment = card.querySelector('.review-body')?.textContent?.trim() || '';

        const formCard = document.getElementById('reviewFormCard');
        if (formCard) {
            formCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        setStars(rating);
        if (commentArea) commentArea.value = comment;
        if (charCount) charCount.textContent = comment.length;
        if (reviewForm) reviewForm.dataset.reviewId = reviewId;
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="bi bi-send"></i> {{ $t("تحديث التقييم", "Update Review") }}';
        }

        const editBadge = document.querySelector('.edit-badge');
        if (editBadge) editBadge.style.display = 'inline-block';
    };

    window.deleteReview = async function(reviewId) {
        if (!confirm('{{ $t("هل أنت متأكد من حذف هذا التقييم؟", "Are you sure you want to delete this review?") }}')) {
            return;
        }

        const csrfToken = document.querySelector('meta[name=csrf-token]')?.content
            || document.querySelector('input[name=_token]')?.value;

        try {
            const response = await fetch('/reviews/' + reviewId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                const card = document.querySelector(`[data-review-id="${reviewId}"]`);
                if (card) card.remove();

                const editBadge = document.querySelector('.edit-badge');
                if (editBadge) editBadge.style.display = 'none';

                window.location.reload();
            } else {
                alert(data.message || '{{ $t("حدث خطأ في الحذف", "Delete failed") }}');
            }
        } catch (error) {
            alert('{{ $t("حدث خطأ في الاتصال", "Connection error") }}');
        }
    };

    document.addEventListener('DOMContentLoaded', initStars);
})();
</script>