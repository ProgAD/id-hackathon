<?php
require '../config/db.php';
// Fetch all rounds
 
$sql = "SELECT round_no, title, description FROM rounds ORDER BY round_no ASC";
$result = $conn->query($sql);

while ($round = $result->fetch_assoc()) {
    $roundNo = (int)$round['round_no'];
    $title = htmlspecialchars($round['title']);
    $description = htmlspecialchars($round['description']);
    
    $statusText = '';
    $submitted = 0;
    $totalTeamsInRound = 0;
    $progressPercent = 0;
    $pending = 0;

    if ($roundNo < $currentRound) {
        // Completed round
        $statusText = 'Completed';

        // Count total teams in this round
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM teams WHERE current_round >= ?");
        $stmt->bind_param("i", $roundNo);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $totalTeamsInRound = (int)$row['total'];
        $stmt->close();

        // Count total submissions in this round
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM submission WHERE round_no = ?");
        $stmt->bind_param("i", $roundNo);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $submitted = (int)$row['total'];
        $stmt->close();

        $progressPercent = ($totalTeamsInRound > 0) ? round(($submitted / $totalTeamsInRound) * 100) : 0;
        $pending = $totalTeamsInRound - $submitted;

    } elseif ($roundNo == $currentRound) {
        // Current ongoing round
        $statusText = 'Ongoing';
        $submitted = $currentSubmissions;
        $totalTeamsInRound = $currentTeams;
        $progressPercent = ($totalTeamsInRound > 0) ? round(($submitted / $totalTeamsInRound) * 100) : 0;
        $pending = $totalTeamsInRound - $submitted;

    } else {
        // Upcoming rounds
        $statusText = 'Upcoming';
        $progressPercent = 0;
        $submitted = 0;
        $pending = 0;
    }

    ?>
    <div class="card card-clickable" onclick="window.location.href='round-submission.php?round=<?= $roundNo ?>'">
        <h3 class="heading-3"><?= ($roundNo == $currentRound ? "📝" : ($roundNo < $currentRound ? "✅" : "🔧")) ?> <?= $title ?></h3>
        <p style="color: #cbd5e1; margin-bottom: 1rem;"><?= $description ?></p>
        <div class="mb-4">
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $progressPercent ?>%"></div>
            </div>
            <div style="font-size: 0.875rem; color: #cbd5e1; text-align: center;">
                <?php if ($roundNo > $currentRound): ?>
                    Not yet started
                <?php else: ?>
                    <?= $submitted ?> of <?= $totalTeamsInRound ?> teams submitted
                <?php endif; ?>
            </div>
        </div>
        <span class="badge badge-<?= ($roundNo > $currentRound ? 'success' : ($roundNo == $currentRound ? 'warning' : 'secondary')) ?>">
            <?= $statusText ?>
        </span>
    </div>
    <?php
}
$conn->close();
?>
