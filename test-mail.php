<?php
$to = 'nikudaphone@gmail.com';
$subject = 'Проверка PHP mail';
$message = 'Это тестовое письмо';
$headers = "From: nikudaphone@gmail.com\r\n";
$result = mail($to, $subject, $message, $headers);
if ($result) {
    echo "Письмо передано почтовой системе";
} else {
    echo "Ошибка отправки письма";
}
?>