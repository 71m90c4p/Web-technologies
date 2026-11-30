<?php
session_start();
require_once 'includes/functions.php';

if (!isset($_SESSION['booking'])) {
    header('Location: index.php');
    exit;
}

$booking = $_SESSION['booking'];
$emailSent = false;
$emailError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $line = implode(' | ', [
        $booking['name'],
        $booking['email'],
        $booking['phone'],
        $booking['checkin'],
        $booking['checkout'],
        roomName($booking['room']),
        $booking['guests'],
        date('Y-m-d H:i:s')
    ]) . PHP_EOL;
    file_put_contents('data/bookings.txt', $line, FILE_APPEND | LOCK_EX);

    require_once 'src/PHPMailer.php';
    require_once 'src/SMTP.php';
    require_once 'src/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.yandex.ru';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'TimGoCap@yandex.ru';
        $mail->Password   = 'stwynoibqfpplwdp';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('TimGoCap@yandex.ru', 'Отель Уютный уголок');
        $mail->addAddress('super.malien@ya.ru', 'Администратор');
        $mail->addReplyTo($booking['email'], $booking['name']);

        $mail->isHTML(true);
        $mail->Subject = 'Новая бронь: ' . $booking['name'];

        $body = "<h2>Новое бронирование</h2>";
        $body .= "<p><strong>Имя:</strong> " . e($booking['name']) . "</p>";
        $body .= "<p><strong>Email:</strong> " . e($booking['email']) . "</p>";
        $body .= "<p><strong>Телефон:</strong> " . e($booking['phone']) . "</p>";
        $body .= "<p><strong>Дата заезда:</strong> " . e($booking['checkin']) . "</p>";
        $body .= "<p><strong>Дата выезда:</strong> " . e($booking['checkout']) . "</p>";
        $body .= "<p><strong>Тип номера:</strong> " . e(roomName($booking['room'])) . "</p>";
        $body .= "<p><strong>Гостей:</strong> " . e($booking['guests']) . "</p>";

        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        $emailSent = true;
    } catch (Exception $e) {
        //$emailError = 'Ошибка отправки: ' . $mail->ErrorInfo;
        echo "Ошибка отправки: " . $mail->ErrorInfo;
        exit;
    }

    unset($_SESSION['booking']);
    header('Location: success.php');
    exit;
}

require_once 'includes/header.php';
?>

<h2>Шаг 2. Подтверждение бронирования</h2>

<div class="booking-summary">
    <p><strong>Имя:</strong> <?php echo e($booking['name']); ?></p>
    <p><strong>Email:</strong> <?php echo e($booking['email']); ?></p>
    <p><strong>Телефон:</strong> <?php echo e($booking['phone']); ?></p>
    <p><strong>Дата заезда:</strong> <?php echo e($booking['checkin']); ?></p>
    <p><strong>Дата выезда:</strong> <?php echo e($booking['checkout']); ?></p>
    <p><strong>Тип номера:</strong> <?php echo e(roomName($booking['room'])); ?></p>
    <p><strong>Гостей:</strong> <?php echo e($booking['guests']); ?></p>
</div>

<form method="post" action="confirm.php">
    <button type="submit">Подтвердить бронирование</button>
    <a href="index.php">Назад к форме</a>
</form>

<?php require_once 'includes/footer.php'; ?>