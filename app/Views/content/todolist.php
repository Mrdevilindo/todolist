<div class="content-wrapper">
  <!--begin::App Main-->
  <main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6">
            <h3 class="mb-0">Timeline</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
              <li class="breadcrumb-item active">Timeline</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::Main Content-->
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">

          <!-- Todo List Card -->
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0">Todo List</h3>
              <a href="<?= base_url('/createtodolist') ?>" class="btn btn-primary btn-sm ms-auto">
                <i class="bi bi-plus-circle"></i> Create Todo
              </a>
            </div>

            <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($todos)): ?>
                    <?php foreach ($todos as $key => $todo): ?>
                      <tr>
                        <td><?= esc($todo['id'] ?? $key) ?></td>
                        <td><?= esc($todo['title']) ?></td>
                        <td><?= esc($todo['description']) ?></td>
                        <td>
                          <span class="badge bg-<?= $todo['status'] === 'completed' ? 'success' : 'warning' ?>">
                            <?= ucfirst($todo['status']) ?>
                          </span>
                        </td>
                        <td>
                          <a href="<?= base_url('/todolist/edit/' . ($todo['id'] ?? $key)) ?>" class="btn btn-warning btn-sm">Edit</a>
                          <a href="<?= base_url('/todolist/delete/' . ($todo['id'] ?? $key)) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                          <a href="<?= base_url('/todolist/toggle/' . ($todo['id'] ?? $key)) ?>" class="btn btn-info btn-sm">
                            <?= $todo['status'] === 'completed' ? 'Mark as Pending' : 'Mark as Completed' ?>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="5" class="text-center">No todos available</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <div class="card-footer">
              <p class="mb-0">Total Todos: <?= count($todos) ?></p>
            </div>
          </div>
          <!-- End Todo List Card -->

          <br>

          <!-- Timeline Section -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Timeline</h3>
            </div>
            <div class="card-body">
              <div class="timeline">
                <?php if (!empty($todos)): ?>
                  <?php
                  $groupedTodos = [];
                  foreach ($todos as $todo) {
                    $date = date('d M Y', strtotime($todo['created_at']));
                    $groupedTodos[$date][] = $todo;
                  }
                  ?>
                  <?php foreach ($groupedTodos as $date => $todosOnDate): ?>
                    <div class="time-label">
                      <span class="text-bg-danger"><?= esc($date) ?></span>
                    </div>
                    <?php foreach ($todosOnDate as $todo): ?>
                      <div>
                        <i class="timeline-icon bi bi-<?= $todo['status'] === 'completed' ? 'check-circle text-bg-success' : 'clock text-bg-warning' ?>"></i>
                        <div class="timeline-item">
                          <span class="time">
                            <i class="bi bi-clock-fill"></i> <?= date('H:i', strtotime($todo['created_at'])) ?>
                          </span>
                          <h3 class="timeline-header">
                            <a href="#"><?= esc($todo['title']) ?></a>
                          </h3>
                          <div class="timeline-body">
                            <?= esc($todo['description']) ?><br>
                            <span class="badge bg-<?= $todo['status'] === 'completed' ? 'success' : 'warning' ?>">
                              <?= ucfirst($todo['status']) ?>
                            </span>
                          </div>
                          <div class="timeline-footer">
                            <a href="<?= base_url('/todolist/toggle/' . $todo['id']) ?>" class="btn btn-info btn-sm">
                              <?= $todo['status'] === 'completed' ? 'Mark as Pending' : 'Mark as Completed' ?>
                            </a>
                          </div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  <?php endforeach; ?>

                  <div>
                    <i class="timeline-icon bi bi-clock-fill text-bg-secondary"></i>
                  </div>
                <?php else: ?>
                  <div class="text-center p-4">
                    <h4>No todos found</h4>
                    <p>Create your first todo to see it here!</p>
                    <a href="<?= base_url('/createtodolist') ?>" class="btn btn-primary">Create Todo</a>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <!-- End Timeline Section -->

        </div>
      </div>
    </div>
    <!--end::Main Content-->
  </main>
</div>
<!--end::App Main-->