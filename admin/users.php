<?php

$pageTitle = 'Users';
include 'admin_header.php';
require_once '../includes/db.php';

if (isset($_GET['del']) && (int) $_GET['del']) {
    $st = db()->prepare('DELETE FROM users WHERE id = :id AND role != "admin"');
    $st->execute(['id' => (int) $_GET['del']]);
    header('Location: users.php?deleted=1');
    exit;
}

$users = db()->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();

?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div class="admin-page-title" style="margin:0">
        Users
        <span style="color:var(--c-muted);font-size:1rem;font-weight:400">(<?php echo count($users); ?>)</span>
    </div>
</div>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i> User deleted.
    </div>
<?php endif; ?>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" style="text-align:center;color:var(--c-muted);padding:40px">
                        No users yet
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td style="color:var(--c-muted);font-size:.78rem">#<?php echo $u['id']; ?></td>
                        <td style="font-weight:500"><?php echo htmlspecialchars($u['name'] ?? '—'); ?></td>
                        <td style="font-family:monospace;font-size:.85rem">
                            @<?php echo htmlspecialchars($u['username']); ?>
                        </td>
                        <td style="color:var(--c-muted);font-size:.82rem">
                            <?php echo htmlspecialchars($u['email'] ?? '—'); ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $u['role'] === 'admin' ? 'badge-danger' : 'badge-info'; ?>">
                                <?php echo htmlspecialchars($u['role']); ?>
                            </span>
                        </td>
                        <td style="font-size:.78rem;color:var(--c-muted)">
                            <?php echo date('M j, Y', strtotime($u['created_at'] ?? 'now')); ?>
                        </td>
                        <td>
                            <?php if ($u['role'] !== 'admin'): ?>
                                <a href="users.php?del=<?php echo $u['id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete user <?php echo addslashes(htmlspecialchars($u['username'])); ?>?')">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            <?php else: ?>
                                <span style="font-size:.75rem;color:var(--c-muted)">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>
