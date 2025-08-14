<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create Todo</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Add New Todo</h3>
                        </div>

                        <form action="<?= base_url('/todolist/store') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="card-body">

                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <?= htmlspecialchars(session()->getFlashdata('success')) ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <?= htmlspecialchars(session()->getFlashdata('error')) ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input 
                                        type="text" 
                                        class="form-control <?= (session('errors.title')) ? 'is-invalid' : '' ?>" 
                                        id="title" 
                                        name="title" 
                                        value="<?= old('title') ?>" 
                                        required
                                    >
                                    <?php if(session('errors.title')): ?>
                                        <div class="invalid-feedback">
                                            <?= session('errors.title') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea 
                                        class="form-control <?= (session('errors.description')) ? 'is-invalid' : '' ?>" 
                                        id="description" 
                                        name="description" 
                                        rows="4" 
                                        required><?= old('description') ?></textarea>
                                    <?php if(session('errors.description')): ?>
                                        <div class="invalid-feedback">
                                            <?= session('errors.description') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Create Todo</button>
                                <a href="<?= base_url('/todolist') ?>" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </section>
</div>
