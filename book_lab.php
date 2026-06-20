<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['Admin', 'Instructor', 'Lecturer'], true)) {
    include 'unauthorized.php';
    exit();
}

$showModal = false;
$modalTitle = '';
$modalBody = '';
$modalClass = '';

$current_ins_id = null;
if (!empty($_SESSION['user_id'])) {
    $insStmt = $conn->prepare('SELECT ins_id FROM instructors WHERE user_id = ?');
    $insStmt->bind_param('i', $_SESSION['user_id']);
    $insStmt->execute();
    $insResult = $insStmt->get_result();
    if ($insResult->num_rows === 1) {
        $current_ins_id = (int) $insResult->fetch_assoc()['ins_id'];
    }
}

$instructors = [];
$insQuery = $conn->query('SELECT ins_id, ins_name FROM instructors ORDER BY ins_name');
while ($row = $insQuery->fetch_assoc()) {
    $instructors[] = $row;
}

if (isset($_POST['submit'])) {
    $lab_id = (int) ($_POST['lab_id'] ?? 0);
    $ins_id = (int) ($_POST['ins_id'] ?? 0);
    $booking_date = trim($_POST['booking_date'] ?? '');
    $timeslot = trim($_POST['timeslot'] ?? '');
    $equipment = trim($_POST['equipment'] ?? '');
    $toolkits = trim($_POST['toolkits'] ?? '');
    $notes = trim($_POST['notes'] ?? 'Laboratory session');

    if (!$lab_id || !$ins_id || !$booking_date || !$timeslot) {
        $modalTitle = 'Incomplete Booking';
        $modalBody = 'Please select a facility, date, and time slot before confirming.';
        $modalClass = 'bg-danger text-white';
        $showModal = true;
    } else {
        $purpose = sprintf(
            'Session: %s | Equipment: %s | Toolkits: %s | %s',
            $timeslot,
            $equipment !== '' ? $equipment : 'None',
            $toolkits !== '' ? $toolkits : 'None',
            $notes
        );

        $stmt = $conn->prepare("INSERT INTO lab_bookings (lab_id, ins_id, booking_date, purpose, status) VALUES (?, ?, ?, ?, 'Pending')");
        $stmt->bind_param('iiss', $lab_id, $ins_id, $booking_date, $purpose);
        if ($stmt->execute()) {
            $modalTitle = 'Booking Submitted';
            $modalBody = 'Your laboratory reservation has been submitted and is pending approval.';
            $modalClass = 'bg-success text-white';
        } else {
            $modalTitle = 'Booking Failed';
            $modalBody = 'Error: ' . htmlspecialchars($stmt->error);
            $modalClass = 'bg-danger text-white';
        }
        $showModal = true;
    }
}

$labs = [];
$labQuery = $conn->query("SELECT lab_id, lab_name, location, Lab_code, capacity, description, lab_type, availability FROM labs WHERE availability = 'Available' ORDER BY lab_name");
while ($lab = $labQuery->fetch_assoc()) {
    $labs[] = $lab;
}

$bookings_json = [];
$bookingQuery = $conn->query("SELECT lab_id, booking_date, purpose FROM lab_bookings WHERE status IN ('Pending', 'Approved')");
while ($booking = $bookingQuery->fetch_assoc()) {
    $slot = null;
    if (preg_match('/Session:\s*([0-9]{2}:[0-9]{2}\s*-\s*[0-9]{2}:[0-9]{2})/i', $booking['purpose'], $match)) {
        $slot = preg_replace('/\s+/', '', $match[1]);
    }
    $bookings_json[] = [
        'lab_id' => (int) $booking['lab_id'],
        'booking_date' => $booking['booking_date'],
        'timeslot' => $slot,
    ];
}

function lab_room_label(string $location, string $code): string
{
    if (preg_match('/Room\s*([A-Za-z0-9\-]+)/i', $location, $match)) {
        return 'ROOM ' . strtoupper($match[1]);
    }
    return strtoupper($code ?: 'LAB');
}

function lab_visual_class(string $type): string
{
    return match (strtolower($type)) {
        'computer' => 'facility-img--computer',
        'electronics' => 'facility-img--electronics',
        'physics' => 'facility-img--physics',
        default => 'facility-img--default',
    };
}

function lab_icon(string $type): string
{
    return match (strtolower($type)) {
        'computer' => 'bi-pc-display',
        'electronics' => 'bi-cpu',
        'physics' => 'bi-lightning-charge',
        default => 'bi-bezier2',
    };
}

$default_date = date('Y-m-d', strtotime('+1 day'));
$needs_instructor_pick = $_SESSION['role'] === 'Admin' || ($_SESSION['role'] === 'Lecturer' && !$current_ins_id);
$page_title = 'Reserve Laboratory Space — LabSync Engineering';
$active_page = 'book';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<h1 class="dash-title">Reserve Laboratory Space</h1>
<p class="dash-subtitle">Select a facility, choose an available time slot, and reserve technical instrumentation for your session.</p>

<form method="post" id="bookingForm">
  <div class="booking-layout">
    <div class="booking-main">

      <section class="booking-section">
        <h3 class="section-label">Select Facility</h3>
        <div class="facility-grid" id="facilityGrid">
          <?php foreach ($labs as $index => $lab): ?>
            <?php
              $room = lab_room_label($lab['location'] ?? '', $lab['Lab_code'] ?? '');
              $imgClass = lab_visual_class($lab['lab_type'] ?? '');
              $icon = lab_icon($lab['lab_type'] ?? '');
              $desc = $lab['description'] ?: 'Fully equipped laboratory space for research and instruction.';
            ?>
            <div class="facility-card<?php echo $index === 0 ? ' selected' : ''; ?>"
                 data-lab-id="<?php echo (int) $lab['lab_id']; ?>"
                 data-lab-name="<?php echo htmlspecialchars($lab['lab_name']); ?>"
                 data-room="<?php echo htmlspecialchars($room); ?>"
                 data-capacity="<?php echo (int) ($lab['capacity'] ?? 0); ?>">
              <div class="facility-img <?php echo $imgClass; ?>">
                <i class="bi <?php echo $icon; ?>"></i>
              </div>
              <div class="facility-body">
                <h4><?php echo htmlspecialchars($lab['lab_name']); ?></h4>
                <span class="room-badge"><?php echo htmlspecialchars($room); ?></span>
                <p class="facility-desc"><?php echo htmlspecialchars($desc); ?></p>
                <div class="facility-meta">
                  <span><i class="bi bi-people"></i> <?php echo (int) ($lab['capacity'] ?? 0); ?> Seats</span>
                  <span><i class="bi bi-check-circle"></i> Available Today</span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <input type="hidden" name="lab_id" id="lab_id" value="<?php echo !empty($labs) ? (int) $labs[0]['lab_id'] : ''; ?>" required />
      </section>

      <section class="booking-section">
        <div class="section-header-row">
          <h3 class="section-label">Availability: <span id="dateDisplay"></span></h3>
          <label class="change-date-btn" for="booking_date">
            <i class="bi bi-calendar3"></i> Change Date
            <input type="date" name="booking_date" id="booking_date" value="<?php echo $default_date; ?>" required />
          </label>
        </div>
        <div class="timeslot-grid" id="timeslotGrid"></div>
        <input type="hidden" name="timeslot" id="timeslot" required />
      </section>

      <section class="booking-section">
        <h3 class="section-label">Technical Instrumentation</h3>
        <div class="equipment-tags-wrap">
          <div class="equipment-tags" id="equipmentTags"></div>
          <input type="text" id="equipmentInput" placeholder="Add equipment name..." autocomplete="off" />
        </div>
        <input type="hidden" name="equipment" id="equipmentHidden" />
        <input type="hidden" name="toolkits" id="toolkitsHidden" />
        <input type="hidden" name="notes" id="notesHidden" value="Laboratory session" />

        <div class="toolkit-grid">
          <label class="toolkit-card checked">
            <input type="checkbox" name="toolkit_opts[]" value="Standard Toolkits" checked />
            Standard Toolkits
          </label>
          <label class="toolkit-card">
            <input type="checkbox" name="toolkit_opts[]" value="Power Supply Units" />
            Power Supply Units
          </label>
          <label class="toolkit-card">
            <input type="checkbox" name="toolkit_opts[]" value="Safety Gear" />
            Safety Gear
          </label>
        </div>
      </section>
    </div>

    <aside class="booking-aside">
      <div class="booking-summary">
        <h3>Booking Summary</h3>

        <?php if ($needs_instructor_pick): ?>
        <div class="summary-instructor-select">
          <label for="ins_id">Instructor</label>
          <select name="ins_id" id="ins_id" required>
            <option value="">Select instructor</option>
            <?php foreach ($instructors as $ins): ?>
              <option value="<?php echo (int) $ins['ins_id']; ?>"><?php echo htmlspecialchars($ins['ins_name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php else: ?>
          <input type="hidden" name="ins_id" id="ins_id" value="<?php echo (int) $current_ins_id; ?>" />
        <?php endif; ?>

        <div class="summary-row">
          <span class="sum-label">Laboratory</span>
          <span class="sum-value" id="sumLab">—</span>
        </div>
        <div class="summary-row">
          <span class="sum-label">Room</span>
          <span class="sum-value" id="sumRoom">—</span>
        </div>
        <div class="summary-row">
          <span class="sum-label">Date</span>
          <span class="sum-value" id="sumDate">—</span>
        </div>
        <div class="summary-row">
          <span class="sum-label">Timeslot</span>
          <span class="sum-value" id="sumSlot">—</span>
        </div>
        <div class="summary-row">
          <span class="sum-label">Hardware</span>
          <span class="sum-value" id="sumHardware">Standard Toolkits</span>
        </div>
        <hr class="summary-divider" />
        <p class="summary-duration">Session Duration: <strong id="sumDuration">—</strong></p>
        <button type="submit" name="submit" class="btn-confirm-booking" id="confirmBtn">Confirm Booking</button>
        <p class="summary-policy">Cancellation policy: Up to 12 hours prior to start.</p>
      </div>

      <div class="faculty-notice">
        <i class="bi bi-info-circle-fill"></i>
        <div>
          <strong>Faculty Notice</strong>
          <p>Robotics &amp; AI Lab will undergo scheduled maintenance on Friday. Please confirm your instrumentation requirements at least 24 hours before your session.</p>
        </div>
      </div>
    </aside>
  </div>
</form>

<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header <?= $modalClass ?>">
        <h5 class="modal-title" id="feedbackModalLabel"><?= htmlspecialchars($modalTitle) ?></h5>
        <button type="button" class="btn-close <?= strpos($modalClass, 'text-white') !== false ? 'btn-close-white' : '' ?>" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-dark"><?= $modalBody ?></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
const TIME_SLOTS = [
  { id: '08:00-10:00', label: '08:00 – 10:00', hours: 2 },
  { id: '10:00-12:00', label: '10:00 – 12:00', hours: 2 },
  { id: '12:00-14:00', label: '12:00 – 14:00', hours: 2 },
  { id: '14:00-16:00', label: '14:00 – 16:00', hours: 2 },
  { id: '16:00-18:00', label: '16:00 – 18:00', hours: 2 },
];

const MAINTENANCE_SLOTS = { '3': ['16:00-18:00'] };
const EXISTING_BOOKINGS = <?php echo json_encode($bookings_json, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

const facilityCards = document.querySelectorAll('.facility-card');
const labInput = document.getElementById('lab_id');
const dateInput = document.getElementById('booking_date');
const timeslotInput = document.getElementById('timeslot');
const timeslotGrid = document.getElementById('timeslotGrid');
const equipmentInput = document.getElementById('equipmentInput');
const equipmentTags = document.getElementById('equipmentTags');
const equipmentHidden = document.getElementById('equipmentHidden');
const toolkitsHidden = document.getElementById('toolkitsHidden');
const toolkitCards = document.querySelectorAll('.toolkit-card');

let selectedSlot = '';
let equipmentList = [];

function formatDisplayDate(value) {
  if (!value) return '—';
  const d = new Date(value + 'T00:00:00');
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }).toUpperCase();
}

function getSelectedLabCard() {
  return document.querySelector('.facility-card.selected');
}

function occupiedSlots(labId, date) {
  const occupied = new Set();
  EXISTING_BOOKINGS.forEach((b) => {
    if (String(b.lab_id) === String(labId) && b.booking_date === date && b.timeslot) {
      occupied.add(b.timeslot.replace(/\s+/g, ''));
    }
  });
  return occupied;
}

function renderTimeslots() {
  const card = getSelectedLabCard();
  const labId = card ? card.dataset.labId : '';
  const date = dateInput.value;
  const occupied = occupiedSlots(labId, date);
  const maintenance = (MAINTENANCE_SLOTS[labId] || []);

  timeslotGrid.innerHTML = '';
  let firstAvailable = '';

  TIME_SLOTS.forEach((slot) => {
    const el = document.createElement('div');
    el.className = 'timeslot';
    el.dataset.slot = slot.id;

    let status = 'AVAILABLE';
    if (maintenance.includes(slot.id)) {
      el.classList.add('maintenance');
      status = 'MAINTENANCE';
    } else if (occupied.has(slot.id)) {
      el.classList.add('occupied');
      status = 'OCCUPIED';
    } else {
      el.classList.add('available');
      if (!firstAvailable) firstAvailable = slot.id;
      el.addEventListener('click', () => selectSlot(slot.id));
    }

    if (slot.id === selectedSlot && el.classList.contains('available')) {
      el.classList.add('selected');
    }

    el.innerHTML = `<span class="slot-time">${slot.label}</span><span class="slot-status">${status}</span>`;
    timeslotGrid.appendChild(el);
  });

  if (selectedSlot && !occupied.has(selectedSlot) && !maintenance.includes(selectedSlot)) {
    timeslotInput.value = selectedSlot;
  } else {
    selectedSlot = firstAvailable;
    timeslotInput.value = selectedSlot;
    const selectedEl = timeslotGrid.querySelector(`[data-slot="${selectedSlot}"]`);
    if (selectedEl) selectedEl.classList.add('selected');
  }

  updateSummary();
}

function selectSlot(slotId) {
  selectedSlot = slotId;
  timeslotInput.value = slotId;
  timeslotGrid.querySelectorAll('.timeslot').forEach((el) => el.classList.remove('selected'));
  const active = timeslotGrid.querySelector(`[data-slot="${slotId}"]`);
  if (active) active.classList.add('selected');
  updateSummary();
}

function selectLab(card) {
  facilityCards.forEach((c) => c.classList.remove('selected'));
  card.classList.add('selected');
  labInput.value = card.dataset.labId;
  renderTimeslots();
}

function renderEquipmentTags() {
  equipmentTags.innerHTML = '';
  equipmentList.forEach((item, index) => {
    const tag = document.createElement('span');
    tag.className = 'equipment-tag';
    tag.innerHTML = `${item} <button type="button" aria-label="Remove">&times;</button>`;
    tag.querySelector('button').addEventListener('click', () => {
      equipmentList.splice(index, 1);
      renderEquipmentTags();
      updateSummary();
    });
    equipmentTags.appendChild(tag);
  });
  equipmentHidden.value = equipmentList.join(', ');
}

function getToolkits() {
  return Array.from(document.querySelectorAll('input[name="toolkit_opts[]"]:checked')).map((el) => el.value);
}

function updateSummary() {
  const card = getSelectedLabCard();
  document.getElementById('sumLab').textContent = card ? card.dataset.labName : '—';
  document.getElementById('sumRoom').textContent = card ? card.dataset.room : '—';
  document.getElementById('sumDate').textContent = formatDisplayDate(dateInput.value);
  document.getElementById('dateDisplay').textContent = formatDisplayDate(dateInput.value);

  const slot = TIME_SLOTS.find((s) => s.id === selectedSlot);
  document.getElementById('sumSlot').textContent = slot ? slot.label : '—';
  document.getElementById('sumDuration').textContent = slot ? `${slot.hours}.0 Hours` : '—';

  const toolkits = getToolkits();
  toolkitsHidden.value = toolkits.join(', ');
  const hardware = [...equipmentList, ...toolkits];
  document.getElementById('sumHardware').textContent = hardware.length ? hardware.join(', ') : '—';
}

facilityCards.forEach((card) => {
  card.addEventListener('click', () => selectLab(card));
});

dateInput.addEventListener('change', () => {
  renderTimeslots();
});

document.querySelector('.change-date-btn').addEventListener('click', () => {
  if (typeof dateInput.showPicker === 'function') {
    dateInput.showPicker();
  } else {
    dateInput.focus();
  }
});

equipmentInput.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') {
    e.preventDefault();
    const value = equipmentInput.value.trim();
    if (value && !equipmentList.includes(value)) {
      equipmentList.push(value);
      equipmentInput.value = '';
      renderEquipmentTags();
      updateSummary();
    }
  }
});

toolkitCards.forEach((card) => {
  const checkbox = card.querySelector('input[type="checkbox"]');
  checkbox.addEventListener('change', () => {
    card.classList.toggle('checked', checkbox.checked);
    updateSummary();
  });
});

if (getSelectedLabCard()) {
  renderTimeslots();
  updateSummary();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($showModal): ?>
<script>
  const feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
  feedbackModal.show();
</script>
<?php endif; ?>

<?php include 'includes/layout_end.php'; ?>
</body>
</html>
