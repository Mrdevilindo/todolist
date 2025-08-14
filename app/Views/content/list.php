<div class="content-wrapper">
    <!-- Timeline Section -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Timeline</h3>
        </div>
        <div class="card-body">
            <div class="timeline">
                <?php if (!empty($todos)): ?>
                    <?php
                    // Group todos by date
                    $groupedTodos = [];
                    foreach ($todos as $todo) {
                        if (!empty($todo['created_at'])) {
                            $dateKey = date('d M Y', strtotime($todo['created_at']));
                        } else {
                            $dateKey = 'Unknown Date';
                        }
                        $groupedTodos[$dateKey][] = $todo;
                    }
                    ?>

                    <?php foreach ($groupedTodos as $date => $todosOnDate): ?>
                        <div class="time-label">
                            <span class="text-bg-danger"><?= esc($date) ?></span>
                        </div>

                        <?php foreach ($todosOnDate as $todo): ?>
                            <div>
                                <i class="timeline-icon bi bi-<?= ($todo['status'] ?? '') === 'completed' ? 'check-circle text-bg-success' : 'clock text-bg-warning' ?>"></i>
                                <div class="timeline-item">
                                    <span class="time">
                                        <i class="bi bi-clock-fill"></i>
                                        <?= !empty($todo['created_at']) ? date('H:i', strtotime($todo['created_at'])) : '—' ?>
                                    </span>
                                    <h3 class="timeline-header">
                                        <a href="#"><?= esc($todo['title'] ?? 'Untitled') ?></a>
                                    </h3>
                                    <div class="timeline-body">
                                        <?= esc($todo['description'] ?? 'No description') ?><br>
                                        <span class="badge bg-<?= ($todo['status'] ?? '') === 'completed' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($todo['status'] ?? 'pending') ?>
                                        </span>
                                    </div>
                                    <div class="timeline-footer">
                                        <?php if (!empty($todo['id'])): ?>
                                            <a href="<?= base_url('/todolist/toggle/' . $todo['id']) ?>" class="btn btn-info btn-sm">
                                                <?= ($todo['status'] ?? '') === 'completed' ? 'Mark as Pending' : 'Mark as Completed' ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>

                    <!-- Timeline end marker -->
                    <div>
                        <i class="timeline-icon bi bi-clock-fill text-bg-secondary"></i>
                    </div>
                <?php else: ?>
                    <div class="text-center p-4">
                        <h4>No todos found</h4>
                        <p>Create your first todo to see it here!</p>
                        <!-- <a href="<?= base_url('/createtodolist') ?>" class="btn btn-primary">Create Todo</a> -->
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
