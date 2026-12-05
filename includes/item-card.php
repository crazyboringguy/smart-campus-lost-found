<div class="card h-100">
 <?php if ($it['image']): ?><img class="item-img" src="<?= BASE_URL ?>/uploads/items/<?= e($it['image']) ?>" alt="<?= e($it['name']) ?>">
 <?php else: ?><div class="img-ph"><i class="fa-solid fa-box-open"></i></div><?php endif; ?>
 <div class="card-body">
  <span class="badge <?= $it['type'] === 'lost' ? 'bg-danger' : 'bg-success' ?> mb-2"><?= strtoupper(e($it['type'])) ?></span>
  <h6 class="card-title mb-1"><?= e($it['name']) ?></h6>
  <div class="small text-muted"><i class="fa-solid fa-tag me-1"></i><?= e($it['category']) ?><br>
   <i class="fa-solid fa-location-dot me-1"></i><?= e($it['location']) ?><br>
   <i class="fa-regular fa-calendar me-1"></i><?= e(date('d M Y', strtotime($it['event_date']))) ?></div>
  <a href="<?= BASE_URL ?>/user/item-details.php?id=<?= (int)$it['id'] ?>" class="btn btn-sm btn-outline-primary mt-2 w-100">View Details</a>
 </div>
</div>