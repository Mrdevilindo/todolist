<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Profile</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Profile Sidebar -->
                <div class="col-md-3">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <?php 
                                    $profileImage = !empty($user['profile_image']) ? $user['profile_image'] : 'default.jpg';
                                ?>
                                <img class="profile-user-img img-fluid img-circle"
                                     src="<?= base_url('uploads/profile/' . esc($profileImage)) ?>"
                                     alt="User profile picture">
                            </div>

                            <h3 class="profile-username text-center"><?= esc($user['fullname'] ?? 'User Name') ?></h3>
                            <p class="text-muted text-center">@<?= esc($user['username'] ?? 'username') ?></p>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b>Email</b>
                                    <span class="float-right"><?= esc($user['email'] ?? 'email@example.com') ?></span>
                                </li>
                                <li class="list-group-item">
                                    <b>Member Since</b>
                                    <span class="float-right">
                                        <?php 
                                            $memberSince = !empty($user['created_at']) ? date('d M Y', strtotime($user['created_at'])) : '-';
                                            echo esc($memberSince);
                                        ?>
                                    </span>
                                </li>
                            </ul>

                            <a href="<?= base_url('/profile/edit') ?>" class="btn btn-primary btn-block">
                                <b>Edit Profile</b>
                            </a>
                            <a href="<?= base_url('/profile/change-password') ?>" class="btn btn-secondary btn-block">
                                <b>Change Password</b>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header p-2">
                            <h3 class="card-title">About Me</h3>
                        </div>
                        <div class="card-body">
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    <?= esc(session()->getFlashdata('success')) ?>
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            <?php endif; ?>

                            <div class="tab-content">
                                <div class="active tab-pane">
                                    <div class="post">
                                        <p>
                                            <?= nl2br(esc($user['bio'] ?? 'No bio information available.')) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-9 -->
            </div>
        </div>
    </section>
</div>
