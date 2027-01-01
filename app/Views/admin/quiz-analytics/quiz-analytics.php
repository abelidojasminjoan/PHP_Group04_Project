<?php
// Template inputs supplied by the controller or parent component.
/** @var mixed $from */
/** @var mixed $to */
/** @var array<array-key, mixed> $quizSkinTypes */
/** @var mixed $rangeError */
/** @var mixed $t */
/** @var mixed $guidedPercent */
/** @var mixed $clearPercent */
/** @var mixed $report */
/** @var mixed $clarityClear */
/** @var mixed $clarityAmbiguous */
/** @var bool $all */
?>
<section class="sa-heading"><div><h1>Quiz Analytics</h1><p>Insights from the Skin Type Finder and product recommendations.</p></div><form method="get" class="sa-date-filter"><label>From<input type="date" name="from" value="<?= saEsc($from) ?>" required></label><label>To<input type="date" name="to" value="<?= saEsc($to) ?>" required></label><button type="submit" class="sa-secondary">Apply</button></form></section>


<!-- ==========================================
     PUREVIA QUIZ ANALYTICS CSV EXPORT
========================================== -->

<section class="qa-export-panel">

    <div class="qa-export-heading">

        <div class="qa-export-icon">
            <i class="fa-solid fa-file-csv"></i>
        </div>

        <div>
            <h2>Export Quiz Analytics Report</h2>
            <p>
                Download filtered assessment summaries,
                skin type results, and customer assessments.
            </p>
        </div>

    </div>

    <form method="GET" class="qa-export-form">

        <!-- IMPORTANT: EXPORT USING THIS SAME PHP FILE -->
        <input type="hidden" name="export" value="csv">

        <div class="qa-export-grid">

            <label>
                From Date
                <input
                    type="date"
                    name="from"
                    value="<?= saEsc($from) ?>"
                    required
                >
            </label>

            <label>
                To Date
                <input
                    type="date"
                    name="to"
                    value="<?= saEsc($to) ?>"
                    required
                >
            </label>

            <label>
                Assessment Method
                <select name="method">
                    <option value="all">All Methods</option>
                    <option value="guided">Guided</option>
                    <option value="manual">Manual</option>
                </select>
            </label>

            <label>
                Result Clarity
                <select name="clarity">
                    <option value="all">All Results</option>
                    <option value="clear">Clear</option>
                    <option value="ambiguous">Ambiguous</option>
                    <option value="insufficient">Insufficient</option>
                </select>
            </label>

            <label>
                Skin Type
                <select name="skin_type">
                    <option value="all">All Skin Types</option>

                    <?php
                    
                    ?>

                    <?php foreach ($quizSkinTypes as $type): ?>
                        <option
                            value="<?= saEsc(strtolower($type['skin_type_name'])) ?>"
                        >
                            <?= saEsc($type['skin_type_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </label>

        </div>

        <div class="qa-export-footer">

            <p>
                Export all matching assessments for the
                selected date range and filters.
            </p>

            <button type="submit">
                <i class="fa-solid fa-download"></i>
                Export Quiz Analytics CSV
            </button>

        </div>

    </form>

</section>


<?php if($rangeError):?><p class="sa-alert" role="alert"><?= saEsc($rangeError) ?></p><?php endif; ?>
<section class="sa-stat-grid" aria-label="Assessment summary">
<article class="sa-stat"><span class="sa-stat-icon" aria-hidden="true"><svg viewBox="0 0 28 28" fill="#6484a4"><circle cx="14" cy="7" r="4"/><path d="M7 23v-4a7 7 0 0 1 14 0v4Z"/><circle cx="5" cy="10" r="3" opacity=".65"/><circle cx="23" cy="10" r="3" opacity=".65"/><path d="M1 23v-6a4 4 0 0 1 7-2l-3 8Zm26 0v-6a4 4 0 0 0-7-2l3 8Z" opacity=".65"/></svg></span><strong><?= number_format($t['total']) ?></strong><p>Total Assessments</p><small>Saved quiz completions</small></article>
<article class="sa-stat"><span class="sa-stat-icon" aria-hidden="true"><svg viewBox="0 0 28 28"><rect x="3" y="13" width="5" height="12" rx="1" fill="#aab8b5"/><rect x="11" y="4" width="5" height="21" rx="1" fill="#bc9c8e"/><rect x="19" y="8" width="5" height="17" rx="1" fill="#d5b7a9"/></svg></span><strong><?= $guidedPercent ?>%</strong><p>Guided Assessments</p><small><?= $t['guided'] ?> of <?= $t['total'] ?> assessments</small></article>
<article class="sa-stat"><span class="sa-stat-icon" aria-hidden="true"><svg viewBox="0 0 28 28"><circle cx="14" cy="14" r="12" fill="#528e68"/><path d="m8 14 4 4 8-9" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span><strong><?= $clearPercent ?>%</strong><p>Clear Guided Results</p><small>Among guided assessments</small></article>
<article class="sa-stat"><span class="sa-stat-icon sa-gold">★</span><strong><?= $t['average_usefulness']===null?'—':number_format((float)$t['average_usefulness'],1) ?></strong><p>Average Usefulness</p><small><?= $t['rating_count'] ?> customer ratings · out of 5</small></article>
</section>
<section class="sa-chart-grid">
<article class="sa-chart"><h2>Assessment Method</h2><div class="sa-donut-layout"><div class="sa-donut" role="img" aria-label="<?= $t['guided'] ?> guided and <?= $t['manual'] ?> manual assessments" style="--sa-chart:<?= $t['total']?'conic-gradient(#127d50 0 '.$guidedPercent.'%,#a4cdae '.$guidedPercent.'% 100%)':'#ece8df' ?>"><div><strong><?= $t['total'] ?></strong><small>Total</small></div></div><ul class="sa-legend"><li><i style="background:#127d50"></i><span>Guided<small><?= $guidedPercent ?>% (<?= $t['guided'] ?>)</small></span></li><li><i style="background:#a4cdae"></i><span>Manual<small><?= $t['total']?100-$guidedPercent:0 ?>% (<?= $t['manual'] ?>)</small></span></li></ul></div></article>
<article class="sa-chart"><h2>Guided Results by Skin Type</h2><div class="sa-bars" role="img" aria-label="<?= saEsc(implode(', ',array_map(fn($k,$v)=>ucfirst($k).': '.$v,array_keys($report['types']),$report['types']))) ?>">
<?php $max=max(1,...array_values($report['types']));foreach($report['types'] as $type=>$count):?><div><span><?= $count ?></span><i class="sa-bar sa-bar-<?= $type ?>" style="height:<?= $count?max(3,round($count/$max*115)):0 ?>px"></i><small><?= ucfirst($type) ?></small></div><?php endforeach; ?></div><p class="sa-help">Unresolved results are shown in Result Clarity.</p></article>
<article class="sa-chart"><h2>Result Clarity</h2><div class="sa-donut-layout"><div class="sa-donut" role="img" aria-label="Guided results: <?= $t['clear_count'] ?> clear, <?= $t['ambiguous'] ?> ambiguous, <?= $t['insufficient'] ?> insufficient" style="--sa-chart:<?= $t['guided']?'conic-gradient(#77a37e 0 '.$clarityClear.'%,#ffd083 '.$clarityClear.'% '.($clarityClear+$clarityAmbiguous).'%,#ef9a86 '.($clarityClear+$clarityAmbiguous).'% 100%)':'#ece8df' ?>"><div></div></div><ul class="sa-legend"><?php foreach(['Clear'=>[$t['clear_count'],'#77a37e'],'Ambiguous'=>[$t['ambiguous'],'#ffd083'],'Insufficient'=>[$t['insufficient'],'#ef9a86']] as $label=>[$count,$color]):?><li><i style="background:<?= $color ?>"></i><span><?= $label ?><small><?= $t['guided']?round($count/$t['guided']*100):0 ?>% (<?= $count ?>)</small></span></li><?php endforeach; ?></ul></div></article>
</section>
<section class="sa-card" id="saRecent"><div class="sa-card-heading"><h2>Recent Assessments</h2><?php if(!$all):?><a href="?<?= saEsc(http_build_query(['from'=>$from,'to'=>$to,'view'=>'all'])) ?>#saRecent">View All</a><?php endif; ?></div><div class="sa-table-scroll"><table class="sa-table"><thead><tr><th>Date</th><th>Customer</th><th>Method</th><th>Result</th><th>Clarity</th><th>Actions</th></tr></thead><tbody>
<?php foreach($report['rows'] as $r):?><tr><td><?= saEsc(date('M d, Y h:i A',strtotime($r['created_at']))) ?></td><td><?= saEsc($r['customer']?:'Deleted account') ?></td><td><?= saEsc(ucfirst($r['assessment_method'])) ?></td><td><?= saEsc($r['skin_type_label']?:'Undetermined') ?></td><td><span class="sa-badge <?= $r['clarity']==='clear'?'sa-green':($r['clarity']==='ambiguous'?'sa-amber':'sa-muted') ?>"><?= saEsc(ucfirst($r['clarity'])) ?></span></td><td><button type="button" class="sa-link" data-sa-assessment="<?= (int)$r['id'] ?>">View</button></td></tr><?php endforeach; ?>
<?php if(!$report['rows']):?><tr><td colspan="6">No saved quiz assessments in this date range.</td></tr><?php endif; ?></tbody></table></div><nav <?= $report['pages'] <= 1 ? 'hidden' : '' ?> class="sa-pagination pv-table-pagination" aria-label="Assessment pages"><?php $query=['from'=>$from,'to'=>$to,'view'=>$all?'all':'recent'];if($report['page']>1):?><a href="?<?= saEsc(http_build_query($query+['page'=>$report['page']-1])) ?>#saRecent" class="pv-table-page-arrow" aria-label="Previous page"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg></a><?php endif; ?><span class="pv-table-page-count"><?= $report['page'] ?> of <?= $report['pages'] ?></span><?php if($report['page']<$report['pages']):?><a href="?<?= saEsc(http_build_query($query+['page'=>$report['page']+1])) ?>#saRecent" class="pv-table-page-arrow" aria-label="Next page"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m10 6 6 6-6 6"/></svg></a><?php endif; ?></nav></section>
<p class="sa-help">Profile edits and repeated saves are excluded from quiz completion totals. “Clear” describes questionnaire result clarity, not medical certainty.</p>
<?php require (PROJECT_ROOT . '/app/Controllers/layouts/_footer.php'); ?>
