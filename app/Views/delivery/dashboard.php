<?php
// Template inputs supplied by the controller or parent component.
/** @var mixed $pageTitle */
/** @var bool $deliveryTeam */
/** @var mixed $currentUser */
/** @var mixed $initialPassword */
/** @var mixed $statuses */
/** @var array<array-key, mixed> $counts */
/** @var bool $dashboard */
/** @var mixed $deliveries */
/** @var mixed $filter */
/** @var mixed $deliveryEndpoint */
/** @var mixed $csrfToken */
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= pvHtml($pageTitle) ?> | PureVia</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/sidemenu.css"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/staff_dashboard.css"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/inventory.css"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/form2.css"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/delivery.css">
</head><body class="delivery-page">
<?php require PROJECT_ROOT . '/app/Controllers/partials/sidemenu.php'; ?>
<div class="staff-layout"><header class="staff-topbar"><p class="staff-topbar-title"><?= pvHtml($pageTitle) ?></p></header><main class="staff-main">
<section class="staff-dashboard-header"><h1><?= pvHtml($pageTitle) ?></h1><p><?= $deliveryTeam?'Assign riders and monitor customer deliveries.':'Welcome back, '.pvHtml($currentUser['first_name']).'.' ?></p></section>
<?php if (!$deliveryTeam && $initialPassword): ?><p class="delivery-notice">Change your initial password to protect your account. <a href="<?= BASE_URL ?>/account/manage.php?tab=password">Change password</a></p><?php endif; ?>
<section class="staff-stats delivery-stats" aria-label="Delivery counts">
<?php foreach (($deliveryTeam?['unassigned','assigned','out_for_delivery','delivered']:['assigned','out_for_delivery','delivered','failed']) as $state): ?>
<a class="staff-stat-card" href="<?= pvHtml(($deliveryTeam?BASE_URL.'/'.((int)$currentUser['role_id']===1?'admin':'staff').'/deliveries/deliveries.php':BASE_URL.'/rider/deliveries.php').'?status='.$state) ?>"><p class="delivery-stat-label"><?= pvHtml($statuses[$state]) ?></p><strong class="delivery-stat-value"><?= number_format($counts[$state]) ?></strong><span class="delivery-stat-hint"><?= $deliveryTeam?'Delivery overview':'Your deliveries' ?></span></a>
<?php endforeach; ?></section>
<section class="inventory-card delivery-card"><header class="delivery-card-heading"><h2><?= $dashboard?'Recent deliveries':($deliveryTeam?'Delivery assignments':'Assigned deliveries') ?></h2><?php if ($dashboard): ?><a href="<?= BASE_URL ?>/rider/deliveries.php">View all</a><?php else: ?><span><?= number_format(count($deliveries)) ?> records</span><?php endif; ?></header>
<div class="inventory-toolbar"><div class="inventory-search"><span aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" focusable="false"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></span><input id="deliverySearch" type="search" placeholder="Search deliveries..." aria-label="Search deliveries"></div><div class="inventory-filter-dropdown"><span class="inventory-filter-icon" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" focusable="false"><path d="M2 3h20l-8 9v8l-4-2v-6Z"/></svg></span><select id="deliveryFilter" class="inventory-filter-select" aria-label="Filter delivery status"><option value="">All Statuses</option><?php foreach ($statuses as $key=>$label): ?><option value="<?= pvHtml($key) ?>" <?= $filter===$key?'selected':'' ?>><?= pvHtml($label) ?></option><?php endforeach; ?></select></div></div>
<div class="inventory-table-wrapper"><table class="inventory-table delivery-table"><thead><tr><th>ORDER</th><th>RECIPIENT</th><th>DESTINATION</th><?php if ($deliveryTeam): ?><th>RIDER</th><?php endif; ?><th>STATUS</th><th>ACTIONS</th></tr></thead><tbody>
<?php foreach ($deliveries as $delivery): ?><tr data-delivery-row data-status="<?= pvHtml($delivery['status']) ?>" data-search="<?= pvHtml(mb_strtolower(implode(' ',[$delivery['order_number'],$delivery['recipient'],$delivery['city'],$delivery['province'],$delivery['rider_name']]))) ?>"><td><strong><?= pvHtml($delivery['order_number']) ?></strong></td><td><?= pvHtml($delivery['recipient']) ?></td><td><?= pvHtml(implode(', ',array_filter([$delivery['city'],$delivery['province']]))) ?></td><?php if ($deliveryTeam): ?><td><?= pvHtml($delivery['rider_name']?:'Unassigned') ?></td><?php endif; ?><td><span class="delivery-badge delivery-<?= pvHtml($delivery['status']) ?>"><?= pvHtml($statuses[$delivery['status']]) ?></span></td><td><button type="button" class="delivery-outline" data-delivery-id="<?= (int)$delivery['order_id'] ?>" aria-haspopup="dialog" aria-controls="deliveryDialog"><?= $deliveryTeam?'Manage':'View details' ?></button></td></tr><?php endforeach; ?>
<tr id="deliveryEmpty" <?= $deliveries?'hidden':'' ?>><td colspan="<?= $deliveryTeam?6:5 ?>" class="delivery-empty">No deliveries found.</td></tr>
</tbody></table></div></section>
<?php if ($deliveryTeam): ?><p class="delivery-help">Paid orders and Cash on Delivery orders become available for assignment when their order status is Processing or Shipped. Start delivery and delivery completion are recorded by the assigned rider.</p><?php endif; ?>
</main></div>
<dialog id="deliveryDialog" class="delivery-dialog" aria-labelledby="deliveryTitle"><form id="deliveryForm" class="purevia-form"><header class="form-modal-header"><div><h2 id="deliveryTitle">Delivery Details</h2><p id="deliveryNumber"></p></div><button type="button" class="form-modal-close" data-delivery-close aria-label="Close delivery details">&times;</button></header><div class="form-modal-body">
<p id="deliveryError" class="form-alert form-alert-error" role="alert" tabindex="-1" hidden></p><p id="deliveryLoading" role="status">Loading delivery details...</p>
<div id="deliveryContent" hidden><div class="delivery-summary"><div><span>Recipient</span><strong id="deliveryRecipient"></strong><a id="deliveryPhone"></a></div><div><span>Status</span><strong id="deliveryStatusLabel"></strong></div></div><h3>Delivery address</h3><div id="deliveryAddress" class="delivery-address"></div><div id="deliveryLastNote" class="delivery-notice" hidden></div>
<?php if ($deliveryTeam): ?><div class="form-group"><label for="deliveryRider">Assigned Rider</label><select id="deliveryRider" class="form-control"><option value="0">Unassigned</option></select></div><p class="delivery-help">Only active rider accounts are available. In-progress and completed deliveries cannot be reassigned.</p>
<?php else: ?><h3>Parcel items</h3><ul id="deliveryItems" class="delivery-items"></ul><div class="delivery-payment"><span id="deliveryPaymentLabel"></span><strong id="deliveryCash"></strong></div><div id="deliveryUpdateFields"><div class="form-group"><label for="deliveryNextStatus">Delivery Update</label><select id="deliveryNextStatus" class="form-control" required></select></div><div class="form-group"><label for="deliveryNote">Delivery notes <span id="deliveryNoteRequired" hidden>*</span></label><textarea id="deliveryNote" class="form-control form-textarea" maxlength="1000" rows="3" placeholder="Add delivery instructions or describe an unsuccessful attempt"></textarea></div><label id="deliveryConfirmLabel" class="delivery-check" hidden><input id="deliveryConfirm" type="checkbox"> I confirm the recipient received the parcel and any cash due was collected.</label><p class="delivery-help">Payment verification stays with the payment team. Hand over collected COD cash through your usual remittance process.</p></div><?php endif; ?>
<p id="deliveryReadOnly" class="delivery-help" hidden>This delivery is read-only. Contact the dispatch team if the order needs attention.</p></div></div>
<footer class="form-modal-footer"><button type="button" class="form-cancel-button" data-delivery-close>Close</button><button type="submit" id="deliverySave" class="form-submit-button" disabled><?= $deliveryTeam?'Save Assignment':'Save Update' ?></button></footer></form></dialog>
<script nonce="<?= pvScriptNonce() ?>">window.PUREVIA_DELIVERY=<?= pvJson(['team'=>$deliveryTeam,'endpoint'=>$deliveryEndpoint,'csrfToken'=>$csrfToken,'statuses'=>$statuses]) ?>;</script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/sidemenu.js"></script><script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/delivery.js"></script>
</body></html>
