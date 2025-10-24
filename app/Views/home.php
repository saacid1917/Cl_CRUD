<div class="container-xl mt-5">
<?php if(session()->getFlashdata('success')): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '<?= session()->getFlashdata('success') ?>',
        timer: 2000,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '<?= session()->getFlashdata('error') ?>',
        timer: 2000,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

    <div class="table-responsive d-flex flex-column">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert w-50 align-self-center alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-6">
                        <h2>SAACID <b>CRUD</b></h2>
                    </div>
                    <div class="col-sm-6">
                        <a href="#addEmployeeModal" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span>Add New</span></a>						
                    </div>
                </div>
            </div>
            <table id="userTable" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $row): ?>
                    <tr>
                        <td><?= $row['username'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td>
                            <a href="#editEmployeeModal" class="edit" data-toggle="modal"
                               data-id="<?= $row['id'] ?>"
                               data-username="<?= $row['username'] ?>"
                               data-email="<?= $row['email'] ?>"><i class="material-icons" title="Edit">&#xE254;</i></a>

                               <a href="javascript:void(0);" class="delete" data-id="<?= $row['id'] ?>"><i class="material-icons" title="Delete">&#xE872;</i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>        
</div>

<!-- Add Modal -->
<div id="addEmployeeModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('create') ?>" method="POST">
                <div class="modal-header">						
                    <h4 class="modal-title">Add User</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">					
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>				
                </div>
                <div class="modal-footer">
                    <input type="button" class="btn btn-secondary" data-dismiss="modal" value="Cancel">
                    <input type="submit" class="btn btn-success" value="Add">
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editEmployeeModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('update') ?>" method="POST">
                <div class="modal-header">						
                    <h4 class="modal-title">Edit User</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="updateId" class="updateId">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="username" class="form-control updateUsername" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control updateEmail" required>
                    </div>			
                </div>
                <div class="modal-footer">
                    <input type="button" class="btn btn-secondary" data-dismiss="modal" value="Cancel">
                    <input type="submit" class="btn btn-info" value="Update">
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript to populate edit modal -->

<script>
    $(document).on("click", ".edit", function () {
        var id = $(this).data('id');
        var username = $(this).data('username');
        var email = $(this).data('email');
        $(".updateId").val(id);
        $(".updateUsername").val(username);
        $(".updateEmail").val(email);
    });

    // ✅ Initialize DataTable
    $(document).ready(function () {
        $('#userTable').DataTable();
    });
</script>
<h3 class="mt-5">Send an Email</h3>
<form action="<?= base_url('send-email') ?>" method="POST" class="w-50 mt-3">
  <div class="form-group">
    <label for="to">Recipient Email</label>
    <input type="email" name="to" class="form-control" placeholder="Enter recipient email" required>
  </div>
  <div class="form-group">
    <label for="message">Message</label>
    <textarea name="message" rows="5" class="form-control" placeholder="Type your message..." required></textarea>
  </div>
  <button type="submit" class="btn btn-primary">Send Email</button>
</form>

</body>
</html>
