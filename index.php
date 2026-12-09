<?php
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

// Database connection
$conn = @new mysqli("localhost", "root", "", "kite_festival");
$dbConnected = !$conn->connect_error;

$info = $_GET['info'] ?? '';

$message = $_SESSION['message'] ?? '';
$registered = $_SESSION['registered'] ?? false;

unset($_SESSION['message'], $_SESSION['registered']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>World Kite Festival</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- FUNCTION BUTTONS -->
    <div class="d-flex justify-content-end gap-3 mb-4">

        <a href="index.php?info=session" class="btn btn-primary shadow">
            Session
        </a>

        <a href="index.php?info=cookies" class="btn btn-success shadow">
            Cookies
        </a>

        <a href="index.php?info=mysql" class="btn btn-warning shadow">
            MySQL
        </a>

    </div>

    <!-- SESSION INFORMATION -->
    <?php if ($info == "session") { ?>

        <div class="alert alert-primary">
            <h5>Session Information</h5>

            Session is active.

            <p class="mb-0">
                Registered user:
                <?php echo htmlspecialchars($_SESSION['last_name'] ?? 'No registration yet'); ?>
            </p>
        </div>

    <?php } ?>

    <!-- COOKIE INFORMATION -->
    <?php if ($info == "cookies") { ?>

        <div class="alert alert-success">
            <h5>Cookies Information</h5>

            <?php
            if (isset($_COOKIE['visitor'])) {
                echo "Saved visitor: " .
                    htmlspecialchars($_COOKIE['visitor']);
            } else {
                echo "No visitor cookie found yet.";
            }
            ?>

        </div>

    <?php } ?>

    <!-- MYSQL INFORMATION -->
    <?php if ($info == "mysql") { ?>

        <?php if ($dbConnected) { ?>

            <div class="alert alert-warning">
                <h5>MySQL Status</h5>
                Database connected successfully!
            </div>

        <?php } else { ?>

            <div class="alert alert-danger">
                <h5>MySQL Status</h5>
                Database connection failed.
                Please check your HeidiSQL database.
            </div>

        <?php } ?>

    <?php } ?>

    <!-- SUCCESS MESSAGE -->
    <?php if ($message != '') { ?>

        <div class="alert alert-success alert-dismissible fade show">

            <strong>✓ </strong>

            <?php echo htmlspecialchars($message); ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php } ?>

    <!-- WEBSITE TITLE -->
    <h1 class="text-center text-primary mt-4">
        WORLD KITE FESTIVAL
    </h1>

    <h4 class="text-center mb-4">
        Registration Form
    </h4>

    <!-- NOTIFICATION PERMISSION -->
    <div class="text-center mb-4">

        <button type="button"
                class="btn btn-outline-primary"
                id="enableNotification">

            Enable Browser Notifications

        </button>

        <p class="text-muted small mt-2" id="notificationStatus">
            Enable notifications to receive registration alerts.
        </p>

    </div>

    <!-- REGISTRATION FORM -->
    <div class="card p-4 shadow">

        <form action="proses.php" method="POST">

            <label class="form-label">Name</label>

            <input type="text"
                   name="nama"
                   class="form-control mb-3"
                   maxlength="100"
                   required>

            <label class="form-label">Age</label>

            <input type="number"
                   name="umur"
                   class="form-control mb-3"
                   min="1"
                   max="120"
                   required>

            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control mb-3"
                   maxlength="150"
                   required>

            <label class="form-label">Gender</label>

            <select name="jantina"
                    class="form-select mb-3"
                    required>

                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>

            </select>

            <label class="form-label">Address</label>

            <textarea name="alamat"
                      class="form-control mb-3"
                      rows="3"
                      maxlength="500"
                      required></textarea>

            <button type="submit"
                    class="btn btn-primary w-100">

                Submit Registration

            </button>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Register service worker
if ("serviceWorker" in navigator) {

    window.addEventListener("load", async function() {

        try {

            await navigator.serviceWorker.register("sw.js");

            console.log("Service Worker registered successfully.");

        } catch (error) {

            console.error("Service Worker error:", error);

        }

    });

}

// Enable browser notifications
document.getElementById("enableNotification").addEventListener("click", async function() {

    const status = document.getElementById("notificationStatus");

    if (!("Notification" in window)) {

        status.innerText = "Your browser does not support notifications.";
        return;

    }

    const permission = await Notification.requestPermission();

    if (permission === "granted") {

        status.innerText = "Notifications enabled successfully!";

        new Notification("World Kite Festival", {
            body: "You will now receive registration notifications.",
            icon: ""
        });

    } else {

        status.innerText = "Notification permission was not granted.";

    }

});

// Show notification after successful registration
<?php if ($registered) { ?>

window.addEventListener("load", async function() {

    if ("Notification" in window &&
        Notification.permission === "granted") {

        try {

            const registration = await navigator.serviceWorker.ready;

            await registration.showNotification(
                "World Kite Festival",
                {
                    body: "Your registration was successful!",
                    tag: "registration-success"
                }
            );

        } catch (error) {

            console.error("Notification error:", error);

        }

    }

});

<?php } ?>

</script>

</body>
</html>

<?php

if ($dbConnected) {
    $conn->close();
}

?>