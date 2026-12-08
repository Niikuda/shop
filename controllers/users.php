<?php
include_once("../conf.php");

if (isset($_POST['log_out'])) {
    session_destroy();
    session_start();
}

// if (isset($_POST['reg_go'])) {
//     $login = $_POST['login'];
//     $email = $_POST['email'];
//     $role = 7;
//     $password = $_POST['password'];
//     $h_pass = password_hash($password, PASSWORD_DEFAULT);
//     if (empty($login) || empty($email)) {
//         echo '<script>alert("error");</script>';
//     } else {
//         $chek_login = DBQuery(" SELECT `login` FROM `users` WHERE `login`='$login' ");
//         if (mysqli_num_rows($chek_login) > 0) {
//             $_SESSION["notice"] = "Такой логин уже занят";
//         } else {
//             DBQuery(" INSERT INTO `users` (`login`, `email`, `role`, `password`) VALUES ('$login', '$email', '$role', '$h_pass') ");
//         }
//     }
// }

// if (isset($_POST['reg_go'])) {
//     $login = trim($_POST['login']);
//     $name = trim($_POST['name']);
//     $email = trim($_POST['email']);
//     $role = 7;
//     $password = $_POST['password'];
//     $avatar = '';
//     if ($login == '' || $name == '' || $email == '' || $password == '') {
//         $_SESSION['notice'] = 'Заполните все поля';
//     } else {
//         $check = mysqli_prepare($db, "SELECT id FROM users WHERE login = ?");
//         mysqli_stmt_bind_param($check, "s", $login);
//         mysqli_stmt_execute($check);
//         mysqli_stmt_bind_result($check, $found_id);

//         $login_found = mysqli_stmt_fetch($check);
//         mysqli_stmt_close($check);

//         if ($login_found) {
//             $_SESSION['notice'] = 'Такой логин уже занят';
//         } else {
//             $h_pass = password_hash($password, PASSWORD_DEFAULT);
//             $stmt = mysqli_prepare($db, "INSERT INTO users (login, name, email, role, avatar, password) VALUES (?, ?, ?, ?, ?, ?)");
//             mysqli_stmt_bind_param($stmt, "sssiss", $login, $name, $email, $role, $avatar, $h_pass);
//             mysqli_stmt_execute($stmt);
//             mysqli_stmt_close($stmt);
//             $_SESSION['notice'] = 'Регистрация успешна';
//         }
//     }
// }

if (isset($_POST['reg_go'])) {
    $login = trim($_POST['login']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = 7;
    $avatar = '';
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL) == false) {
        $_SESSION['notice'] = 'Неправильный email';
    } else {
        $password_length = strlen($password);
        if ($password_length < 8) {
            $_SESSION['notice'] = 'Пароль должен содержать минимум 8 символов';
        } else {
            $check_e = mysqli_prepare($db, "SELECT id FROM users WHERE email = ?");
            mysqli_stmt_bind_param($check_e, "s", $email);
            mysqli_stmt_execute($check_e);
            mysqli_stmt_bind_result($check_e, $found_id);
            $email_found = mysqli_stmt_fetch($check_e);
            mysqli_stmt_close($check_e);

            if ($email_found) {
                $_SESSION['notice'] = 'Такой email уже занят';
            } else {
                $check_l = mysqli_prepare($db, "SELECT id FROM users WHERE login = ?");
                mysqli_stmt_bind_param($check_l, "s", $login);
                mysqli_stmt_execute($check_l);
                mysqli_stmt_bind_result($check_l, $found_id);
                $login_found = mysqli_stmt_fetch($check_l);
                mysqli_stmt_close($check_l);

                if ($login_found) {
                    $_SESSION['notice'] = 'Такой логин уже занят';
                } else {
                    $h_pass = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = mysqli_prepare($db, "INSERT INTO users (login, name, email, role, avatar, password) VALUES (?, ?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "sssiss", $login, $name, $email, $role, $avatar, $h_pass);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $_SESSION['notice'] = 'Регистрация успешна';
                }
            }
        }
    }
    header("Location:" . URL_ROOT . "login.php?mod=reg");
    exit;
}

if (isset($_POST['auth_go'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $check_login = DBQuery(" SELECT * FROM `users` WHERE `login` = '$login' ");
    if (mysqli_num_rows($check_login) > 0) {
        echo 'Логин верен';
        $check_login_arr = mysqli_fetch_array($check_login);
        if (password_verify($password, $check_login_arr["password"])) {
            echo 'Пароль верен';
            $_SESSION["login"] = $login;
            $_SESSION['user_role'] = $check_login_arr['role'];
            $_SESSION['notice'] = 'Вы успешно авторизовались';
        } else {
        $_SESSION['notice'] = 'Неверный пароль';
        }
    } else {
        $_SESSION['notice'] = 'Несуществующий логин';
    }
}

// if (isset($_POST['restore_go'])) {
//     $login = $_POST['login'];
//     $password = $_POST['password'];
//     $h_pass = password_hash($password, PASSWORD_DEFAULT);
//     $upd_password = DBQuery(" UPDATE `users` SET `password` = '$h_pass' WHERE `login`='$login' ");
//     $_SESSION['notice'] = 'Пароль обновлен';
// }


if (isset($_POST['restore_go'])) {
    $email = trim($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['notice'] = 'Некорректный адрес почты';
    } else {
        $stmt = mysqli_prepare($db, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $user_id);
        $user_found = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($user_found) {
            $token = bin2hex(random_bytes(32));
            $token_hash = hash('sha256', $token);
            $update = mysqli_prepare($db, "UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE id = ?");
            mysqli_stmt_bind_param($update, "si", $token_hash, $user_id);
            mysqli_stmt_execute($update);
            mysqli_stmt_close($update);

            $reset_link = 'http://localhost:8890/reset-password.php?token=' . urlencode($token);
            $subject = 'Password reset';
            $message = "Для восстановления пароля перейдите по ссылке:\r\n\r\n";
            $message .= $reset_link . "\r\n\r\n";
            $message .= "Ссылка действует 30 минут.";
            $headers = "From: Shop <nikudaphone@gmail.com>\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8";
            mail($email, $subject, $message, $headers);
        }
        $_SESSION['notice'] = 'Если аккаунт с такой почтой существует, ссылка будет отправлена';
    }
}


header("Location:" . URL_ROOT . "login.php");