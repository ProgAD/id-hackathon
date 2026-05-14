<?php
require '../config/db.php';

// Example: current round number (set from session or db)


$sql = "SELECT * FROM rounds WHERE round_no > ? ORDER BY round_no ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $currentRound);
$stmt->execute();
$result = $stmt->get_result();

$rounds = [];
while ($row = $result->fetch_assoc()) {
    $rounds[] = $row;
}

$stmt->close();
$conn->close();
?>

<?php if (!empty($rounds)): ?>
    <?php foreach ($rounds as $round): ?>
        <?php
            // Format dates
            $startDate = new DateTime($round['start_date']);
            $endDate = new DateTime($round['end_date']);

            $startFormatted = $startDate->format("jS M, g:i A");
            $endFormatted   = $endDate->format("jS M, g:i A");
        ?>
        <div class="card deadline-safe mb-4">
            <h3 class="heading-3">
                Round <?= htmlspecialchars($round['round_no']) ?>:
                <?= htmlspecialchars($round['title']) ?>
            </h3>

            <p class="status-safe mb-2">
                <strong>Start:</strong> <?= $startFormatted ?><br>
                <strong>Deadline:</strong> <?= $endFormatted ?>
            </p>

            <p style="color: #cbd5e1; font-size: 0.9rem;">
                <?= nl2br(htmlspecialchars($round['description'])) ?>
            </p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <p>No upcoming rounds scheduled.</p>
    </div>
<?php endif; ?>
