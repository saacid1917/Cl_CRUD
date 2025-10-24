
<?php
// Load the emailform translation array
$emailform = lang('emailform');
?>
<div class="container-xl mt-5" dir="<?= (session('lang') === 'ar') ? 'rtl' : 'ltr' ?>">
    <!-- Language Switch Dropdown -->
    <form action="<?= base_url('set-language') ?>" method="post" class="mb-4">
    <select name="language" onchange="this.form.submit()" class="form-select w-auto">
        <option value="en" <?= session('lang') === 'en' ? 'selected' : '' ?>>English</option>
        <option value="ar" <?= session('lang') === 'ar' ? 'selected' : '' ?>>العربية</option>
        <option value="so" <?= session('lang') === 'so' ? 'selected' : '' ?>>Soomaali</option>
    </select>
</form>


    <!-- Success Message -->
    <?php if (session()->getFlashdata('success')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: '<?= lang("messages.success_title") ?>',
                text: '<?= session()->getFlashdata('success') ?>',
                showConfirmButton: true,
                confirmButtonText: '<?= lang("messages.ok_button") ?>'
            });
        </script>
    <?php endif; ?>

    <!-- Error Message -->
    <?php if (session()->getFlashdata('error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: '<?= lang("messages.error_title") ?>',
                text: '<?= session()->getFlashdata('error') ?>',
                showConfirmButton: true,
                confirmButtonText: '<?= lang("messages.ok_button") ?>'
            });
        </script>
        
    <?php endif; ?>
    <p>Current Language: <?= session('lang') ?></p>


    
    <h3 class="mt-5"><?= lang('emailform.send_email') ?></h3>
<form action="<?= base_url('send-email') ?>" method="POST" class="w-50 mt-3">
    <div class="form-group">
        <label for="to"><?= lang('emailform.recipient_email') ?></label>
        <input type="email" name="to" class="form-control" placeholder="<?= lang('emailform.enter_email') ?>" required>
    </div>
    <div class="form-group">
        <label for="message"><?= lang('emailform.message') ?></label>
        <textarea name="message" rows="5" class="form-control" placeholder="<?= lang('emailform.type_message') ?>" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary"><?= lang('emailform.submit') ?></button>
</form>


</div>
