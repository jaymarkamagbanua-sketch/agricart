<div class="dash-header"></div>
<?php if($notifications): ?>
<div class="card">
  <?php foreach($notifications as $n): ?>
  <div style="display:flex;gap:12px;padding:13px 18px;border-bottom:1px solid var(--border);background:<?= $n['is_read']?'white':'var(--green-pale)' ?>">
    <div style="width:36px;height:36px;border-radius:50%;background:var(--green-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-bell" style="color:var(--green);font-size:.85rem"></i></div>
    <div style="flex:1"><div style="font-weight:700;font-size:.9rem"><?= e($n['title']) ?></div><div style="font-size:.84rem;color:var(--text-gray)"><?= e($n['message']) ?></div><div style="font-size:.75rem;color:var(--text-light);margin-top:2px"><?= timeAgo($n['created_at']) ?></div></div>
    <?php if($n['link']): ?><a href="<?= url($n['link']) ?>" class="btn btn-outline btn-sm" style="align-self:center">View</a><?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>
<?php else: ?><div class="empty-state"><i class="fas fa-bell-slash"></i><h4>No notifications</h4></div><?php endif; ?>