<div class="dash-header"><a href="<?= url('admin/categories/add') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Category</a></div>
<div class="table-wrap">
<table>
<thead><tr><th>Icon</th><th>Name</th><th>Slug</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($categories as $cat): ?>
<tr>
  <td><i class="fas <?= e($cat['icon']) ?>" style="font-size:1.3rem;color:var(--green)"></i></td>
  <td><strong><?= e($cat['name']) ?></strong></td>
  <td><code><?= e($cat['slug']) ?></code></td>
  <td><?= statusBadge($cat['status']) ?></td>
  <td style="display:flex;gap:6px">
    <a href="<?= url('admin/categories/edit/'.$cat['id']) ?>" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
    <form method="POST" action="<?= url('admin/categories/delete') ?>" onsubmit="return confirm('Delete?')">
      <?= csrf() ?><input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
      <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>