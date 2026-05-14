<?php
require '../config/db.php';

// Fetch current round details from rounds table
$roundTitle = "Current Round"; // default
$roundEndDate = "#";           // default

if ($currentRound > 0) {
    $stmt = $conn->prepare("SELECT title, end_date FROM rounds WHERE round_no = ?");
    $stmt->bind_param("i", $currentRound);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $roundTitle = $row['title'];
        $roundEndDate = $row['end_date']; // format later if needed
    }
    $stmt->close();
}

// Count submissions for current round
$currentSubmissions = 0;
if ($currentRound > 0) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM submission WHERE round_no = ? AND delete_flag = 0");
    $stmt->bind_param("i", $currentRound);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $currentSubmissions = (int)$row['total'];
    }
    $stmt->close();
}



// Avoid closing $conn if used elsewhere
$completionPercent = $currentTeams > 0 ? round(($currentSubmissions / $currentTeams) * 100) : 0;

$conn->close();
?>

<div class="card">
  <div class="grid grid-2">
    <div>
      <h3 class="heading-3"><?php echo htmlspecialchars($roundTitle); ?></h3>
      <div class="mb-4">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
          <span>Teams in Round:</span>
          <span class="badge badge-success"><?php echo $currentTeams; ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
          <span>Participants in Round:</span>
          <span class="badge badge-success"><?php echo $currentParticipants; ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
          <span>Submissions:</span>
          <span class="badge badge-warning"><?php echo $currentSubmissions . " / " . $currentTeams; ?></span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" style="width: <?php echo $completionPercent; ?>%"></div>
        </div>
        <div style="font-size: 0.875rem; color: #cbd5e1; text-align: center;">
          <?php echo $completionPercent; ?>% Complete
        </div>
      </div>
    </div>
    <div style="display: flex; flex-direction: column; justify-content: center; align-items: center;">
      <h4 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #f59e0b; text-align: center;">⏰ Submission Deadline</h4>
      <div style="text-align: center; margin-bottom: 1.5rem;">
        <span class="badge badge-warning pulse" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Deadline: <?php echo htmlspecialchars($roundEndDate); ?></span>
      </div>
      <button class="btn btn-primary" onclick="window.location.href = 'round-submission.php?round=<?php echo $currentRound; ?>'">
        📝 View Submissions
      </button>
    </div>
  </div>
</div>
