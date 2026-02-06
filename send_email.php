<?php
// Initialiserer variabel til besked
$message_on_screen = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tjek at alle felter er udfyldt
    if (isset($_POST["subject"]) && isset($_POST["message"]) && isset($_POST["email"]) && isset($_POST["name"])) {
        $to = "mth@lordheidelbach.com"; // Modtagerens e-mail

        // Sanitér input for at forhindre header injection
        $subject = htmlspecialchars(strip_tags($_POST["subject"]));
        $message_content = htmlspecialchars(strip_tags($_POST["message"]));
        $from = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        $name = htmlspecialchars(strip_tags($_POST["name"]));

        // Valider email format
        if (!filter_var($from, FILTER_VALIDATE_EMAIL)) {
            $message_on_screen = "Ugyldig e-mailadresse.";
        } else {
            // Fjern potentielle newlines fra headers (forhindrer header injection)
            $name = str_replace(array("\r", "\n"), '', $name);
            $from = str_replace(array("\r", "\n"), '', $from);

            $headers = "From: $name <$from>"; // Opretter e-mail-headeren

            // Sender e-mailen
            if (mail($to, $subject, $message_content, $headers)) {
                // E-mail blev sendt succesfuldt
                $message_on_screen = "Tak for din besked! Vi vil vende tilbage til dig hurtigst muligt.";
            } else {
                // Der opstod en fejl ved afsendelse af e-mailen
                $message_on_screen = "Der opstod en fejl. Beskeden blev ikke sendt.";
            }
        }
    } else {
        $message_on_screen = "Alle felter skal udfyldes.";
    }
}
?>

<!DOCTYPE html>
<html lang="da">

<head>
<meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Lordheidelbach.com | Besked Sendt</title>
    <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="contact">

  <h2 class="section-title">Besked Sendt</h2>
  <!-- Viser besked på skærmen -->
  <p class="section-title"><?php echo $message_on_screen; ?></p>

  <!-- Viderestil tilbage til startsiden efter 40 sekunder -->
  <script>
    setTimeout(function() {
        window.location.href = "index.html";
    }, 20000); // 20000 ms = 20 sekunder
  </script>

</body>
</html>
