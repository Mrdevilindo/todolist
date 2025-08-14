<?php
// Dashboard template for Todo App
?>
<div class="container mt-4">
    <h2 class="mb-4">Selamat Datang di Dashboard Todo App!</h2>
    <div class="row mt-4">
        <div class="col-12 col-md-4 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-header">Total Tugas</div>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($totalTasks ?? 0) ?></h5>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <div class="card text-white bg-success">
                <div class="card-header">Tugas Selesai</div>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($completedTasks ?? 0) ?></h5>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-header">Tugas Belum Selesai</div>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($pendingTasks ?? 0) ?></h5>
                </div>
            </div>
        </div>
    </div>

    <h4 class="mt-5">Tugas Terbaru</h4>
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Judul</th>
                <th scope="col">Status</th>
                <th scope="col">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($latestTasks) && is_array($latestTasks)): ?>
                <?php foreach ($latestTasks as $i => $task): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($task['title'] ?? 'Tanpa Judul') ?></td>
                        <td>
                            <?php if (isset($task['status']) && $task['status'] === 'completed'): ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Belum</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            try {
                                $date = !empty($task['created_at']) ? date('d-m-Y', strtotime($task['created_at'])) : '-';
                                echo htmlspecialchars($date);
                            } catch (Exception $e) {
                                echo htmlspecialchars('-');
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Belum ada tugas yang tersedia.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>