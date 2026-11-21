<h1>Dashboard</h1>
<div class="stats">
  <div><span><?= (int)$stats['members'] ?></span> members</div>
  <div><span><?= (int)$stats['active'] ?></span> active subscriptions</div>
  <div><span><?= (int)$stats['trainers'] ?></span> trainers</div>
  <div><span><?= number_format($stats['revenue'], 2) ?></span> total billed</div>
</div>
<h2>Expiring in the next 14 days</h2>
<?php if (!$soon): ?>
  <p class="empty">Nothing expires soon. Add a subscription from the <a
      href="index.php?r=subscriptions/form">Subscriptions</a> page.</p>
<?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Member</th>
          <th>Plan</th>
          <th>Ends</th>
        </tr>
      </thead>
      <tbody><?php foreach ($soon as $s): ?>
          <tr>
            <td><?= e($s['full_name']) ?></td>
            <td><?= e($s['plan_name']) ?></td>
            <td><?= e($s['end_date']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>