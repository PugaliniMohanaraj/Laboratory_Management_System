<?php
session_start();
include 'db.php';

// Access Control: Only Admin or Instructors allowed
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['Admin', 'Instructor', 'Lecturer'], true)) {
    include 'unauthorized.php';
    exit();
}

// Modal feedback variables
$showModal = false;
$modalTitle = "";
$modalClass = "";
$modalBody = "";

// Handle form submission
if (isset($_POST['submit'])) {
    if (empty(trim($_POST['lab_name'])) || empty(trim($_POST['lab_code'])) || empty(trim($_POST['location']))) {
        $modalTitle = "Missing Required Fields";
        $modalClass = "bg-danger text-white";
        $missingFields = [];
        if (empty(trim($_POST['lab_name']))) $missingFields[] = "Lab Name";
        if (empty(trim($_POST['lab_code']))) $missingFields[] = "Lab Code";
        if (empty(trim($_POST['location']))) $missingFields[] = "Location";
        $modalBody = "Please fill in the following required fields: <strong>" . implode(', ', $missingFields) . "</strong>.";
        $showModal = true;
    }
    elseif (!is_numeric($_POST['capacity']) && $_POST['capacity'] !== '') {
        $modalTitle = "Invalid Input";
        $modalClass = "bg-danger text-white";
        $modalBody = "Capacity must be a positive number or left empty.";
        $showModal = true;
    } elseif (is_numeric($_POST['capacity']) && $_POST['capacity'] < 0) {
        $modalTitle = "Invalid Input";
        $modalClass = "bg-danger text-white";
        $modalBody = "Capacity must be a positive number.";
        $showModal = true;
    } else {
        $status = !empty($_POST['status']) ? $_POST['status'] : 'Active';

        $stmt = $conn->prepare("INSERT INTO labs 
            (lab_name, lab_code, description, location, lab_type, capacity, availability, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $capacity = $_POST['capacity'] === '' ? null : $_POST['capacity'];

        $stmt->bind_param(
            "sssssiss",
            $_POST['lab_name'],
            $_POST['lab_code'],
            $_POST['description'],
            $_POST['location'],
            $_POST['lab_type'],
            $capacity,
            $_POST['availability'],
            $status
        );

        if ($stmt->execute()) {
            $modalTitle = "Success";
            $modalClass = "bg-success text-white";
            $modalBody = "Lab registered successfully.";
        } else {
            $modalTitle = "Database Error";
            $modalClass = "bg-danger text-white";
            $modalBody = "Error: " . htmlspecialchars($stmt->error);
        }
        $showModal = true;
    }
}
?>
<?php $page_title = 'Register Lab — LabSync Engineering'; $active_page = 'register'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-head">
  <h1 class="page-title">Register New Lab</h1>
  <p class="page-subtitle">Add a laboratory facility to the booking system</p>
</div>
<div class="panel panel--wide">

      <form method="post" novalidate>
        <div class="form-section">
          <div class="section-label">Basic Information</div>
          <div class="form-grid">
            <div class="full-width">
              <label for="lab_name" class="form-label">Lab Name <span class="required-star">*</span></label>
              <input type="text" id="lab_name" name="lab_name" class="form-control" placeholder="e.g. Computer Lab A" required />
            </div>
            <div>
              <label for="lab_code" class="form-label">Lab Code <span class="required-star">*</span></label>
              <input type="text" id="lab_code" name="lab_code" class="form-control" placeholder="e.g. CL-A01" required />
            </div>
            <div>
              <label for="location" class="form-label">Location <span class="required-star">*</span></label>
              <input type="text" id="location" name="location" class="form-control" placeholder="e.g. Block B, Floor 2" required />
            </div>
            <div class="full-width">
              <label for="description" class="form-label">Description</label>
              <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief description of the lab facilities"></textarea>
            </div>
          </div>
        </div>

        <div class="form-section">
          <div class="section-label">Lab Details</div>
          <div class="form-grid">
            <div>
              <label for="lab_type" class="form-label">Type</label>
              <select id="lab_type" name="lab_type" class="form-select">
                <option value="">Select type</option>
                <option value="Computer">Computer</option>
                <option value="Mechanical">Mechanical</option>
                <option value="Electrical">Electrical and Electronics</option>
                <option value="Interdisciplinary">Interdisciplinary</option>
              </select>
            </div>
            <div>
              <label for="capacity" class="form-label">Capacity</label>
              <input type="number" id="capacity" name="capacity" class="form-control" min="0" step="1" placeholder="Max students" />
            </div>
          </div>
        </div>

        <div class="form-section">
          <div class="section-label">Status &amp; Availability</div>
          <div class="form-grid">
            <div>
              <label for="availability" class="form-label">Availability</label>
              <select id="availability" name="availability" class="form-select">
                <option value="Available" selected>Available</option>
                <option value="Unavailable">Unavailable</option>
              </select>
            </div>
            <div>
              <label for="status" class="form-label">Status</label>
              <select id="status" name="status" class="form-select">
                <option value="Active" selected>Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </div>
        </div>

        <button type="submit" name="submit" class="btn-meridian btn-meridian--copper"><i class="bi bi-plus-circle"></i> Register Laboratory</button>
      </form>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header <?= $modalClass ?>">
        <h5 class="modal-title" id="feedbackModalLabel"><?= $modalTitle ?></h5>
        <button type="button" class="btn-close <?= strpos($modalClass, 'text-white') !== false ? 'btn-close-white' : '' ?>" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-dark">
        <?= $modalBody ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($showModal): ?>
<script>
  const feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
  window.addEventListener('load', () => {
    feedbackModal.show();
  });
</script>
<?php endif; ?>

<script>
  document.querySelector('form').addEventListener('submit', function(e) {
    const requiredFields = ['lab_name', 'lab_code', 'location'];
    let valid = true;
    let missing = [];

    requiredFields.forEach(id => {
      const field = document.getElementById(id);
      if (!field.value.trim()) {
        valid = false;
        missing.push(id.replace('_', ' '));
      }
    });

    if (!valid) {
      e.preventDefault();
      const modalTitle = document.getElementById('feedbackModalLabel');
      const modalBody = document.querySelector('#feedbackModal .modal-body');
      const modalHeader = document.querySelector('#feedbackModal .modal-header');

      modalTitle.textContent = "Missing Required Fields";
      modalBody.innerHTML = "Please fill all required fields: <strong>" + missing.join(', ') + "</strong>.";
      modalHeader.className = "modal-header bg-danger text-white";

      const feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
      feedbackModal.show();
    }
  });
</script>
<?php include 'includes/layout_end.php'; ?>
</body>
</html>
