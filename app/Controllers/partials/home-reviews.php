<?php
// Homepage only: published text reviews, without customer-uploaded images.
$homeReviewFrom = "FROM product_reviews r
    JOIN users u ON u.id=r.user_id
    JOIN products p ON p.id=r.product_id
    JOIN categories c ON c.id=p.category_id
    WHERE r.status='approved' AND p.status='active' AND c.status='active'
      AND TRIM(r.review_text)<>'' AND r.rating BETWEEN 1 AND 5";
$homeReviewSummary = StorefrontQueries::queryStatement5($conn, $homeReviewFrom)->fetch_assoc();
$homeReviews = StorefrontQueries::queryStatement6($conn, $homeReviewFrom)->fetch_all(MYSQLI_ASSOC);
$homeReviewTotal = (int) $homeReviewSummary['total'];
?>
<?php
require PROJECT_ROOT . '/app/Views/partials/home-reviews.php';
