<h2>Users</h2>
<a href="/logout">Logout</a>

<div style="display:flex; flex-wrap:wrap;">
    <?php foreach ($users as $user): ?>
        <div style="margin:10px; text-align:center;">
            <img src="/uploads/users/<?= $user['user_image'] ?>" style="width:80px; height:80px; border-radius:50%;">
            <p><?= $user['full_name'] ?></p>
            <a href="#">Chat</a>
        </div>
    <?php endforeach; ?>
</div>
