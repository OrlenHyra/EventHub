<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isEdit = isset($event) && $event instanceof Event;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Edit Event' : 'Create Event'; ?> - Admin</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="nav-brand" href="users.php">EventHub Admin</a>
            <nav class="nav-links">
                <a class="nav-link" href="users.php">Users</a>
                <a class="nav-link active" href="events.php">Events</a>
            </nav>
            <div class="nav-actions">
                <a class="btn" href="events.php">Back to Events</a>
            </div>
        </div>
    </div>

    <div class="page">

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash-messages">
                <?php if (isset($_SESSION['flash']['error'])): ?>
                    <div class="flash-message error">
                        <?php
                        echo htmlspecialchars($_SESSION['flash']['error']);
                        unset($_SESSION['flash']['error']);
                        ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['flash']['success'])): ?>
                    <div class="flash-message success">
                        <?php
                        echo htmlspecialchars($_SESSION['flash']['success']);
                        unset($_SESSION['flash']['success']);
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <form class="form-grid" method="POST" action="<?php echo htmlspecialchars($formAction ?? 'events.php'); ?>">
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        required
                        maxlength="255"
                        value="<?php echo htmlspecialchars($event->title ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="category">Category *</label>
                    <input
                        type="text"
                        id="category"
                        name="category"
                        required
                        maxlength="100"
                        value="<?php echo htmlspecialchars($event->category ?? 'General'); ?>">
                </div>

                <div class="form-group">
                    <label for="event_date">Date *</label>
                    <input
                        type="date"
                        id="event_date"
                        name="event_date"
                        required
                        value="<?php echo htmlspecialchars($event->event_date ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="event_time">Time *</label>
                    <input
                        type="time"
                        id="event_time"
                        name="event_time"
                        required
                        value="<?php echo htmlspecialchars($event->event_time ?? ''); ?>">
                </div>

                <div class="form-group full">
                    <label for="location">Location *</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        required
                        maxlength="255"
                        value="<?php echo htmlspecialchars($event->location ?? ''); ?>">
                </div>

                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" maxlength="2000"><?php echo htmlspecialchars($event->description ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="total_tickets">Total Tickets *</label>
                    <input
                        type="number"
                        id="total_tickets"
                        name="total_tickets"
                        min="0"
                        required
                        value="<?php echo htmlspecialchars((string) ($event->total_tickets ?? 0)); ?>">
                </div>

                <div class="form-group">
                    <label for="available_tickets">Available Tickets *</label>
                    <input
                        type="number"
                        id="available_tickets"
                        name="available_tickets"
                        min="0"
                        required
                        value="<?php echo htmlspecialchars((string) ($event->available_tickets ?? 0)); ?>">
                </div>

                <div class="form-group">
                    <label for="is_paid">Ticket Type *</label>
                    <select id="is_paid" name="is_paid">
                        <option value="0" <?php echo isset($event) && (int) $event->is_paid === 0 ? 'selected' : ''; ?>>Free</option>
                        <option value="1" <?php echo isset($event) && (int) $event->is_paid === 1 ? 'selected' : ''; ?>>Paid</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Price</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="price"
                        name="price"
                        value="<?php echo htmlspecialchars((string) ($event->price ?? 0)); ?>">
                </div>

                <div class="form-actions full">
                    <button type="submit" class="btn-primary">
                        <?php echo $isEdit ? 'Update Event' : 'Create Event'; ?>
                    </button>
                    <a class="btn-outline" href="events.php">Cancel</a>
                </div>
            </form>
        </section>
    </div>

    <script>
        const form = document.querySelector('form');
        const paidSelect = document.getElementById('is_paid');
        const priceInput = document.getElementById('price');
        const totalTicketsInput = document.getElementById('total_tickets');
        const availableTicketsInput = document.getElementById('available_tickets');

        function togglePrice() {
            const isPaid = paidSelect.value === '1';
            if (isPaid) {
                priceInput.removeAttribute('disabled');
                priceInput.setAttribute('required', 'required');
                if (!priceInput.value || parseFloat(priceInput.value) <= 0) {
                    priceInput.value = '';
                }
            } else {
                priceInput.disabled = true;
                priceInput.removeAttribute('required');
                priceInput.value = '0';
                priceInput.setCustomValidity('');
            }
        }

        function validateTickets() {
            const total = parseInt(totalTicketsInput.value) || 0;
            const available = parseInt(availableTicketsInput.value) || 0;

            if (available > total) {
                availableTicketsInput.setCustomValidity('Available tickets cannot exceed total tickets');
            } else {
                availableTicketsInput.setCustomValidity('');
            }
        }

        function validatePrice() {
            const isPaid = paidSelect.value === '1';
            const price = parseFloat(priceInput.value) || 0;

            if (isPaid && price <= 0) {
                priceInput.setCustomValidity('Price must be greater than 0 for paid events');
            } else {
                priceInput.setCustomValidity('');
            }
        }

        paidSelect.addEventListener('change', function() {
            togglePrice();
            validatePrice();
        });

        priceInput.addEventListener('input', validatePrice);

        totalTicketsInput.addEventListener('input', validateTickets);
        availableTicketsInput.addEventListener('input', validateTickets);

        form.addEventListener('submit', function(e) {
            const isPaid = paidSelect.value === '1';
            const price = parseFloat(priceInput.value) || 0;
            const total = parseInt(totalTicketsInput.value) || 0;
            const available = parseInt(availableTicketsInput.value) || 0;

            if (isPaid && price <= 0) {
                e.preventDefault();
                priceInput.setCustomValidity('Price must be greater than 0 for paid events');
                priceInput.reportValidity();
                return false;
            }

            if (available > total) {
                e.preventDefault();
                availableTicketsInput.setCustomValidity('Available tickets cannot exceed total tickets');
                availableTicketsInput.reportValidity();
                return false;
            }

            const eventDate = document.getElementById('event_date').value;
            const eventTime = document.getElementById('event_time').value;
            if (eventDate && eventTime) {
                const eventDateTime = new Date(eventDate + 'T' + eventTime);
                const now = new Date();
                if (eventDateTime < now) {
                    e.preventDefault();
                    alert('Event date and time cannot be in the past');
                    return false;
                }
            }
        });

        togglePrice();
        validateTickets();
    </script>
</body>

</html>