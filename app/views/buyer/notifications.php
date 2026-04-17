<?php if(!$notifs): ?><div class="empty"><i class="fas fa-bell"></i><h4>No notifications</h4></div>
<?php else: ?><div class="card"><div class="card-body">
<?php foreach($notifs as $n): ?>
<div style="display:flex;gap:12px;padding:14px 0;border-bottom:1px solid var(--border);<?= $n['is_read']?'opacity:.65':'' ?>">
  <div style="width:38px;height:38px;border-radius:50%;background:var(--g-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0">
    <i class="fas <?= $n['type']==='order'?'fa-box':($n['type']==='payment'?'fa-money-bill':'fa-bell') ?>" style="color:var(--g);font-size:.9rem"></i>
  </div>
  <div style="flex:1">
    <div style="font-weight:700;font-size:.9rem"><?= e($n['title']) ?></div>
    <div style="font-size:.84rem;color:var(--txt-g)"><?= e($n['message']) ?></div>
    <div style="font-size:.75rem;color:var(--txt-l)"><?= timeAgo($n['created_at']) ?></div>
  </div>
  <?php if(!$n['is_read']): ?><div style="width:8px;height:8px;background:var(--g);border-radius:50%;flex-shrink:0;margin-top:6px"></div><?php endif; ?>
</div>
<?php endforeach; ?>
</div></div><?php endif; ?>
