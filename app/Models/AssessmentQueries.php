<?php
declare(strict_types=1);
/** SQL access for the Assessment feature. Controllers bind request values; SQL remains here. */
final class AssessmentQueries
{
    /** Database operation used by admin/assessment-questions/assessment-questions.php. */
    public static function querySkinConcerns(mysqli $connection)
    {
        return $connection->query("SELECT id,concern_name AS label,status FROM skin_concerns ORDER BY concern_name");
    }

    /** Database operation used by admin/assessment-questions/assessment-questions.php. */
    public static function querySkinTypes(mysqli $connection)
    {
        return $connection->query("SELECT id,assessment_key,skin_type_name AS label,status FROM skin_types ORDER BY skin_type_name");
    }

    /** Database operation used by admin/quiz-analytics/quiz-analytics.php. */
    public static function querySkinConcerns2(mysqli $connection)
    {
        return $connection->query('SELECT id,concern_name AS label FROM skin_concerns');
    }

    /** Database operation used by admin/quiz-analytics/quiz-analytics.php. */
    public static function queryIngredients(mysqli $connection)
    {
        return $connection->query('SELECT id,ingredient_name AS label FROM ingredients');
    }

    /** Database operation used by admin/quiz-analytics/quiz-analytics.php. */
    public static function querySkinTypes2(mysqli $connection)
    {
        return $connection->query("
                        SELECT skin_type_name
                        FROM skin_types
                        ORDER BY skin_type_name
                    ");
    }

    /** Database operation used by admin/skin-types/skin-types.php. */
    public static function queryProductSkinTypes(mysqli $connection)
    {
        return $connection->query('SELECT t.*,(SELECT COUNT(*) FROM product_skin_types p WHERE p.skin_type_id=t.id) AS product_count FROM skin_types t ORDER BY t.id');
    }

    /** Database operation used by admin/suitability/suitability.php. */
    public static function queryCategories(mysqli $connection)
    {
        return $connection->query("SELECT id,category_name FROM categories WHERE status='active' ORDER BY category_name");
    }

    /** Database operation used by admin/suitability/suitability.php. */
    public static function prepareProductSuitabilityTags(mysqli $connection)
    {
        return $connection->prepare("SELECT t.*,
 (SELECT COUNT(*) FROM product_suitability_tags pt JOIN products p ON p.id=pt.product_id WHERE pt.suitability_tag_id=t.id AND (?=0 OR p.category_id=?)) AS product_count
 FROM suitability_tags t
 WHERE (t.name LIKE ? OR t.description LIKE ? OR EXISTS(SELECT 1 FROM product_suitability_tags pt JOIN products p ON p.id=pt.product_id WHERE pt.suitability_tag_id=t.id AND p.product_name LIKE ?))
 AND (?='' OR t.status=?)
 AND (?=0 OR EXISTS(SELECT 1 FROM product_suitability_tags pt JOIN products p ON p.id=pt.product_id WHERE pt.suitability_tag_id=t.id AND p.category_id=?))
 ORDER BY t.id");
    }

    /** Database operation used by actions/admin/skin.php. */
    public static function prepareSkinAssessments(mysqli $connection)
    {
        return $connection->prepare('SELECT a.id,a.created_at,a.assessment_method,a.skin_type_label,a.clarity,a.usefulness,a.profile_snapshot FROM skin_assessments a WHERE a.id=?');
    }

    /** Database operation used by actions/skin/profile.php. */
    public static function prepareSkinAssessments2(mysqli $connection)
    {
        return $connection->prepare('SELECT id FROM skin_assessments WHERE id=? AND user_id=?');
    }

    /** Database operation used by actions/skin/profile.php. */
    public static function prepareSkinAssessments3(mysqli $connection)
    {
        return $connection->prepare('UPDATE skin_assessments SET usefulness=? WHERE id=? AND user_id=?');
    }

    /** Database operation used by includes/skin_api.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare('SELECT id,role_id,status,failed_login_attempts,locked_until FROM users WHERE id=?');
    }
}
